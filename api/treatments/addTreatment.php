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

if (empty($data['pet_id']) || empty($data['treatment_type']) || empty($data['treatment_date'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Missing required fields (pet_id, treatment_type, treatment_date).']);
  exit;
}

try {
  // 🟢 Verify pet exists
  $stmt = $pdo->prepare("SELECT pet_name FROM pets WHERE id = ?");
  $stmt->execute([$data['pet_id']]);
  $pet = $stmt->fetchColumn();
  if (!$pet) {
    echo json_encode(['success' => false, 'message' => 'Pet not found.']);
    exit;
  }

  // Vet ID from session
  $vetId = $_SESSION['user']['id'] ?? null;

  // Insert
  $stmt = $pdo->prepare("
    INSERT INTO treatments (pet_id, vet_id, treatment_type, diagnosis, treatment, medication, treatment_date, next_visit)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
  ");
  $stmt->execute([
    $data['pet_id'],
    $vetId,
    $data['treatment_type'],
    $data['diagnosis'] ?? null,
    $data['treatment'] ?? null,
    $data['medication'] ?? null,
    $data['treatment_date'],
    $data['next_visit'] ?? null
  ]);

  $newId = $pdo->lastInsertId();

  // Log
  $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
  $action = "Added treatment '{$data['treatment_type']}' for pet '{$pet}'";
  log_activity($pdo, $action, 'treatments', $newId);

  echo json_encode(['success' => true, 'message' => 'Treatment added successfully']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to add treatment', 'details' => $e->getMessage()]);
}
