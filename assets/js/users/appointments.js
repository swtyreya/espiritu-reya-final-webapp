// ===============================
// 📅 Load Appointments
// ===============================
async function loadAppointments() {
  const container = document.getElementById('appointmentsTable');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/appointments/getUserAppointments.php');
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
            <th>Pet</th>
            <th>Treatment</th>
            <th>Date</th>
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
          <td>${a.pet_name || '-'}</td>
          <td>${a.treatment_name || '-'}</td>
          <td>${a.appointment_date}</td>
          <td>${a.status}</td>
          <td>
            ${
              a.status === 'cancelled' || a.status === 'completed'
                ? ''
                : `<button class="btn-secondary" onclick="cancelAppointment(${a.id})">❌ Cancel</button>`
            }
          </td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading appointments:', err);
    container.innerHTML = '<p>Error loading data.</p>';
  }
}

// ===============================
// 🐶 Load Pets Dropdown
// ===============================
async function loadPetsDropdown() {
  const dropdown = document.getElementById('pet_id');
  dropdown.innerHTML = '<option value="">Loading...</option>';

  try {
    const res = await fetch('/iLoveVet/api/pets/getUserPets.php');
    const pets = await res.json();

    dropdown.innerHTML = pets.length
      ? `<option value="">Select Pet</option>` +
        pets.map(p => `<option value="${p.id}">${p.pet_name}</option>`).join('')
      : '<option value="">No pets found</option>';
  } catch (err) {
    console.error('❌ Error loading pets:', err);
    dropdown.innerHTML = '<option value="">Error loading pets</option>';
  }
}

// ===============================
// 💉 Load Treatments Dropdown (Filtered by Pet)
// ===============================
async function loadTreatmentsDropdown(petId = null) {
  const dropdown = document.getElementById('treatment_id');
  dropdown.innerHTML = '<option value="">Loading...</option>';

  try {
    // Add optional pet_id filter
    const url = petId
      ? `/iLoveVet/api/treatments/getUserTreatments.php?pet_id=${petId}`
      : '/iLoveVet/api/treatments/getUserTreatments.php';

    const res = await fetch(url);
    const treatments = await res.json();

    dropdown.innerHTML = treatments.length
      ? `<option value="">Select Treatment</option>` +
        treatments.map(t => `<option value="${t.id}">${t.treatment_name}</option>`).join('')
      : '<option value="">No treatments found</option>';
  } catch (err) {
    console.error('❌ Error loading treatments:', err);
    dropdown.innerHTML = '<option value="">Error loading treatments</option>';
  }
}

// ===============================
// ➕ Open Appointment Modal
// ===============================
function openAppointmentModal() {
  document.getElementById('appointmentModal').style.display = 'flex';
  document.getElementById('appointmentForm').reset();
  loadPetsDropdown();
  loadTreatmentsDropdown(); // initially empty until pet is selected
}

// ===============================
// 🐾 Pet Select Event → Filter Treatments
// ===============================
document.addEventListener('change', e => {
  if (e.target.id === 'pet_id') {
    const petId = e.target.value;
    if (petId) loadTreatmentsDropdown(petId);
  }
});

// ===============================
// ❌ Close Modal
// ===============================
function closeAppointmentModal() {
  document.getElementById('appointmentModal').style.display = 'none';
}

// ===============================
// 💾 Add Appointment
// ===============================
document.getElementById('appointmentForm').addEventListener('submit', async e => {
  e.preventDefault();

  const payload = {
    pet_id: document.getElementById('pet_id').value,
    treatment_id: document.getElementById('treatment_id').value,
    appointment_date: document.getElementById('appointment_date').value
  };

  if (!payload.pet_id || !payload.treatment_id || !payload.appointment_date) {
    alert('⚠️ Please fill in all fields.');
    return;
  }

  try {
    const res = await fetch('/iLoveVet/api/appointments/addUserAppointment.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const result = await res.json();
    if (result.success) {
      alert('✅ Appointment scheduled successfully!');
      closeAppointmentModal();
      loadAppointments();
    } else {
      alert(result.message || 'Failed to schedule appointment.');
    }
  } catch (err) {
    console.error('❌ Add appointment error:', err);
    alert('Error saving appointment.');
  }
});

// ===============================
// ❌ Cancel Appointment
// ===============================
async function cancelAppointment(id) {
  if (!confirm('Cancel this appointment?')) return;

  try {
    const res = await fetch(`/iLoveVet/api/appointments/cancelAppointment.php?id=${id}`, {
      method: 'POST'
    });
    const result = await res.json();

    if (result.success) {
      alert('Appointment cancelled.');
      loadAppointments();
    } else {
      alert(result.message || 'Failed to cancel appointment.');
    }
  } catch (err) {
    console.error('❌ Cancel error:', err);
  }
}

document.addEventListener('DOMContentLoaded', loadAppointments);
