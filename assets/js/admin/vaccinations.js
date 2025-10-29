// ===============================
// 💉 Load Vaccinations (View Only)
// ===============================
async function loadVaccinations() {
  const container = document.getElementById('vaccinationTable');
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
          <td style="color:${statusColor}; font-weight:bold">${v.status}</td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ loadVaccinations error:', err);
    container.innerHTML = 'Error loading vaccinations.';
  }
}

// ===============================
// 🚀 Initialize on Load
// ===============================
document.addEventListener('DOMContentLoaded', loadVaccinations);
