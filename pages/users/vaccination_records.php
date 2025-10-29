<?php 
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/auth.php';
require_role(['owner','user','admin','vet','staff']);
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_user.php';

$userId = $_SESSION['user']['id'];
?>

<div class="container">
  <h2>💉 Vaccination Records</h2>
  <p class="page-subtitle">View the vaccination history of your pets.</p>

  <div class="card">
    <h3>All Vaccinations</h3>
    <div id="vaccinationTable">Loading...</div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/table.css">
<script>
const userId = <?= (int)$userId ?>;
</script>
<script src="/iLoveVet/assets/js/users/vaccination_records.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
