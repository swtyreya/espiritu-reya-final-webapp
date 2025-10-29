<?php
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

$userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

try {
    $sql = "
        SELECT 
            a.id,
            a.date,
            a.time,
            a.reason,
            p.name AS pet_name
        FROM appointments a
        JOIN pets p ON a.pet_id = p.id
        WHERE p.user_id = ?
        ORDER BY a.date DESC, a.time DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($appointments);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch appointments', 'details' => $e->getMessage()]);
}
