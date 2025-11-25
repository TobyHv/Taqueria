<?php
header("Content-Type: application/json");


require_once __DIR__ . "/../conexion/conexion.php";

$db = new Database();
$pdo = $db->getConnection();

if (!$pdo) {
    echo json_encode([
        "ok" => false,
        "error" => "No se pudo conectar a la BD"
    ]);
    exit;
}

try {
    $sql = "SELECT 
                id_orden,
                total,
                estado,
                creado_at AS fecha
            FROM ordenes
            WHERE estado = 'pendiente'
            ORDER BY creado_at DESC";

    $stmt = $pdo->query($sql);
    $pendientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "ok" => true,
        "pendientes" => $pendientes
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}
