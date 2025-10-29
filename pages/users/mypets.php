<?php 
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/auth.php';
require_role(['owner','user','admin','vet','staff']);
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_user.php';
?>

<div class="container">
  <h2>🐾 My Pets</h2>
  <p class="page-subtitle">Manage your registered pets here.</p>

  <div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
      <h3>Pet Records</h3>
      <button class="btn" onclick="openPetModal()">➕ Add Pet</button>
    </div>
    <div id="petsTable">Loading...</div>
  </div>
</div>

<!-- 🧩 Modal for Add/Edit -->
<div id="petModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3 id="modalTitle">Add Pet</h3>
    <form id="petForm">
      <input type="hidden" id="pet_id">

      <label for="pet_name">Pet Name:</label>
      <input type="text" id="pet_name" required>

      <label for="species">Species:</label>
      <input type="text" id="species" required>

      <label for="breed">Breed:</label>
      <input type="text" id="breed">

      <label for="birth_date">Birth Date:</label>
      <input type="date" id="birth_date">

      <label for="sex">Sex:</label>
      <select id="sex" required>
        <option value="">Select Sex</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

      <label for="notes">Notes:</label>
      <textarea id="notes" rows="3" placeholder="Any notes about your pet..."></textarea>

      <div style="margin-top:10px;">
        <button type="submit" class="btn">Save</button>
        <button type="button" class="btn-secondary" onclick="closePetModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/users/mypets.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
