// ===============================
// Dashboard Charts Script
// ===============================

async function fetchJSON(url) {
  const response = await fetch(url);
  if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
  return await response.json();
}

// ===============================
// 1. Species Distribution Chart
// ===============================
async function drawSpeciesChart(ctx, ownerId = null) {
  let url = '/iLoveVet/api/charts/getSpeciesDistribution.php';
  if (ownerId) url += '?owner_id=' + ownerId;

  const data = await fetchJSON(url);
  const labels = data.map(d => d.species || 'Unknown');
  const values = data.map(d => +d.count);

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ['#4dc9f6','#f67019','#f53794','#537bc4','#acc236','#166a8f']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } }
    }
  });
}

// ===============================
// 2. Vaccination Status Chart
// ===============================
async function drawVaccinationPie(ctx, ownerId = null) {
  let url = '/iLoveVet/api/charts/getVaccinationStatus.php';
  if (ownerId) url += '?owner_id=' + ownerId;

  const data = await fetchJSON(url);
  const labels = ['Vaccinated', 'Not Vaccinated'];
  const values = [Number(data.vaccinated || 0), Number(data.not_vaccinated || 0)];

  new Chart(ctx, {
    type: 'pie',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ['#2ecc71', '#e74c3c']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } }
    }
  });
}

// ===============================
// 3. Top Treatments Chart (Bar)
// ===============================
async function drawTopTreatments(ctx) {
  const data = await fetchJSON('/iLoveVet/api/charts/getTopTreatments.php');
  const labels = data.map(d => d.treatment_type);
  const values = data.map(d => +d.total);

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Total Treatments',
        data: values,
        backgroundColor: '#3498db'
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      plugins: { legend: { display: false } }
    }
  });
}

// ===============================
// 4. Appointment Trends Chart (Line)
// ===============================
async function drawAppointmentTrends(ctx) {
  const data = await fetchJSON('/iLoveVet/api/charts/getAppointmentTrends.php');
  const labels = data.map(d => d.month);
  const values = data.map(d => +d.total);

  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Appointments per Month',
        data: values,
        borderColor: '#2ecc71',
        backgroundColor: '#2ecc71',
        fill: false,
        tension: 0.3
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } }
    }
  });
}
