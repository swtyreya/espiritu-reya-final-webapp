<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) session_start();
$role = $_SESSION['user']['role'] ?? '';
?>
<nav class="navbar">
  <div class="container">
    <ul class="nav-list">
      <li><a href="/iLoveVet/">Home</a></li>
      <?php if($role === 'admin'): ?>
        <li><a href="/iLoveVet/pages/dashboard_admin.php">Admin Dashboard</a></li>
      <?php elseif($role === 'vet' || $role === 'staff'): ?>
        <li><a href="/iLoveVet/pages/dashboard_staff.php">Staff Dashboard</a></li>
      <?php else: ?>
        <li><a href="/iLoveVet/pages/dashboard_user.php">My Dashboard</a></li>
      <?php endif; ?>
      <li><a href="/iLoveVet/pages/appointments.php">Appointments</a></li>
      <li><a href="/iLoveVet/pages/pets.php">Pets</a></li>
    </ul>
  </div>
</nav>
