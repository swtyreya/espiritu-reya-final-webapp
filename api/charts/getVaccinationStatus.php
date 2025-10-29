<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$ownerId = isset($_GET['owner_id']) ? (int)$_GET['owner_id'] : null;

try {
    if ($ownerId) {
        $sql = "SELECT 
                    SUM(CASE WHEN v_count > 0 THEN 1 ELSE 0 END) AS vaccinated,
                    SUM(CASE WHEN v_count = 0 THEN 1 ELSE 0 END) AS not_vaccinated
                FROM (
                    SELECT p.id, COUNT(v.id) as v_count
                    FROM pets p
                    LEFT JOIN vaccinations v ON v.pet_id = p.id
                    WHERE p.owner_id = ?
                    GROUP BY p.id
                ) sub";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ownerId]);
    } else {
        $sql = "SELECT 
                    SUM(CASE WHEN v_count > 0 THEN 1 ELSE 0 END) AS vaccinated,
                    SUM(CASE WHEN v_count = 0 THEN 1 ELSE 0 END) AS not_vaccinated
                FROM (
                    SELECT p.id, COUNT(v.id) as v_count
                    FROM pets p
                    LEFT JOIN vaccinations v ON v.pet_id = p.id
                    GROUP BY p.id
                ) sub";
        $stmt = $pdo->query($sql);
    }

    $row = $stmt->fetch();
    echo json_encode($row ?: ['vaccinated' => 0, 'not_vaccinated' => 0]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to get vaccination status']);
}
