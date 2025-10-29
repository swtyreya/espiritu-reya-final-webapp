<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Treatment Records</h2>
  <p>View all treatment records of pets handled by veterinarians.</p>

  <div class="card">
    <h3>All Treatments</h3>
    <div id="treatmentTable">Loading treatments...</div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/table.css">
<script src="/iLoveVet/assets/js/admin/treatments.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
