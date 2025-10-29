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
            id,
            name,
            species,
            breed,
            age,
            sex
        FROM pets
        WHERE user_id = ?
        ORDER BY name ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($pets);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch pets', 'details' => $e->getMessage()]);
}
