<?php
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

try {
    $sql = "
        SELECT 
            l.log_id AS log_id,
            CONCAT(u.firstName, ' ', u.lastName) AS user_name,
            u.role,
            l.action,
            l.entity,
            l.entity_id,
            l.timestamp
        FROM activity_logs l
        LEFT JOIN users u ON l.user_id = u.id
        ORDER BY l.timestamp DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($logs);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch logs', 'details' => $e->getMessage()]);
}
