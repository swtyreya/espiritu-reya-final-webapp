// staff/treatments.js
async function fetchJSON(url, opts = {}) {
  const res = await fetch(url, opts);
  if (!res.ok) {
    const txt = await res.text();
    throw new Error(`HTTP ${res.status} - ${txt}`);
  }
  return res.json();
}

async function loadTreatments() {
  const container = document.getElementById('treatmentTable');
  if (!container) {
    console.error('treatmentTable element not found.');
    return;
  }
  container.innerHTML = 'Loading...';

  try {
    const data = await fetchJSON('/iLoveVet/api/treatments/getTreatments.php');
    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No treatment records found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>Pet Name</th><th>Vet</th><th>Treatment Type</th>
            <th>Diagnosis</th><th>Treatment</th><th>Medication</th><th>Treatment Date</th><th>Next Visit</th><th>Action</th>
          </tr>
        </thead><tbody>
    `;

    data.forEach(t => {
      html += `
        <tr>
          <td>${t.treatment_id}</td>
          <td>${t.pet_name || '(No Pet)'}</td>
          <td>${t.vet_name || '(Unknown)'}</td>
          <td>${t.treatment_type || '-'}</td>
          <td>${t.diagnosis || '-'}</td>
          <td>${t.treatment || '-'}</td>
          <td>${t.medication || '-'}</td>
          <td>${t.treatment_date || '-'}</td>
          <td>${t.next_visit || '-'}</td>
          <td>
            <button class="btn-edit" data-id="${t.treatment_id}">✏️</button>
            <button class="btn-delete" data-id="${t.treatment_id}">🗑️</button>
          </td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;

    // attach action listeners
    container.querySelectorAll('.btn-edit').forEach(b => b.addEventListener('click', () => editTreatment(b.dataset.id)));
    container.querySelectorAll('.btn-delete').forEach(b => b.addEventListener('click', () => deleteTreatment(b.dataset.id)));
  } catch (err) {
    console.error('❌ Error loading treatments:', err);
    container.innerHTML = '<p>Failed to load treatment records.</p>';
  }
}

// load pets into dropdown
async function loadPetDropdown() {
  const sel = document.getElementById('pet_id');
  if (!sel) { console.error('pet_id select not found'); return; }
  sel.innerHTML = '<option value="">-- Select Pet --</option>';
  try {
    const pets = await fetchJSON('/iLoveVet/api/pets/getPets.php');
    pets.forEach(p => {
      const opt = document.createElement('option');
      opt.value = p.id;
      opt.textContent = `${p.pet_name} (${p.species || 'Unknown'}, Owner: ${p.owner_name || 'N/A'})`;
      sel.appendChild(opt);
    });
  } catch (err) {
    console.error('Failed to load pets for dropdown:', err);
  }
}

function openTreatmentModal(record = null) {
  const modal = document.getElementById('treatmentModal');
  if (!modal) { console.error('treatmentModal not found'); return; }
  document.getElementById('treatmentForm').reset();
  document.getElementById('treatmentId').value = record ? record.treatment_id : '';
  // ensure dropdown loaded
  loadPetDropdown();

  if (record) {
    document.getElementById('treatmentModalTitle').textContent = 'Edit Treatment';
    document.getElementById('pet_id').value = record.pet_id || '';
    document.getElementById('treatment_type').value = record.treatment_type || '';
    document.getElementById('diagnosis').value = record.diagnosis || '';
    document.getElementById('treatment_notes').value = record.treatment || '';
    document.getElementById('medication').value = record.medication || '';
    // convert DB datetime to local datetime-local format if present
    if (record.treatment_date) {
      document.getElementById('treatment_date').value = toDateTimeLocal(record.treatment_date);
    } else {
      document.getElementById('treatment_date').value = '';
    }
    if (record.next_visit) {
      document.getElementById('next_visit').value = toDateTimeLocal(record.next_visit);
    } else {
      document.getElementById('next_visit').value = '';
    }
  } else {
    document.getElementById('treatmentModalTitle').textContent = 'Add Treatment';
  }

  modal.style.display = 'flex';
}

