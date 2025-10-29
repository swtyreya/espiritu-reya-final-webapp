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

// ✅ Validate essential fields
if (empty($data['pet_name']) || empty($data['vaccine_name']) || empty($data['date_administered'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields (pet_name, vaccine_name, or date_administered).']);
    exit;
}

try {
    // 🟢 Find or create the pet
    $petStmt = $pdo->prepare("SELECT id FROM pets WHERE pet_name = ?");
    $petStmt->execute([$data['pet_name']]);
    $petId = $petStmt->fetchColumn();

    if (!$petId) {
        // If not found, create new pet record automatically
        $insertPet = $pdo->prepare("INSERT INTO pets (pet_name, created_at) VALUES (?, NOW())");
        $insertPet->execute([$data['pet_name']]);
        $petId = $pdo->lastInsertId();
    }

    // 🟢 Find or create the vaccine type
    $vaccineStmt = $pdo->prepare("SELECT id FROM vaccine_types WHERE name = ?");
    $vaccineStmt->execute([$data['vaccine_name']]);
    $vaccineId = $vaccineStmt->fetchColumn();

    if (!$vaccineId) {
        // If not found, create new vaccine type automatically
        $insertVaccine = $pdo->prepare("INSERT INTO vaccine_types (name, description) VALUES (?, ?)");
        $insertVaccine->execute([
            $data['vaccine_name'],
            $data['description'] ?? null
        ]);
        $vaccineId = $pdo->lastInsertId();
    }

    // 🟢 Insert new vaccination record
    $stmt = $pdo->prepare("
        INSERT INTO vaccinations (pet_id, vaccine_type_id, date_administered, next_due_date, notes, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $petId,
        $vaccineId,
        $data['date_administered'],
        $data['next_due_date'] ?? null,
        $data['notes'] ?? null
    ]);

    $newId = $pdo->lastInsertId();

    // 🟢 Fetch record details for logs
    $fetch = $pdo->prepare("
        SELECT 
            p.pet_name, 
            vt.name AS vaccine_name
        FROM vaccinations v
        LEFT JOIN pets p ON v.pet_id = p.id
        LEFT JOIN vaccine_types vt ON v.vaccine_type_id = vt.id
        WHERE v.id = ?
    ");
    $fetch->execute([$newId]);
    $record = $fetch->fetch(PDO::FETCH_ASSOC);

    // 🟢 Build log
    $pet = $record['pet_name'] ?? '(Unknown Pet)';
    $vaccine = $record['vaccine_name'] ?? '(Unknown Vaccine)';
    $actor = ($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? '');
    $role = $_SESSION['user']['role'] ?? 'system';

    $action = "Added vaccination '{$vaccine}' for pet '{$pet}' (Date: {$data['date_administered']})";
    log_activity($pdo, $action, 'vaccinations', $newId);

    echo json_encode(['success' => true, 'message' => 'Vaccination added successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to add vaccination',
        'details' => $e->getMessage()
    ]);
}
?>
