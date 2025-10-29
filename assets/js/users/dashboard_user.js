// ===============================
// 🐾 Load My Pets
// ===============================
async function loadMyPets(userId) {
  const container = document.getElementById('myPets');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch(`/iLoveVet/api/pets/getUserPets.php`);
    const pets = await res.json();

    if (!Array.isArray(pets) || pets.length === 0) {
      container.innerHTML = '<p>No registered pets yet.</p>';
      return;
    }

    let html = '<ul>';
    pets.forEach(p => {
      html += `<li><strong>${p.pet_name}</strong> — ${p.species} (${p.breed || 'Unknown Breed'})</li>`;
    });
    html += '</ul>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading pets:', err);
    container.innerHTML = '<p>Failed to load pets.</p>';
  }
}

// ===============================
// 📅 Load My Appointments
// ===============================
async function loadMyAppointments(userId) {
  const container = document.getElementById('myAppts');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch(`/iLoveVet/api/appointments/getUserAppointments.php`);
    const appts = await res.json();

    if (!Array.isArray(appts) || appts.length === 0) {
      container.innerHTML = '<p>No appointments yet.</p>';
      return;
    }

    let html = '<ul>';
    appts.forEach(a => {
      html += `<li>
        <strong>${a.reason || 'Check-up'}</strong> — ${a.appointment_date}<br>
        <span>Status: ${a.status}</span>
      </li>`;
    });
    html += '</ul>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading appointments:', err);
    container.innerHTML = '<p>Failed to load appointments.</p>';
  }
}

// ===============================
// 📊 My Pets Species Chart
// ===============================
async function drawSpeciesChart(userId) {
  try {
    const res = await fetch(`/iLoveVet/api/pets/getUserSpeciesStats.php`);
    const data = await res.json();

    if (!data.labels || !data.counts || data.labels.length === 0) {
      document.getElementById('speciesChart').outerHTML = '<p>No species data to display.</p>';
      return;
    }

    const ctx = document.getElementById('speciesChart').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Species Distribution',
          data: data.counts,
          backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  } catch (err) {
    console.error('❌ Error drawing species chart:', err);
  }
}
