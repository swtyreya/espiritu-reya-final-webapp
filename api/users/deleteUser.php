<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/log_activity.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Accept both ?id= and JSON body
$data = json_decode(file_get_contents('php://input'), true);
$id = null;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} elseif ($data && isset($data['id'])) {
    $id = (int) $data['id'];
}

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid input: missing user ID']);
    exit;
}

try {
    // ✅ Prevent self-deletion
    if (isset($_SESSION['user']['id']) && $_SESSION['user']['id'] == $id) {
        echo json_encode(['success'=>false,'message'=>'You cannot delete your own account']);
        exit;
    }

    // ✅ Get user details before deletion (for logging)
    $userStmt = $pdo->prepare('SELECT firstName, lastName, role FROM users WHERE id = ?');
    $userStmt->execute([$id]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success'=>false, 'message'=>'User not found']);
        exit;
    }

    // ✅ Delete user
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);

    // ✅ Log the deletion in activity_log
    $deletedName = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
    $actorRole = $_SESSION['user']['role'] ?? 'system';
    $actorName = trim(($_SESSION['user']['firstName'] ?? 'System') . ' ' . ($_SESSION['user']['lastName'] ?? ''));

    $action = "Deleted user '{$deletedName}' (Role: {$user['role']}) by {$actorName}";
    log_activity($pdo, $action, 'users', $id);


    echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Delete failed',
        'details' => $e->getMessage()
    ]);
}
