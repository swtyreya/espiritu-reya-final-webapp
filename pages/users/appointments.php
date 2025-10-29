<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role(['owner','user']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_user.php';
$uid = $_SESSION['user']['id'];
?>
<div class="container">
  <h2>📅 My Appointments</h2>
  <button class="btn" onclick="openAppointmentModal()">+ Schedule Appointment</button>

  <div class="card">
    <div id="appointmentsTable">Loading...</div>
  </div>
</div>

<!-- Appointment Modal -->
<div id="appointmentModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3>Schedule Appointment</h3>
    <form id="appointmentForm">
      <label>Pet:</label>
      <select id="pet_id" required></select>

      <label>Date & Time:</label>
      <input type="datetime-local" id="appointment_date" required>

      <label>Treatment / Reason:</label>
      <select id="treatment_id" required>
        <option value="">Select Treatment</option>
      </select>


      <button type="submit" class="btn">Save</button>
      <button type="button" class="btn-secondary" onclick="closeAppointmentModal()">Cancel</button>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script>
const userId = <?= (int)$uid ?>;
</script>
<script src="/iLoveVet/assets/js/users/appointments.js"></script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
