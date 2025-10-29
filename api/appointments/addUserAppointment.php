<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';
session_start();

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$pet_id = $data['pet_id'] ?? null;
$treatment_id = $data['treatment_id'] ?? null;
$appointment_date = $data['appointment_date'] ?? null;

if (empty($pet_id) || empty($treatment_id) || empty($appointment_date)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'All fields are required.']);
  exit;
}

try {
  // Verify that the pet belongs to the logged-in owner
  $checkPet = $pdo->prepare("SELECT id FROM pets WHERE id = ? AND owner_id = ?");
  $checkPet->execute([$pet_id, $userId]);
  if (!$checkPet->fetch()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'You can only book for your own pets.']);
    exit;
  }

  // Get the treatment type name for reason
  $stmt = $pdo->prepare("SELECT treatment_type FROM treatments WHERE id = ?");
  $stmt->execute([$treatment_id]);
  $treatment = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$treatment) {
    throw new Exception("Treatment not found.");
  }

  $reason = $treatment['treatment_type'];

  // Insert appointment
  $insertAppt = $pdo->prepare("
    INSERT INTO appointments (owner_id, treatment_id, appointment_date, reason, status, created_at)
    VALUES (?, ?, ?, ?, 'scheduled', NOW())
  ");
  $insertAppt->execute([$userId, $treatment_id, $appointment_date, $reason]);

  $appointment_id = $pdo->lastInsertId();

  // Link appointment to treatment (update treatment table)
  $updateTreat = $pdo->prepare("UPDATE treatments SET appointment_id = ? WHERE id = ?");
  $updateTreat->execute([$appointment_id, $treatment_id]);

  log_activity($pdo, "User scheduled appointment (ID: $appointment_id)", 'appointments', $appointment_id);

  echo json_encode(['success' => true, 'message' => 'Appointment booked successfully!']);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to create appointment', 'details' => $e->getMessage()]);
}
