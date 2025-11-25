<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion/conexion.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || !isset($data['id_orden']) || !isset($data['monto'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Faltan id_orden o monto']);
    exit;
}

$id_orden = intval($data['id_orden']);
$monto = floatval($data['monto']);

try {
    $db = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("INSERT INTO pagos (id_orden, monto) VALUES (:id_orden, :monto)");
    $stmt->execute([':id_orden' => $id_orden, ':monto' => $monto]);

    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
