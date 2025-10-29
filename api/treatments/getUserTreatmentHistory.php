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
      t.id,
      p.pet_name,
      CONCAT(v.firstName, ' ', v.lastName) AS vet_name,
      t.treatment_type,
      t.diagnosis,
      t.treatment,
      t.medication,
      DATE_FORMAT(t.treatment_date, '%Y-%m-%d') AS treatment_date,
      DATE_FORMAT(t.next_visit, '%Y-%m-%d') AS next_visit
    FROM treatments t
    INNER JOIN pets p ON t.pet_id = p.id
    LEFT JOIN users v ON t.vet_id = v.id
    WHERE p.owner_id = ?
    ORDER BY t.treatment_date DESC
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId]);
  $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode($treatments);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'error' => 'Failed to fetch treatment history',
    'details' => $e->getMessage()
  ]);
}
?>
