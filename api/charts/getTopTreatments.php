<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $stmt = $pdo->query("SELECT treatment_type, COUNT(*) AS total FROM treatments GROUP BY treatment_type ORDER BY total DESC LIMIT 5");
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Failed to get top treatments']);
}
