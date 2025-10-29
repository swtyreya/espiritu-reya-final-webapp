<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    if (!empty($_GET['id'])) {
        // single user fetch for edit
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($user ?: []);
        exit;
    }

    // fetch all users for table
    $stmt = $pdo->query("
        SELECT 
          id,
          CONCAT(firstName, ' ', lastName) AS fullName,
          email,
          role,
          contact_number,
          CONCAT(house_no, ', ', street, ', ', barangay, ', ', city, ', ', province) AS address
        FROM users
        ORDER BY created_at DESC
    ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch users', 'details' => $e->getMessage()]);
}
