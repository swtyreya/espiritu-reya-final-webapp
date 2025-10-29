<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['staff', 'vet']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_staff.php';
?>

<div class="container">
  <h2>💉 Vaccination Records</h2>
  <p>Record and manage pet vaccinations.</p>

  <button onclick="openVaccineModal()">➕ Add Vaccination</button>
  <div class="card">
    <h3>Vaccination List</h3>
    <div id="vaccineTable"></div>
  </div>
</div>

<!-- Vaccine Modal -->
<div id="vaccineModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h2 id="vaccineModalTitle">Add Vaccination</h2>
    <form id="vaccineForm">
      <input type="hidden" id="vaccineId">

      <label>Pet Name</label>
      <input type="text" id="pet_name" readonly>

      <label>Vaccine Name</label>
      <select id="vaccine_name" required>
      <option value="">-- Select Vaccine --</option>
      </select>


      <label>Date Administered</label>
      <input type="date" id="date_administered" required>

      <label>Next Due Date</label>
      <input type="date" id="next_due_date">

      <label>Description</label>
      <textarea id="description"></textarea>

      <label>Notes</label>
      <textarea id="notes"></textarea>

      <div class="modal-actions">
        <button type="submit">Save</button>
        <button type="button" onclick="closeVaccineModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/staff/vaccinations.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
