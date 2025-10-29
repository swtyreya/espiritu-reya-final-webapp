<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $stmt = $pdo->query("SELECT DATE_FORMAT(appointment_date, '%Y-%m') AS month, COUNT(*) AS total
                         FROM appointments
                         WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                         GROUP BY month
                         ORDER BY month ASC");
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Failed to get appointment trends']);
}
