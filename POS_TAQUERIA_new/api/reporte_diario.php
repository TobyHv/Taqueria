<?php
header("Content-Type: application/json");

// Conexión
require_once __DIR__ . '/../conexion/conexion.php';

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
    // Ventas del día
    $sql = "SELECT 
                id_orden, 
                total, 
                creado_at AS fecha
            FROM ordenes 
            WHERE estado = 'pagado'
            AND DATE(creado_at) = CURDATE()
            ORDER BY creado_at DESC";

    $stmt = $pdo->query($sql);
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total del día
    $sqlTotal = "SELECT SUM(total) 
                 FROM ordenes 
                 WHERE estado='pagado'
                 AND DATE(creado_at) = CURDATE()";

    $totalDia = $pdo->query($sqlTotal)->fetchColumn();

    echo json_encode([
        "ok" => true,
        "ventas" => $ventas,
        "totalDia" => $totalDia ? floatval($totalDia) : 0
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}
