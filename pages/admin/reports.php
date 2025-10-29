<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin', 'staff']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Activity Reports & Logs</h2>
  <p>Below are the most recent system activities performed by users.</p>

  <div class="card">
    <h3>Recent Activity Logs</h3>
    <div id="logsTable">Loading logs...</div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/table.css">
<script src="/iLoveVet/assets/js/admin/reports.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
