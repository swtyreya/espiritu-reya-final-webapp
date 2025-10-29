<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
session_start();

$userId = $_SESSION['user']['id'] ?? null;

if (!$userId) {
  http_response_code(403);
  echo json_encode(['error' => 'Unauthorized']);
  exit;
}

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
    WHERE p.owner_id = ?
    ORDER BY v.date_administered DESC
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId]);
  $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode($records);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to load vaccination records', 'details' => $e->getMessage()]);
}
