<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
    $sql = "
        SELECT 
            v.id,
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
        ORDER BY v.date_administered DESC
    ";
    $stmt = $pdo->query($sql);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch vaccinations', 'details' => $e->getMessage()]);
}
?>
