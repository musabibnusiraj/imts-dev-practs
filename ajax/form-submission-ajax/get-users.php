<?php
include '../conex.php';

header('Content-Type: application/json');

try {
    $stmt = $conex->prepare("SELECT * FROM users ORDER BY id DESC");
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $result]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

$conex = null;