function toDateTimeLocal(dbDateTime) {
  // dbDateTime expected format: "YYYY-MM-DD HH:ii" or "YYYY-MM-DD HH:ii:ss"
  if (!dbDateTime) return '';
  const d = new Date(dbDateTime.replace(' ', 'T'));
  if (isNaN(d)) return '';
  // return local ISO without seconds for datetime-local
  const pad = n => (n < 10 ? '0' + n : n);
  const YYYY = d.getFullYear();
  const MM = pad(d.getMonth() + 1);
  const DD = pad(d.getDate());
  const hh = pad(d.getHours());
  const mm = pad(d.getMinutes());
  return `${YYYY}-${MM}-${DD}T${hh}:${mm}`;
}

async function editTreatment(id) {
  try {
    const rec = await fetchJSON(`/iLoveVet/api/treatments/getOne.php?id=${id}`);
    openTreatmentModal(rec);
  } catch (err) {
    console.error('Failed to fetch treatment for edit:', err);
    alert('Unable to load treatment data.');
  }
}

async function deleteTreatment(id) {
  if (!confirm('Delete this treatment?')) return;
  try {
    const res = await fetch(`/iLoveVet/api/treatments/deleteTreatment.php?id=${encodeURIComponent(id)}`, { method: 'DELETE' });
    const json = await res.json();
    if (json.success) {
      alert('Deleted successfully.');
      loadTreatments();
    } else {
      alert(json.message || 'Delete failed.');
    }
  } catch (err) {
    console.error('Delete failed:', err);
    alert('Error deleting treatment.');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // ensure modal elements exist
  const form = document.getElementById('treatmentForm');
  if (!form) {
    console.error('treatmentForm not found - check your HTML id attributes.');
    return;
  }

  document.getElementById('closeTreatmentModal').addEventListener('click', () => {
    document.getElementById('treatmentModal').style.display = 'none';
  });

  // Open add modal
  const addBtn = document.getElementById('openAddTreatmentBtn');
  if (addBtn) addBtn.addEventListener('click', () => openTreatmentModal(null));

  // Submit (add/update)
  form.addEventListener('submit', async e => {
    e.preventDefault();

    // Collect inputs with safety checks
    const idEl = document.getElementById('treatmentId');
    const petEl = document.getElementById('pet_id');
    const typeEl = document.getElementById('treatment_type');
    const diagEl = document.getElementById('diagnosis');
    const treatEl = document.getElementById('treatment_notes');
    const medEl = document.getElementById('medication');
    const dateEl = document.getElementById('treatment_date');
    const nextEl = document.getElementById('next_visit');

    if (!petEl) return alert('Pet selector missing from page.');
    const payload = {
      id: idEl ? idEl.value.trim() : '',
      pet_id: petEl.value || null,
      treatment_type: typeEl ? typeEl.value.trim() : '',
      diagnosis: diagEl ? diagEl.value.trim() : '',
      treatment: treatEl ? treatEl.value.trim() : '',
      medication: medEl ? medEl.value.trim() : '',
      treatment_date: dateEl ? dateEl.value : null,
      next_visit: nextEl ? nextEl.value : null
    };

    try {
      // choose endpoint
      const endpoint = payload.id ? '/iLoveVet/api/treatments/updateTreatment.php' : '/iLoveVet/api/treatments/addTreatment.php';
      const res = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      if (json.success) {
        alert(payload.id ? 'Treatment updated.' : 'Treatment added.');
        document.getElementById('treatmentModal').style.display = 'none';
        loadTreatments();
      } else {
        alert(json.message || 'Save failed.');
        console.warn('Server response:', json);
      }
    } catch (err) {
      console.error('Save failed:', err);
      alert('Error saving treatment.');
    }
  });

  // initial load
  loadTreatments();
});
