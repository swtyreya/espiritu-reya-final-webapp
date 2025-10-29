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
if (empty($data['pet_name']) || empty($data['species'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Missing required fields']);
  exit;
}

try {
  $stmt = $pdo->prepare("
    INSERT INTO pets (owner_id, pet_name, species, breed, birth_date, sex, notes, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
  ");
  $stmt->execute([
    $userId,
    $data['pet_name'],
    $data['species'],
    $data['breed'] ?? null,
    $data['birth_date'] ?? null,
    $data['sex'] ?? null,
    $data['notes'] ?? null
  ]);

  $id = $pdo->lastInsertId();
  log_activity($pdo, "User added new pet '{$data['pet_name']}'", 'pets', $id);

  echo json_encode(['success' => true, 'message' => 'Pet added successfully']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to add pet', 'details' => $e->getMessage()]);
}
