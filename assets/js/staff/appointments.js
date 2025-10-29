async function loadAppointments() {
  const container = document.getElementById('appointmentsTable');
  container.innerHTML = '<p>Loading appointments...</p>';

  try {
    const res = await fetch('../../api/appointments/getAll.php');
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No appointments found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Pet Name</th>
            <th>Owner</th>
            <th>Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(a => {
      html += `
        <tr>
          <td>${a.id}</td>
          <td>${a.pet_name || '(No Pet Linked)'}</td>
          <td>${a.owner_name || '(No Owner)'}</td>
          <td>${a.appointment_date}</td>
          <td>${a.reason || ''}</td>
          <td><span class="status ${a.status}">${a.status}</span></td>
          <td>
            <button class="btn-action edit" onclick="editAppointment(${a.id})">✏️</button>
            <button class="btn-action delete" onclick="deleteAppointment(${a.id})">🗑️</button>
          </td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;

  } catch (err) {
    console.error('Error loading appointments:', err);
    container.innerHTML = '<p style="color:red;">Error loading appointments.</p>';
  }
}

// 🟢 Load pets for dropdown
async function loadPetsDropdown() {
  const petSelect = document.getElementById('petSelect');
  petSelect.innerHTML = '<option value="">Loading...</option>';

  try {
    const res = await fetch('../../api/pets/getPets.php');
    const pets = await res.json();

    if (!Array.isArray(pets) || pets.length === 0) {
      petSelect.innerHTML = '<option value="">No pets available</option>';
      return;
    }

    petSelect.innerHTML = '<option value="">Select a pet</option>';
    pets.forEach(p => {
      petSelect.innerHTML += `<option value="${p.id}">${p.pet_name} (${p.owner_name})</option>`;
    });
  } catch (err) {
    console.error('Error loading pets:', err);
    petSelect.innerHTML = '<option value="">Error loading pets</option>';
  }
}

// ➕ Add Appointment Modal
function openAddAppointment() {
  document.getElementById('modalTitle').textContent = 'Add Appointment';
  document.getElementById('appointmentForm').reset();
  document.getElementById('appointmentId').value = '';
  loadPetsDropdown();
  document.getElementById('appointmentModal').style.display = 'flex';
}

// ✏️ Edit Appointment
async function editAppointment(id) {
  try {
    const res = await fetch(`../../api/appointments/getAppointments.php?id=${id}`);
    const appt = await res.json();

    if (!appt || !appt.id) {
      alert('Appointment not found.');
      return;
    }

    loadPetsDropdown().then(() => {
      document.getElementById('petSelect').value = appt.pet_id;
    });

    document.getElementById('modalTitle').textContent = 'Edit Appointment';
    document.getElementById('appointmentId').value = appt.id;
    document.getElementById('appointmentDate').value = appt.appointment_date;
    document.getElementById('appointmentReason').value = appt.reason;
    document.getElementById('appointmentStatus').value = appt.status;

    document.getElementById('appointmentModal').style.display = 'flex';
  } catch (err) {
    console.error('Edit load error:', err);
  }
}

// 💾 Save (Add/Edit)
async function saveAppointment(e) {
  e.preventDefault();

  const id = document.getElementById('appointmentId').value;
  const pet_id = document.getElementById('petSelect').value;

  if (!pet_id) {
    alert('Please select a pet.');
    return;
  }

  const payload = {
    id,
    pet_id,
    appointment_date: document.getElementById('appointmentDate').value,
    reason: document.getElementById('appointmentReason').value,
    status: document.getElementById('appointmentStatus').value
  };

  const endpoint = id
    ? '../../api/appointments/updateAppointment.php'
    : '../../api/appointments/addAppointment.php';

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    if (result.success || result.id) {
      alert(id ? 'Appointment updated successfully.' : 'Appointment added successfully.');
      closeAppointmentModal();
      loadAppointments();
    } else {
      alert(result.message || 'Failed to save appointment.');
    }
  } catch (err) {
    console.error('Save error:', err);
    alert('Error saving appointment.');
  }
}

// 🗑️ Delete Appointment
async function deleteAppointment(id) {
  if (!confirm('Delete this appointment?')) return;

  try {
    const res = await fetch(`../../api/appointments/deleteAppointment.php?id=${id}`, { method: 'DELETE' });
    const result = await res.json();

    if (result.success) {
      alert('Appointment deleted successfully.');
      loadAppointments();
    } else {
      alert(result.message || 'Failed to delete appointment.');
    }
  } catch (err) {
    console.error('Delete error:', err);
  }
}

function closeAppointmentModal() {
  document.getElementById('appointmentModal').style.display = 'none';
}

// ✅ Initialize
document.addEventListener('DOMContentLoaded', () => {
  loadAppointments();
  document.getElementById('appointmentForm').addEventListener('submit', saveAppointment);
});
