<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$id = $_GET['id'] ?? null;
if (empty($id)) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing treatment ID']);
  exit;
}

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
      DATE_FORMAT(t.treatment_date, '%Y-%m-%dT%H:%i') AS treatment_date,
      DATE_FORMAT(t.next_visit, '%Y-%m-%dT%H:%i') AS next_visit
    FROM treatments t
    LEFT JOIN pets p ON t.pet_id = p.id
    LEFT JOIN users u ON t.vet_id = u.id
    WHERE t.id = ?
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([$id]);
  $record = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$record) {
    http_response_code(404);
    echo json_encode(['error' => 'Treatment record not found']);
    exit;
  }

  echo json_encode($record);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to fetch record', 'details' => $e->getMessage()]);
}
?>
