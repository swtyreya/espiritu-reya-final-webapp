<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';
session_start();

$userId = $_SESSION['user']['id'] ?? null;
$id = $_GET['id'] ?? null;

if (!$userId || !$id) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Invalid request']);
  exit;
}

try {
  // Ensure the appointment belongs to this user
  $stmt = $pdo->prepare("SELECT id FROM appointments WHERE id = ? AND owner_id = ?");
  $stmt->execute([$id, $userId]);
  if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Appointment not found or unauthorized']);
    exit;
  }

  // Update status
  $update = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
  $update->execute([$id]);

  log_activity($pdo, "User cancelled appointment ID $id", 'appointments', $id);

  echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to cancel appointment', 'details' => $e->getMessage()]);
}
