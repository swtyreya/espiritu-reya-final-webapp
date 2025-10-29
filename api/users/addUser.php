<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$required = ['firstName','lastName','email','password','role'];
foreach ($required as $r) {
    if (empty($data[$r])) {
        http_response_code(400);
        echo json_encode(['success'=>false, 'message'=>"Missing field: $r"]);
        exit;
    }
}

try {
    // check if email exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->execute([$data['email']]);
    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode(['success'=>false, 'message'=>'Email already exists']);
        exit;
    }

    $stmt = $pdo->prepare("
      INSERT INTO users 
      (firstName, lastName, midInitial, email, password, role, contact_number, house_no, street, barangay, city, province, created_at)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
      trim($data['firstName']),
      trim($data['lastName']),
      trim($data['midInitial'] ?? ''),
      trim($data['email']),
      password_hash($data['password'], PASSWORD_DEFAULT),
      trim($data['role']),
      trim($data['contact_number'] ?? ''),
      trim($data['house_no'] ?? ''),
      trim($data['street'] ?? ''),
      trim($data['barangay'] ?? ''),
      trim($data['city'] ?? ''),
      trim($data['province'] ?? '')
    ]);

    echo json_encode(['success'=>true, 'message'=>'User added successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'message'=>'Failed to create user', 'details'=>$e->getMessage()]);
}
