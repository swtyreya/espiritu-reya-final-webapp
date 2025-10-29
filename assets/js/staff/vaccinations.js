async function loadVaccinations() {
  const container = document.getElementById('vaccineTable');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/vaccinations/getVaccinations.php');
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No vaccination records found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Pet</th>
            <th>Vaccine</th>
            <th>Date Administered</th>
            <th>Next Due Date</th>
            <th>Description</th>
            <th>Notes</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(v => {
      const statusColor = v.status === 'Overdue' ? 'red' : 'green';
      html += `
        <tr>
          <td>${v.id}</td>
          <td>${v.pet_name || '(No Pet)'}</td>
          <td>${v.vaccine_name || '(No Vaccine)'}</td>
          <td>${v.date_administered || '-'}</td>
          <td>${v.next_due_date || '-'}</td>
          <td>${v.description || '-'}</td>
          <td>${v.notes || '-'}</td>
          <td style="color:${statusColor};font-weight:bold">${v.status}</td>
          <td>
            <button onclick="editVaccination(${v.id})">✏️</button>
            <button onclick="deleteVaccination(${v.id})">🗑️</button>
          </td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('Error loading vaccinations:', err);
    container.innerHTML = 'Error loading data.';
  }
}
async function loadVaccineDropdown() {
  try {
    const res = await fetch('/iLoveVet/api/vaccinations/getVaccineTypes.php');
    const vaccines = await res.json();

    const select = document.getElementById('vaccine_name');
    select.innerHTML = '<option value="">-- Select Vaccine --</option>';

    vaccines.forEach(v => {
      const opt = document.createElement('option');
      opt.value = v.name; // the vaccine name
      opt.textContent = v.name;
      select.appendChild(opt);
    });
  } catch (err) {
    console.error('Error loading vaccines:', err);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  loadVaccineDropdown();
});


// Open Modal (Add/Edit)
function openVaccineModal(record = null) {
  const modal = document.getElementById('vaccineModal');
  const title = document.getElementById('vaccineModalTitle');
  modal.style.display = 'flex';
  document.getElementById('vaccineForm').reset();

  if (record) {
    title.textContent = 'Edit Vaccination';
    document.getElementById('vaccineId').value = record.id;
    document.getElementById('pet_name').value = record.pet_name;
    document.getElementById('vaccine_name').value = record.vaccine_name;
    document.getElementById('date_administered').value = record.date_administered;
    document.getElementById('next_due_date').value = record.next_due_date;
    document.getElementById('description').value = record.description;
    document.getElementById('notes').value = record.notes;
  } else {
    title.textContent = 'Add Vaccination';
  }
}

function closeVaccineModal() {
  document.getElementById('vaccineModal').style.display = 'none';
}

// Edit
async function editVaccination(id) {
  const res = await fetch(`/iLoveVet/api/vaccinations/getOne.php?id=${id}`);
  const record = await res.json();
  if (!record || record.error) return alert('Record not found.');
  openVaccineModal(record);
}

// Delete
async function deleteVaccination(id) {
  if (!confirm('Delete this vaccination record?')) return;
  const res = await fetch(`/iLoveVet/api/vaccinations/deleteVaccination.php?id=${id}`, { method: 'DELETE' });
  const result = await res.json();
  if (result.success) {
    alert('Deleted successfully.');
    loadVaccinations();
  } else {
    alert(result.message || 'Delete failed.');
  }
}

// Submit Form
document.addEventListener('DOMContentLoaded', () => {
  loadVaccinations();

  document.getElementById('vaccineForm').addEventListener('submit', async e => {
  e.preventDefault();

  const id = document.getElementById('vaccineId').value.trim();
  const payload = {
    id,
    pet_name: document.getElementById('pet_name').value.trim(),
    vaccine_name: document.getElementById('vaccine_name').value.trim(),
    date_administered: document.getElementById('date_administered').value,
    next_due_date: document.getElementById('next_due_date').value || null,
    description: document.getElementById('description').value.trim() || null,
    notes: document.getElementById('notes').value.trim() || null
  };

  console.log("🧩 Sending payload to updateVaccination.php:", payload);

  try {
    const res = await fetch('/iLoveVet/api/vaccinations/updateVaccination.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    console.log("🧩 Response from updateVaccination.php:", result);

    if (result.success) {
      alert('✅ Vaccination updated successfully!');
      closeVaccineModal();
      loadVaccinations();
    } else {
      alert(result.message || '❌ Update failed.');
    }
  } catch (err) {
    console.error('❌ Update error:', err);
    alert('Error updating record.');
  }
});
});
