<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';
$data = json_decode(file_get_contents('php://input'), true);

if(empty($data['owner_id']) || empty($data['name']) || empty($data['species'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing fields']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO pets (owner_id,name,species,breed,created_at) VALUES (?,?,?,?,NOW())");
    $stmt->execute([$data['owner_id'],$data['name'],$data['species'],$data['breed'] ?? '']);
    echo json_encode(['id'=>$pdo->lastInsertId()]);
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Failed to add pet']);
}
