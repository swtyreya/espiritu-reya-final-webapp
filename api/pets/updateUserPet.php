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
  $stmt = $pdo->prepare("
    UPDATE pets 
    SET pet_name = ?, species = ?, breed = ?, birth_date = ?, sex = ?, notes = ?
    WHERE id = ? AND owner_id = ?
  ");
  $stmt->execute([
    $data['pet_name'],
    $data['species'],
    $data['breed'],
    $data['birth_date'],
    $data['sex'],
    $data['notes'],
    $data['id'],
    $userId
  ]);

  log_activity($pdo, "User updated pet '{$data['pet_name']}'", 'pets', $data['id']);

  echo json_encode(['success' => true, 'message' => 'Pet updated successfully']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to update pet', 'details' => $e->getMessage()]);
}
