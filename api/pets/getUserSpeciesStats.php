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
  $stmt = $pdo->prepare("SELECT species, COUNT(*) as count FROM pets WHERE owner_id = ? GROUP BY species");
  $stmt->execute([$userId]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $labels = array_column($rows, 'species');
  $counts = array_map('intval', array_column($rows, 'count'));

  echo json_encode(['labels' => $labels, 'counts' => $counts]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to fetch species stats']);
}
