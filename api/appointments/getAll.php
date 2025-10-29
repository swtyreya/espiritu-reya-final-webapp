<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $sql = "
        SELECT 
            a.id,
            p.pet_name AS pet_name,
            COALESCE(
                CONCAT(u1.firstName, ' ', u1.lastName),
                CONCAT(u2.firstName, ' ', u2.lastName),
                '(No Owner)'
            ) AS owner_name,
            DATE_FORMAT(a.appointment_date, '%Y-%m-%d %H:%i') AS appointment_date,
            a.reason,
            a.status
        FROM appointments a
        LEFT JOIN treatments t ON a.treatment_id = t.id
        LEFT JOIN pets p ON t.pet_id = p.id
        LEFT JOIN users u1 ON a.owner_id = u1.id
        LEFT JOIN users u2 ON p.owner_id = u2.id
        ORDER BY a.appointment_date DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($appointments);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to fetch appointments',
        'details' => $e->getMessage()
    ]);
}
