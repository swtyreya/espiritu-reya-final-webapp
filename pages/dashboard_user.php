<?php
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../includes/auth.php';  // ✅ only one ../ now
require_role(['owner', 'user', 'admin', 'vet', 'staff']);
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar_user.php';

$uid = $_SESSION['user']['id'];
?>

<div class="container">
  <h2>🐾 My Dashboard</h2>
  <p class="page-subtitle">Welcome back! Here’s a quick view of your pets and appointments.</p>

  <!-- ===================== -->
  <!-- My Pets and Appointments -->
  <!-- ===================== -->
  <div class="grid-2">
    <div class="card">
      <h3>🐕 My Pets</h3>
      <div id="myPets" class="data-list">Loading...</div>
    </div>
    <div class="card">
      <h3>📅 My Appointments</h3>
      <div id="myAppts" class="data-list">Loading...</div>
    </div>
  </div>

  <!-- ===================== -->
  <!-- My Species Chart -->
  <!-- ===================== -->
  <div class="card mt-3">
    <h3>📊 My Pets Species</h3>
    <canvas id="speciesChart"></canvas>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="/iLoveVet/assets/js/users/dashboard_user.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const uid = <?= (int)$uid ?>;
  loadMyPets(uid);
  loadMyAppointments(uid);
  drawSpeciesChart(uid);
});
</script>
