async function loadAppointments() {
  const container = document.getElementById('appointmentsTable');
  container.innerHTML = '<p>Loading appointments...</p>';

  try {
    const res = await fetch('/iLoveVet/api/appointments/getAll.php');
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
          <td>
            <span class="status ${a.status}">
              ${a.status.charAt(0).toUpperCase() + a.status.slice(1)}
            </span>
          </td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('Error loading appointments:', err);
    container.innerHTML = '<p style="color:red;">Error loading appointments.</p>';
  }
}

document.addEventListener('DOMContentLoaded', loadAppointments);
