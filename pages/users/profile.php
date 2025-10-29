<?php 
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/auth.php';
require_role(['owner','user','admin','vet','staff']);
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_user.php';

$user = $_SESSION['user'];
?>

<div class="container profile-container">
  <h2>👤 My Profile</h2>
  <p class="page-subtitle">Update your personal and contact information below.</p>

  <div class="card profile-card">
    <form id="profileForm">
      <input type="hidden" id="user_id" value="<?= (int)$user['id'] ?>">

      <div class="grid-2">
        <div>
          <label>First Name:</label>
          <input type="text" id="first_name" value="<?= htmlspecialchars($user['firstName']) ?>" required>

          <label>Middle Initial:</label>
          <input type="text" id="mid_initial" value="<?= htmlspecialchars($user['midInitial']) ?>">

          <label>Last Name:</label>
          <input type="text" id="last_name" value="<?= htmlspecialchars($user['lastName']) ?>" required>

          <label>Email:</label>
          <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>

          <label>Contact Number:</label>
          <input type="text" id="contact_number" value="<?= htmlspecialchars($user['contact_number'] ?? '') ?>">
        </div>

        <div>
          <h4>🏠 Address</h4>
          <label>House No.:</label>
          <input type="text" id="house_no" value="<?= htmlspecialchars($user['house_no'] ?? '') ?>">

          <label>Street:</label>
          <input type="text" id="street" value="<?= htmlspecialchars($user['street'] ?? '') ?>">

          <label>Barangay:</label>
          <input type="text" id="barangay" value="<?= htmlspecialchars($user['barangay'] ?? '') ?>">

          <label>City:</label>
          <input type="text" id="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>">

          <label>Province:</label>
          <input type="text" id="province" value="<?= htmlspecialchars($user['province'] ?? '') ?>">
        </div>
      </div>

      <hr>
      <h4>🔒 Change Password</h4>
      <label>New Password:</label>
      <input type="password" id="password" placeholder="Leave blank to keep current password">

      <div class="profile-actions">
        <button type="submit" class="btn">💾 Save Changes</button>
        <button type="button" class="btn-secondary" onclick="resetForm()">Reset</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/profile.css">
<script src="/iLoveVet/assets/js/users/profile.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
