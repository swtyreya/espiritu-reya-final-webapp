async function fetchAppointmentsNext7() {
  const container = document.getElementById('appointmentsList');
  try {
    const res = await fetch('/iLoveVet/api/appointments/getNext7.php');
    const data = await res.json();
    container.innerHTML = data.length
      ? data.map(a => `
          <div class="appt-item">
            <strong>${a.pet_name}</strong> - ${a.reason}<br>
            📅 ${a.date} - ${a.time}<br>
            📍 ${a.location || 'Clinic'}
          </div>
        `).join('')
      : '<p>No upcoming appointments</p>';
  } catch (err) {
    container.innerHTML = '<p style="color:red;">Failed to load appointments</p>';
  }
}

async function loadMyPets(userId) {
  const container = document.getElementById('myPets');
  try {
    const res = await fetch(`/iLoveVet/api/pets/getPetsByUser.php?user_id=${userId}`);
    const pets = await res.json();
    container.innerHTML = pets.length
      ? pets.map(p => `
        <div class="pet-card">
          🐾 <strong>${p.name}</strong> (${p.species})<br>
          Age: ${p.age} | Sex: ${p.sex}
        </div>
      `).join('')
      : '<p>You have no registered pets yet.</p>';
  } catch {
    container.innerHTML = '<p style="color:red;">Failed to load pets</p>';
  }
}

async function loadMyAppointments(userId) {
  const container = document.getElementById('myAppts');
  try {
    const res = await fetch(`/iLoveVet/api/appointments/getByUser.php?user_id=${userId}`);
    const appts = await res.json();
    container.innerHTML = appts.length
      ? appts.map(a => `
        <div class="appt-item">
          <strong>${a.pet_name}</strong> - ${a.reason}<br>
          📅 ${a.date} - ${a.time}
        </div>
      `).join('')
      : '<p>No appointments booked yet.</p>';
  } catch {
    container.innerHTML = '<p style="color:red;">Failed to load appointments</p>';
  }
}
