<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Vaccinations</h2>
  <p>Monitor vaccination records of pets.</p>

  <div class="card">
    <h3>Vaccination Records</h3>
    <div id="vaccinationTable"></div>
  </div>
</div>


<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/admin/vaccinations.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
