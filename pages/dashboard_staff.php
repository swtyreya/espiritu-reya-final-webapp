<?php 
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../includes/auth.php';
require_role(['staff','vet','admin']); // allow staff, vet, and admin
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar_staff.php';
?>

<div class="container">
  <h2>👩‍⚕️ Staff Dashboard</h2>
  <p class="page-subtitle">Manage appointments, treatments, and monitor clinic insights.</p>

  <div class="grid-2">
    <!-- UPCOMING APPOINTMENTS -->
    <div class="card">
      <h3>📅 Upcoming Appointments (Next 7 Days)</h3>
      <div id="appointmentsList" class="data-list">Loading...</div>
    </div>

    <!-- APPOINTMENT TREND CHART -->
    <div class="card">
      <h3>📈 Appointment Trends (6 Months)</h3>
      <canvas id="apptTrendChart"></canvas>
    </div>
  </div>

  <h3 class="mt-3">📊 Quick Insights</h3>
  <div class="grid-3">
    <div class="card">
      <h4>Species Distribution</h4>
      <canvas id="speciesChart"></canvas>
    </div>
    <div class="card">
      <h4>Vaccination Status</h4>
      <canvas id="vaccinationChart"></canvas>
    </div>
    <div class="card">
      <h4>Top Treatments</h4>
      <canvas id="treatmentChart"></canvas>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Link Staff Dashboard JS -->
<script src="/iLoveVet/assets/js/staff/dashboard_staff.js"></script>

<!-- Shared Chart Visualizations from Admin -->
<script src="/iLoveVet/assets/js/dashboard_charts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>


<script>
document.addEventListener('DOMContentLoaded', async () => {
  await fetchAppointmentsNext7();
  await drawAppointmentTrends(document.getElementById('apptTrendChart').getContext('2d'));
  await drawSpeciesChart(document.getElementById('speciesChart').getContext('2d'));
  await drawVaccinationPie(document.getElementById('vaccinationChart').getContext('2d'));
  await drawTopTreatments(document.getElementById('treatmentChart').getContext('2d'));
});
</script>
