<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $sql = "
        SELECT 
            p.id,
            p.pet_name,
            p.species,
            p.breed,
            p.sex,
            CONCAT(u.firstName, ' ', u.lastName) AS owner_name
        FROM pets p
        LEFT JOIN users u ON p.owner_id = u.id
        ORDER BY p.created_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($pets);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to fetch pet records',
        'details' => $e->getMessage()
    ]);
}
