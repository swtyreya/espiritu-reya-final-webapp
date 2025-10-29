<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit;
}

$petId = $data['id'];

// ✅ Fetch current pet data before update
$currentStmt = $pdo->prepare("SELECT pet_name, species, breed, sex FROM pets WHERE id = ?");
$currentStmt->execute([$petId]);
$currentData = $currentStmt->fetch(PDO::FETCH_ASSOC);

if (!$currentData) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Pet not found']);
    exit;
}

$fields = [];
$params = [];
$changes = []; // 🧾 Track changes for logging

// Compare new vs old values
$columns = ['pet_name', 'species', 'breed', 'sex'];
foreach ($columns as $col) {
    if (isset($data[$col]) && $data[$col] !== $currentData[$col]) {
        $fields[] = "$col = ?";
        $params[] = $data[$col];
        $changes[] = ucfirst(str_replace('_', ' ', $col)) . " from '{$currentData[$col]}' to '{$data[$col]}'";
    }
}

if (empty($fields)) {
    echo json_encode(['success' => false, 'message' => 'No changes made']);
    exit;
}

$params[] = $petId;
$sql = 'UPDATE pets SET ' . implode(', ', $fields) . ' WHERE id = ?';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // ✅ Build detailed log message
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';
    $petName = $currentData['pet_name'] ?? '(Unknown)';

    if (count($changes) > 0) {
        $changeSummary = implode('; ', $changes);
        $action = "Updated pet record '{$petName}': {$changeSummary}";
    } else {
        $action = "Updated pet record '{$petName}'";
    }

    log_activity($pdo, $action, 'pets', $data['id']);

    echo json_encode(['success' => true, 'message' => 'Pet record updated successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Update failed',
        'details' => $e->getMessage()
    ]);
}
