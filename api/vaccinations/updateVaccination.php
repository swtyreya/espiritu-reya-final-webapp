<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🧩 Read raw JSON safely
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// 🧠 Debugging info (you can comment these out later)
error_log("Raw POST: " . $raw);
if (json_last_error() !== JSON_ERROR_NONE) {
    error_log("JSON decode error: " . json_last_error_msg());
}
error_log("Decoded JSON: " . print_r($data, true));

// 🧱 Validate ID
$id = $data['id'] ?? null;
if (empty($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing vaccination ID']);
    exit;
}

// 🧾 Fetch current record
$currentStmt = $pdo->prepare("
    SELECT 
        v.id, v.pet_id, v.vaccine_type_id, v.date_administered, v.next_due_date, v.notes,
        p.pet_name,
        vt.name AS vaccine_name,
        vt.description AS vaccine_description
    FROM vaccinations v
    LEFT JOIN pets p ON v.pet_id = p.id
    LEFT JOIN vaccine_types vt ON v.vaccine_type_id = vt.id
    WHERE v.id = ?
");
$currentStmt->execute([$id]);
$current = $currentStmt->fetch(PDO::FETCH_ASSOC);

if (!$current) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Vaccination record not found']);
    exit;
}

$fields = [];
$params = [];
$changes = [];

// 🐾 Handle pet_name → pet_id
if (!empty($data['pet_name']) && $data['pet_name'] !== $current['pet_name']) {
    $stmt = $pdo->prepare("SELECT id FROM pets WHERE pet_name = ?");
    $stmt->execute([$data['pet_name']]);
    $petId = $stmt->fetchColumn();

    if ($petId) {
        $fields[] = 'pet_id = ?';
        $params[] = $petId;
        $changes[] = "Pet changed from '{$current['pet_name']}' to '{$data['pet_name']}'";
    } else {
        // optional: automatically create new pet
        $ins = $pdo->prepare("INSERT INTO pets (pet_name, created_at) VALUES (?, NOW())");
        $ins->execute([$data['pet_name']]);
        $newPetId = $pdo->lastInsertId();
        $fields[] = 'pet_id = ?';
        $params[] = $newPetId;
        $changes[] = "Pet changed from '{$current['pet_name']}' to new pet '{$data['pet_name']}'";
    }
}

// 💉 Handle vaccine_name → vaccine_type_id
if (!empty($data['vaccine_name']) && $data['vaccine_name'] !== $current['vaccine_name']) {
    $stmt = $pdo->prepare("SELECT id FROM vaccine_types WHERE name = ?");
    $stmt->execute([$data['vaccine_name']]);
    $vaccineId = $stmt->fetchColumn();

    if ($vaccineId) {
        $fields[] = 'vaccine_type_id = ?';
        $params[] = $vaccineId;
        $changes[] = "Vaccine changed from '{$current['vaccine_name']}' to '{$data['vaccine_name']}'";
    } else {
        // optional: auto-create vaccine type
        $ins = $pdo->prepare("INSERT INTO vaccine_types (name, description) VALUES (?, ?)");
        $ins->execute([$data['vaccine_name'], $data['description'] ?? null]);
        $newVaccineId = $pdo->lastInsertId();
        $fields[] = 'vaccine_type_id = ?';
        $params[] = $newVaccineId;
        $changes[] = "Vaccine changed from '{$current['vaccine_name']}' to new type '{$data['vaccine_name']}'";
    }
}

// 📅 Date Administered
if (isset($data['date_administered']) && $data['date_administered'] !== $current['date_administered']) {
    $fields[] = 'date_administered = ?';
    $params[] = $data['date_administered'];
    $changes[] = "Date administered changed from '{$current['date_administered']}' to '{$data['date_administered']}'";
}

// 📅 Next Due Date
if (isset($data['next_due_date']) && $data['next_due_date'] !== $current['next_due_date']) {
    $fields[] = 'next_due_date = ?';
    $params[] = $data['next_due_date'];
    $changes[] = "Next due date changed from '{$current['next_due_date']}' to '{$data['next_due_date']}'";
}

// 📝 Notes
if (isset($data['notes']) && trim($data['notes']) !== trim($current['notes'] ?? '')) {
    $fields[] = 'notes = ?';
    $params[] = trim($data['notes']);
    $changes[] = "Notes updated";
}

// 🧾 Description (vaccine_types)
if (isset($data['description'])) {
    $vaccineTypeId = $current['vaccine_type_id'];
    $oldDesc = trim($current['vaccine_description'] ?? '');
    $newDesc = trim($data['description']);

    if ($newDesc !== $oldDesc && !empty($vaccineTypeId)) {
        $stmt = $pdo->prepare("UPDATE vaccine_types SET description = ? WHERE id = ?");
        $stmt->execute([$newDesc, $vaccineTypeId]);
        $changes[] = "Vaccine description updated";
    }
}

// ✅ If no changes found
if (empty($fields) && empty($changes)) {
    echo json_encode(['success' => false, 'message' => 'No changes detected']);
    exit;
}

// ✅ Apply updates
if (!empty($fields)) {
    $params[] = $id;
    $sql = 'UPDATE vaccinations SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

// ✅ Fetch updated record for response
$fetch = $pdo->prepare("
    SELECT 
        v.id,
        p.pet_name,
        vt.name AS vaccine_name,
        vt.description AS vaccine_description,
        v.date_administered,
        v.next_due_date,
        v.notes,
        CASE 
            WHEN v.next_due_date IS NULL THEN 'N/A'
            WHEN v.next_due_date >= CURDATE() THEN 'Up to Date'
            ELSE 'Overdue'
        END AS status
    FROM vaccinations v
    LEFT JOIN pets p ON v.pet_id = p.id
    LEFT JOIN vaccine_types vt ON v.vaccine_type_id = vt.id
    WHERE v.id = ?
");
$fetch->execute([$id]);
$updated = $fetch->fetch(PDO::FETCH_ASSOC);

// ✅ Log activity
$actor = trim(($_SESSION['user']['firstName'] ?? '') . ' ' . ($_SESSION['user']['lastName'] ?? '')) ?: 'System';
$role = $_SESSION['user']['role'] ?? 'system';
$petName = $updated['pet_name'] ?? '(Unknown Pet)';

$action = "Updated vaccination for '{$petName}'. Changes: " . implode('; ', $changes);
log_activity($pdo, $action, 'vaccinations', $id);

// ✅ Final Response
echo json_encode([
    'success' => true,
    'message' => 'Vaccination updated successfully',
    'record' => $updated,
    'logged_action' => $action
]);
?>
    