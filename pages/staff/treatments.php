<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['staff', 'vet']); // ✅ allow staff and vet only
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_staff.php';
?>

<div class="container">
  <h2>Treatment Records</h2>
  <p>Manage and record treatments for pets.</p>

  <div class="card">
    <h3>All Treatments</h3>
    <div id="treatmentTable">Loading treatments...</div>
    <button id="openAddTreatmentBtn" class="btn">➕ Add Treatment</button>
  </div>
</div>

<!-- Treatment Modal -->
<div id="treatmentModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3 id="treatmentModalTitle">Add Treatment</h3>
    <form id="treatmentForm">
      <input type="hidden" id="treatmentId" value="">

      <label for="pet_id">Pet</label>
      <select id="pet_id" required>
        <option value="">-- Select Pet --</option>
      </select>

      <label for="treatment_type">Treatment Type</label>
      <input type="text" id="treatment_type">

      <label for="diagnosis">Diagnosis</label>
      <input type="text" id="diagnosis">

      <label for="treatment_notes">Treatment / Procedure</label>
      <textarea id="treatment_notes" rows="3"></textarea>

      <label for="medication">Medication</label>
      <input type="text" id="medication">

      <label for="treatment_date">Treatment Date & Time</label>
      <input type="datetime-local" id="treatment_date">

      <label for="next_visit">Next Visit (optional)</label>
      <input type="datetime-local" id="next_visit">

      <div class="modal-actions">
        <button type="submit" class="btn">Save</button>
        <button type="button" class="btn-secondary" id="closeTreatmentModal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/staff/treatments.js" defer></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
