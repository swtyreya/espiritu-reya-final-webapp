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
    echo json_encode(['success' => false, 'message' => 'Missing vaccination ID']);
    exit;
}

try {
    // ✅ Fetch full record for detailed log before deletion
    $stmt = $pdo->prepare("
        SELECT 
            v.id,
            p.pet_name,
            vt.name,
            v.date_administered,
            v.description,
            v.notes
        FROM vaccinations v
        LEFT JOIN pets p ON v.pet_id = p.id
        LEFT JOIN vaccine_types vt ON v.vaccine_type_id = vt.id
        WHERE v.id = ?
    ");
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        echo json_encode(['success' => false, 'message' => 'Vaccination record not found']);
        exit;
    }

    // ✅ Delete record
    $del = $pdo->prepare("DELETE FROM vaccinations WHERE id = ?");
    $del->execute([$id]);

    // ✅ Log deletion in activity_logs
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';
    $pet = $record['pet_name'] ?? '(Unknown Pet)';
    $vaccine = $record['name'] ?? '(Unknown Vaccine)';
    $desc = $record['description'] ?? '(No description)';

    $action = "Deleted vaccination '{$vaccine}' for pet '{$pet}' (Description: {$desc})";
    log_activity($pdo, $action, 'vaccinations', $id);

    echo json_encode(['success' => true, 'message' => 'Vaccination deleted successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Delete failed',
        'details' => $e->getMessage()
    ]);
}
