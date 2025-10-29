<?php
// includes/footer.php
?>
<footer class="site-footer">
  <div class="container">
    <p>&copy; <?=date('Y')?> iLoveVet. All rights reserved.</p>
  </div>
</footer>
<!-- ✅ Notification Container -->
<div id="notificationBox" class="notification-box"></div>

<style>
/* ✅ Simple notification style */
.notification-box {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
}
.notification {
  background: #4e73df;
  color: white;
  padding: 12px 18px;
  border-radius: 6px;
  margin-top: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
  animation: fadeInOut 4s ease forwards;
}
.notification.error { background: #e74a3b; }
.notification.success { background: #1cc88a; }
@keyframes fadeInOut {
  0% { opacity: 0; transform: translateY(-10px); }
  10%,90% { opacity: 1; transform: translateY(0); }
  100% { opacity: 0; transform: translateY(-10px); }
}
</style>

<script>
function showNotification(message, type='info') {
  const box = document.getElementById('notificationBox');
  const notif = document.createElement('div');
  notif.className = `notification ${type}`;
  notif.textContent = message;
  box.appendChild(notif);
  setTimeout(() => notif.remove(), 4000);
}

// ✅ Override default JS alert
window.alert = (msg) => showNotification(msg, 'info');
</script>

<script>
function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.querySelector('.overlay');
  sidebar.classList.toggle('active');
  overlay.classList.toggle('active');
}
</script>


</body>
</html>
