<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? ($_GET['id'] ?? null);

if (empty($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit;
}

try {
    // ✅ Get pet info before deleting
    $petStmt = $pdo->prepare("SELECT pet_name, species FROM pets WHERE id = ?");
    $petStmt->execute([$id]);
    $pet = $petStmt->fetch(PDO::FETCH_ASSOC);

    if (!$pet) {
        echo json_encode(['success' => false, 'message' => 'Pet not found']);
        exit;
    }

    // ✅ Delete pet record
    $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
    $stmt->execute([$id]);

    // ✅ Log deletion
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';
    $petName = $pet['pet_name'] ?? '(Unknown)';
    $petSpecies = $pet['species'] ?? '(Unknown)';

    $action = "Deleted pet record '{$petName}' (Species: {$petSpecies})";
    log_activity($pdo, $action, 'pets', $id);
    echo json_encode(['success' => true, 'message' => 'Pet deleted successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Delete failed',
        'details' => $e->getMessage()
    ]);
}
