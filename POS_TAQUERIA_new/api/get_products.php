<?php


header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion/conexion.php';

$cat = isset($_GET['category']) ? intval($_GET['category']) : null;

try {
    $db = new Database();
    $pdo = $db->getConnection();

    if ($cat) {
        $stmt = $pdo->prepare("SELECT id_producto, nombre, precio, imagen_path, id_categoria FROM productos WHERE id_categoria = :cat AND disponible = 1 ORDER BY nombre");
        $stmt->execute([':cat' => $cat]);
    } else {
        $stmt = $pdo->query("SELECT id_producto, nombre, precio, imagen_path, id_categoria FROM productos WHERE disponible = 1 ORDER BY id_categoria, nombre");
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['ok' => true, 'productos' => $rows], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
