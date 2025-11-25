<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion/conexion.php';

try {
    $db = new Database();
    $pdo = $db->getConnection();

    $id_usuario = 1; 

    $stmt = $pdo->prepare("SELECT nombre, id_usuario FROM usuario WHERE id_usuario = :id");
    $stmt->execute([':id' => $id_usuario]);

    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if($fila){
        echo json_encode(['ok' => true, 'usuario' => $fila], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['ok' => false, 'usuario' => null]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
