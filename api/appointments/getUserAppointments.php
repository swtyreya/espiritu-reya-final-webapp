<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
session_start();

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit;
}

try {
  $sql = "
    SELECT 
      a.id,
      p.pet_name,
      t.treatment_type AS treatment_name,
      a.appointment_date,
      a.reason,
      a.status,
      a.created_at
    FROM appointments a
    LEFT JOIN treatments t ON a.treatment_id = t.id
    LEFT JOIN pets p ON t.pet_id = p.id
    WHERE a.owner_id = ?
    ORDER BY a.appointment_date DESC
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId]);
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to fetch appointments', 'details' => $e->getMessage()]);
}
