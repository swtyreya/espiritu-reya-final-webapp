<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
session_start();

// ✅ Ensure user is logged in
$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit;
}

try {
  $stmt = $pdo->prepare("
  SELECT id, pet_name, species, breed, birth_date, sex, notes FROM pets WHERE owner_id = ?");
  $stmt->execute([$userId]);
  $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode($pets);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to load pets']);
}
