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
if (!$data) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Invalid input']);
  exit;
}

try {
  $sql = "UPDATE users SET 
            firstName = ?, 
            midInitial = ?, 
            lastName = ?, 
            email = ?, 
            contact_number = ?, 
            house_no = ?, 
            street = ?, 
            barangay = ?, 
            city = ?, 
            province = ?" .
            (!empty($data['password']) ? ", password = ?" : "") . 
            " WHERE id = ?";

  $params = [
    $data['first_name'],
    $data['mid_initial'],
    $data['last_name'],
    $data['email'],
    $data['contact_number'],
    $data['house_no'],
    $data['street'],
    $data['barangay'],
    $data['city'],
    $data['province']
  ];

  if (!empty($data['password'])) {
    $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
  }

  $params[] = $userId;

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);

  log_activity($pdo, "User updated their profile information", 'users', $userId);

  // Refresh session
  $stmt2 = $pdo->prepare("SELECT * FROM users WHERE id = ?");
  $stmt2->execute([$userId]);
  $_SESSION['user'] = $stmt2->fetch(PDO::FETCH_ASSOC);

  echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to update profile', 'details' => $e->getMessage()]);
}
