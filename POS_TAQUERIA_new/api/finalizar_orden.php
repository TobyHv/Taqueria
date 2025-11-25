<?php
require_once __DIR__ . '/../conexion/conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["id_orden"])) {
    echo json_encode(["ok" => false, "error" => "Falta id_orden"]);
    exit;
}

$id = intval($data["id_orden"]);

$db = new Database();
$pdo = $db->getConnection();

$sql = "UPDATE ordenes 
        SET estado = 'pagado', fecha = fecha 
        WHERE id_orden = ?";

$stmt = $pdo->prepare($sql);

if ($stmt->execute([$id])) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false]);
}
?>
