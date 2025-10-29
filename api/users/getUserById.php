<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing user ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("SELECT id, firstName, lastName, midInitial, email, role, contact_number, house_no, street, barangay, city, province FROM users WHERE id = ?");
  $stmt->execute([$id]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user) {
    echo json_encode($user);
  } else {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
  }
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
}
