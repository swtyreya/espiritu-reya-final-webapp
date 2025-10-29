<?php 
require_once __DIR__ . '/../../includes/auth.php';
require_role(['admin', 'staff']);
$bodyClass = 'with-sidebar';
require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar_staff.php';
?>

<div class="container">
  <h2>Appointments</h2>
  <p>View and manage all appointments made in the clinic.</p>

  <div class="card">
    <div class="card-header">
      <h3>Upcoming Appointments</h3>
      <button class="btn" onclick="openAddAppointment()">➕ Add Appointment</button>
    </div>
    <div id="appointmentsTable"></div>
  </div>
</div>

<!-- Modal for Add/Edit Appointment -->
<div id="appointmentModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3 id="modalTitle">Add Appointment</h3>
    <form id="appointmentForm">
      <input type="hidden" id="appointmentId">

      <label for="petSelect">Select Pet:</label>
      <select id="petSelect" required></select>

      <label>Date & Time:</label>
      <input type="datetime-local" id="appointmentDate" required>

      <label>Reason:</label>
      <input type="text" id="appointmentReason" required>

      <label>Status:</label>
      <select id="appointmentStatus" required>
        <option value="scheduled">Scheduled</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
      </select>

      <button type="submit" class="btn">Save</button>
      <button type="button" class="btn-secondary" onclick="closeAppointmentModal()">Cancel</button>
    </form>
  </div>
</div>

<link rel="stylesheet" href="/iLoveVet/assets/css/modal.css">
<script src="/iLoveVet/assets/js/staff/appointments.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
