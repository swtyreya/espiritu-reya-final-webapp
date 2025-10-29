<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin', 'staff']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Appointments</h2>
  <p>View all appointments made in the clinic. Editing or deleting is disabled for admin/staff view.</p>

  <div class="card">
    <h3>All Appointments</h3>
    <div id="appointmentsTable"></div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/admin/appointments.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
