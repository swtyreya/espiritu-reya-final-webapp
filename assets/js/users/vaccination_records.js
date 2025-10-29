// ===============================
// 💉 Load Vaccination Records
// ===============================
async function loadVaccinationRecords() {
  const container = document.getElementById('vaccinationTable');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/vaccinations/getUserVaccinations.php');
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
            <th>Pet Name</th>
            <th>Vaccine</th>
            <th>Description</th>
            <th>Date Administered</th>
            <th>Next Due Date</th>
            <th>Notes</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(v => {
      const statusColor =
        v.status === 'Overdue' ? 'red' :
        v.status === 'Up to Date' ? 'green' :
        'gray';

      html += `
        <tr>
          <td>${v.id}</td>
          <td>${v.pet_name || '(No Pet)'}</td>
          <td>${v.vaccine_name || '(Unknown Vaccine)'}</td>
          <td>${v.description || '-'}</td>
          <td>${v.date_administered || '-'}</td>
          <td>${v.next_due_date || '-'}</td>
          <td>${v.notes || '-'}</td>
          <td style="color:${statusColor}; font-weight:bold;">${v.status || 'N/A'}</td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading vaccination records:', err);
    container.innerHTML = '<p>Failed to load vaccination data.</p>';
  }
}

document.addEventListener('DOMContentLoaded', loadVaccinationRecords);
