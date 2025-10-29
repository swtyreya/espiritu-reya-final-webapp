<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$id = $_GET['id'] ?? null;
if (empty($id)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Missing treatment ID']);
  exit;
}

try {
  $stmt = $pdo->prepare("
    SELECT t.id, p.pet_name, t.treatment_type, t.diagnosis, t.treatment_date
    FROM treatments t
    LEFT JOIN pets p ON t.pet_id = p.id
    WHERE t.id = ?
  ");
  $stmt->execute([$id]);
  $record = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$record) {
    echo json_encode(['success' => false, 'message' => 'Treatment not found']);
    exit;
  }

  $del = $pdo->prepare("DELETE FROM treatments WHERE id = ?");
  $del->execute([$id]);

  $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
  $pet = $record['pet_name'] ?? '(Unknown Pet)';
  $treatment = $record['treatment_type'] ?? '(Unknown Treatment)';
  $action = "Deleted treatment '{$treatment}' for pet '{$pet}' (Date: {$record['treatment_date']})";
  log_activity($pdo, $action, 'treatments', $id);

  echo json_encode(['success' => true, 'message' => 'Treatment deleted successfully.']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to delete record', 'details' => $e->getMessage()]);
}
?>
