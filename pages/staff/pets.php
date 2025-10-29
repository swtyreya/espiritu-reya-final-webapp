<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['staff']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_staff.php';
?>

<div class="container">
  <h2>Pet Records</h2>
  <p>Access information of all registered pets in the clinic.</p>

  <div class="card">
    <h3>Registered Pets</h3>
    <div id="petsTable"></div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/table.css">
<script src="/iLoveVet/assets/js/staff/pets.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
