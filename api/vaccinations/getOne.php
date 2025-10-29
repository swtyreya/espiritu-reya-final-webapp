<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$id = $_GET['id'] ?? null;
if (empty($id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing vaccination ID']);
    exit;
}

try {
    $sql = "
        SELECT 
            v.id,
            v.pet_id,
            v.vaccine_type_id,
            p.pet_name,
            vt.name AS vaccine_name,
            vt.description,
            v.date_administered,
            v.next_due_date,
            v.notes,
            CASE 
                WHEN v.next_due_date IS NULL THEN 'N/A'
                WHEN v.next_due_date >= CURDATE() THEN 'Up to Date'
                ELSE 'Overdue'
            END AS status
        FROM vaccinations v
        LEFT JOIN pets p ON v.pet_id = p.id
        LEFT JOIN vaccine_types vt ON v.vaccine_type_id = vt.id
        WHERE v.id = ?
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        http_response_code(404);
        echo json_encode(['error' => 'Vaccination record not found']);
        exit;
    }

    echo json_encode($record);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch record', 'details' => $e->getMessage()]);
}
?>
