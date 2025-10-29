<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_admin.php';
?>

<div class="container">
  <h2>Pet Records</h2>
  <p>Access and manage information of all registered pets in the clinic.</p>

  <div class="card">
    <h3>Registered Pets</h3>
    <div id="petsTable"></div>
  </div>
</div>

<!-- 🐾 Pet Modal -->
<div id="petModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3 id="modalTitle">Edit Pet Record</h3>
    <form id="petForm">
      <input type="hidden" id="petId">

      <label>Pet Name</label>
      <input type="text" id="pet_name" required>

      <label>Species</label>
      <input type="text" id="species" required>

      <label>Breed</label>
      <input type="text" id="breed">

      <label>Sex</label>
      <select id="sex" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

      <div class="modal-actions">
        <button type="submit" class="btn">💾 Save</button>
        <button type="button" class="btn-secondary" onclick="closePetModal()">✖ Close</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/admin/pets.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
