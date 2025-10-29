<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

try {
  $stmt = $pdo->prepare("
    SELECT 
        a.id,
        DATE_FORMAT(a.appointment_date, '%Y-%m-%d') AS appointment_date,
        TIME_FORMAT(a.appointment_time, '%h:%i %p') AS appointment_time,
        a.status,
        p.pet_name,
        CONCAT(v.firstName, ' ', v.lastName) AS vet_name
    FROM appointments a
    LEFT JOIN pets p ON a.pet_id = p.id
    LEFT JOIN users v ON a.vet_id = v.id
    WHERE a.appointment_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY a.appointment_date ASC
  ");
  $stmt->execute();
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to fetch upcoming appointments', 'details' => $e->getMessage()]);
}
?>
