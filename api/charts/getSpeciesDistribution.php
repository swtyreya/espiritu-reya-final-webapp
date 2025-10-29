<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$ownerId = isset($_GET['owner_id']) ? (int)$_GET['owner_id'] : null;

try {
    if ($ownerId) {
        $stmt = $pdo->prepare('SELECT species, COUNT(*) AS count FROM pets WHERE owner_id = ? GROUP BY species ORDER BY count DESC');
        $stmt->execute([$ownerId]);
    } else {
        $stmt = $pdo->query('SELECT species, COUNT(*) AS count FROM pets GROUP BY species ORDER BY count DESC');
    }
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Failed to get species distribution']);
}
