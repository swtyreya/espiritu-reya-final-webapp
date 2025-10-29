<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;

if (empty($id)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Missing treatment ID']);
  exit;
}

// 🟢 Fetch current record
$currentStmt = $pdo->prepare("
  SELECT t.*, p.pet_name 
  FROM treatments t
  LEFT JOIN pets p ON t.pet_id = p.id
  WHERE t.id = ?
");
$currentStmt->execute([$id]);
$current = $currentStmt->fetch(PDO::FETCH_ASSOC);
if (!$current) {
  http_response_code(404);
  echo json_encode(['success' => false, 'message' => 'Treatment record not found']);
  exit;
}

$fields = [];
$params = [];
$changes = [];

// Update pet (if name changed)
if (!empty($data['pet_name']) && $data['pet_name'] !== $current['pet_name']) {
  $stmtPet = $pdo->prepare("SELECT id FROM pets WHERE pet_name = ?");
  $stmtPet->execute([$data['pet_name']]);
  $petId = $stmtPet->fetchColumn();
  if ($petId) {
    $fields[] = 'pet_id = ?';
    $params[] = $petId;
    $changes[] = "Pet: '{$current['pet_name']}' → '{$data['pet_name']}'";
  }
}

// Compare other fields
$map = [
  'treatment_type' => 'Treatment Type',
  'diagnosis' => 'Diagnosis',
  'treatment' => 'Treatment',
  'medication' => 'Medication',
  'treatment_date' => 'Treatment Date',
  'next_visit' => 'Next Visit'
];

foreach ($map as $field => $label) {
  if (isset($data[$field]) && $data[$field] != $current[$field]) {
    $fields[] = "$field = ?";
    $params[] = $data[$field];
    $changes[] = "{$label} updated";
  }
}

if (empty($fields)) {
  echo json_encode(['success' => false, 'message' => 'No changes detected']);
  exit;
}

$params[] = $id;
$sql = "UPDATE treatments SET " . implode(', ', $fields) . " WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Log changes
$pet = $data['pet_name'] ?? $current['pet_name'];
$actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
$changeSummary = implode('; ', $changes);
$action = "Updated treatment record for '{$pet}': {$changeSummary}";
log_activity($pdo, $action, 'treatments', $id);

echo json_encode(['success' => true, 'message' => 'Treatment updated successfully.']);
?>
