<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<header class="site-header">
  <div class="container header-inner">
    <div class="logo"><a href="/iLoveVet/">iLoveVet</a></div>
    <div class="header-actions">
      <?php if(!empty($_SESSION['user'])): ?>
        <span class="small">Hello, <?=htmlspecialchars($_SESSION['user']['firstName'] ?? 'User')?></span>
        <a class="btn" href="/iLoveVet/pages/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn" href="/iLoveVet/pages/login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
 <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
<div class="overlay" onclick="toggleSidebar()"></div>
<script>
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('active');
  document.querySelector('.overlay').classList.toggle('active');
}
</script>
</header>
