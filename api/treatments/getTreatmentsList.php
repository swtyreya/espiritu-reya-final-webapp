<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
// session_start();

// $userId = $_SESSION['user']['id'] ?? null;

// if (!$userId) {
//   http_response_code(403);
//   echo json_encode(['error' => 'Unauthorized']);
//   exit;
// }

try {
  $sql = "
    SELECT 
      t.id, 
      CONCAT(t.treatment_type, ' - ', p.pet_name) AS treatment_label
    FROM treatments t
    INNER JOIN pets p ON t.pet_id = p.id
    WHERE p.owner_id = ?
    ORDER BY p.pet_name ASC
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId]);
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Failed to fetch treatments', 'details' => $e->getMessage()]);
}
?>
