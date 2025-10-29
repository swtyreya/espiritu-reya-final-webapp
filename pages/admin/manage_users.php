<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Manage Users</h2>
  <p>Here you can add, update, or delete users such as admin, staff, and pet owners.</p>

  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <h3>Users Table</h3>
      <button class="btn" onclick="openUserModal()">➕ Add New User</button>
    </div>
    <div id="usersTable"></div>
  </div>
</div>

<!-- ✅ Add/Edit User Modal -->
<!-- ✅ Add/Edit User Modal -->
<div id="userModal" class="modal" style="display:none;">
  <div class="modal-content" style="max-width: 700px;">
    <span class="close" onclick="closeUserModal()">&times;</span>
    <h3 id="modalTitle">Add User</h3>

    <form id="userForm">
      <input type="hidden" id="userId">

      <div class="grid-2">
        <div>
          <label>First Name</label>
          <input type="text" id="firstName" required>
        </div>
        <div>
          <label>Last Name</label>
          <input type="text" id="lastName" required>
        </div>
      </div>

      <div class="grid-3">
        <div>
          <label>Middle Initial</label>
          <input type="text" id="midInitial" maxlength="1" placeholder="M">
        </div>
        <div>
          <label>Email</label>
          <input type="email" id="email" required>
        </div>
        <div>
          <label>Role</label>
          <select id="role" required>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="user">User</option>
          </select>
        </div>
      </div>

      <!-- Password Field (Hidden in Edit Mode) -->
      <div id="passwordField">
        <label>Password</label>
        <input type="password" id="password" placeholder="Enter password">
      </div>

      <div class="grid-2">
        <div>
          <label>Contact Number</label>
          <input type="text" id="contact_number" placeholder="09XXXXXXXXX">
        </div>
        <div>
          <label>House No.</label>
          <input type="text" id="house_no" placeholder="e.g. 123">
        </div>
      </div>

      <div class="grid-3">
        <div>
          <label>Street</label>
          <input type="text" id="street" placeholder="Street">
        </div>
        <div>
          <label>Barangay</label>
          <input type="text" id="barangay" placeholder="Barangay">
        </div>
        <div>
          <label>City</label>
          <input type="text" id="city" placeholder="City">
        </div>
      </div>

      <div>
        <label>Province</label>
        <input type="text" id="province" placeholder="Province">
      </div>

      <div style="margin-top:15px; text-align:right;">
        <button type="submit" class="btn">💾 Save</button>
        <button type="button" class="btn-secondary" onclick="closeUserModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>


<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/admin/manage_users.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
