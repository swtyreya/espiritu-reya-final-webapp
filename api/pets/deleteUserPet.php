<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';
session_start();

$userId = $_SESSION['user']['id'] ?? null;
$data = json_decode(file_get_contents('php://input'), true);

if (!$userId || empty($data['id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Invalid request']);
  exit;
}

try {
  // ✅ Check if the pet belongs to the current user
  $check = $pdo->prepare("SELECT pet_name FROM pets WHERE id = ? AND owner_id = ?");
  $check->execute([$data['id'], $userId]);
  $pet = $check->fetch(PDO::FETCH_ASSOC);

  if (!$pet) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete this pet.']);
    exit;
  }

  // ✅ Delete the pet
  $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ? AND owner_id = ?");
  $stmt->execute([$data['id'], $userId]);

  // ✅ Log the deletion
  log_activity($pdo, "User deleted pet '{$pet['pet_name']}' (ID: {$data['id']})", 'pets', $data['id']);

  echo json_encode(['success' => true, 'message' => 'Pet deleted successfully.']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Failed to delete pet',
    'details' => $e->getMessage()
  ]);
}
