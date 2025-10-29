// ===============================
// 🩺 Load Treatment History
// ===============================
async function loadTreatmentHistory() {
  const container = document.getElementById('treatmentHistoryTable');
  container.innerHTML = 'Loading...';

  try {
    const res = await fetch('/iLoveVet/api/treatments/getUserTreatmentHistory.php');
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
      container.innerHTML = '<p>No treatment records found.</p>';
      return;
    }

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Pet Name</th>
            <th>Veterinarian</th>
            <th>Treatment Type</th>
            <th>Diagnosis</th>
            <th>Treatment</th>
            <th>Medication</th>
            <th>Treatment Date</th>
            <th>Next Visit</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(t => {
      html += `
        <tr>
          <td>${t.id}</td>
          <td>${t.pet_name || '-'}</td>
          <td>${t.vet_name || '-'}</td>
          <td>${t.treatment_type || '-'}</td>
          <td>${t.diagnosis || '-'}</td>
          <td>${t.treatment || '-'}</td>
          <td>${t.medication || '-'}</td>
          <td>${t.treatment_date || '-'}</td>
          <td>${t.next_visit || '-'}</td>
        </tr>`;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (err) {
    console.error('❌ Error loading treatment history:', err);
    container.innerHTML = '<p>Failed to load treatment records.</p>';
  }
}

document.addEventListener('DOMContentLoaded', loadTreatmentHistory);
