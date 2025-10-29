<?php
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar_admin.php';

?>
<div class="container">
  <h2>Admin Dashboard</h2>
  <div class="grid-3">
  <div class="info-box"><i>👥</i><div><strong>Manage Users</strong><br>Admins can add, edit, and delete users.</div></div>
  <div class="info-box"><i>🐾</i><div><strong>Track Pets</strong><br>Monitor all registered pets.</div></div>
  <div class="info-box"><i>📊</i><div><strong>Visual Insights</strong><br>Charts help you make informed decisions.</div></div>
</div>

  <div class="grid-3">
    <div class="card">
      <h3>Pet Species Distribution</h3>
      <canvas id="speciesChart"></canvas>
    </div>
    <div class="card">
      <h3>Vaccination Status</h3>
      <canvas id="vaccinationChart"></canvas>
    </div>
    <div class="card">
      <h3>Top Treatments (Top 5)</h3>
      <canvas id="treatmentChart"></canvas>
    </div>
  </div>

  <div class="card">
    <h3>Users</h3>
    <div id="usersTable"></div>
  </div>
</div>

<script src="/iLoveVet/assets/js/dashboard_charts.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
  if (document.getElementById('speciesChart')) {
    await drawSpeciesChart(document.getElementById('speciesChart').getContext('2d'));
  }
  if (document.getElementById('vaccinationChart')) {
    await drawVaccinationPie(document.getElementById('vaccinationChart').getContext('2d'));
  }
  if (document.getElementById('treatmentChart')) {
    await drawTopTreatments(document.getElementById('treatmentChart').getContext('2d'));
  }
  if (document.getElementById('apptTrendChart')) {
    await drawAppointmentTrends(document.getElementById('apptTrendChart').getContext('2d'));
  }
});
</script>

<script>
async function loadUsersTable() {
  const container = document.getElementById('usersTable');
  if (!container) return;

  try {
    const res = await fetch('/iLoveVet/api/users/getUsers.php');
    const data = await res.json();

    let html = `
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.forEach(user => {
      html += `
        <tr>
          <td>${user.id}</td>
          <td>${user.fullName}</td>
          <td>${user.email}</td>
          <td>${user.role}</td>
          <td>${user.created_at}</td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  } catch (error) {
    container.innerHTML = '<p style="color:red;">Failed to load users.</p>';
    console.error(error);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  loadUsersTable();
});
</script>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>


