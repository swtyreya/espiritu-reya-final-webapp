<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $sql = "
        SELECT 
            t.id AS treatment_id,
            p.pet_name,
            CONCAT(u.firstName, ' ', u.lastName) AS vet_name,
            t.treatment_type,
            t.diagnosis,
            t.treatment,
            t.medication,
            DATE_FORMAT(t.treatment_date, '%Y-%m-%d %H:%i') AS treatment_date,
            DATE_FORMAT(t.next_visit, '%Y-%m-%d %H:%i') AS next_visit
        FROM treatments t
        LEFT JOIN pets p ON t.pet_id = p.id
        LEFT JOIN users u ON t.vet_id = u.id
        ORDER BY t.treatment_date DESC
    ";

    $stmt = $pdo->query($sql);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($records);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to fetch treatments',
        'details' => $e->getMessage()
    ]);
}
?>
