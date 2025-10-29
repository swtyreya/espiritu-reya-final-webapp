<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

// ✅ Accept both JSON and form-data
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

// ✅ Validate user ID
if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing user ID']);
    exit;
}

$id = (int)$data['id'];
$fields = [];
$params = [];

// ✅ Columns to update
$columns = [
    'firstName', 'lastName', 'midInitial', 'email', 'role',
    'contact_number', 'house_no', 'street', 'barangay', 'city', 'province'
];

// ✅ Build update query dynamically
foreach ($columns as $col) {
    if (isset($data[$col])) {
        $fields[] = "$col = ?";
        $params[] = trim($data[$col]);
    }
}

// ✅ Optional password update
if (!empty($data['password'])) {
    $fields[] = "password = ?";
    $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
}

if (empty($fields)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No fields to update']);
    exit;
}

$params[] = $id;
$sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // ✅ Check if anything changed
    if ($stmt->rowCount() > 0) {
        log_activity($pdo, "Admin updated user ID {$id}", 'users', $id);
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['success' => true, 'message' => 'No changes detected']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database update failed',
        'details' => $e->getMessage()
    ]);
}
