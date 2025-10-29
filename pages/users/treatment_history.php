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
  <h2>🩺 Treatment History</h2>
  <p class="page-subtitle">View the treatment history of your pets.</p>

  <div class="card">
    <h3>All Treatments</h3>
    <div id="treatmentHistoryTable">Loading...</div>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/table.css">
<script>
const userId = <?= (int)$userId ?>;
</script>
<script src="/iLoveVet/assets/js/users/treatment_history.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
