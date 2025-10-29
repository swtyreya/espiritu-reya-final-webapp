<?php
/**
 * Inserts a new record into the `activity_logs` table.
 * 
 * @param PDO    $pdo       The PDO connection
 * @param string $action    Description of the action performed
 * @param string $entity    The affected table/entity (e.g., 'users', 'pets')
 * @param int    $entity_id The ID of the affected record (optional)
 */
function log_activity($pdo, $action, $entity = null, $entity_id = null) {
    try {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get current user ID from session (if logged in)
        $user_id = $_SESSION['user']['id'] ?? null;

        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, entity, entity_id, timestamp)
            VALUES (:user_id, :action, :entity, :entity_id, NOW())
        ");
        $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action,
            ':entity' => $entity,
            ':entity_id' => $entity_id
        ]);
    } catch (Exception $e) {
        error_log('Activity Log Error: ' . $e->getMessage());
    }
}
