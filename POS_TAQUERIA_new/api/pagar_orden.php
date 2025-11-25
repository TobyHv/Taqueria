<?php
require_once __DIR__ . '/../conexion/conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id_orden'])) {
    die(json_encode(["ok" => false, "error" => "No se recibió id_orden"]));
}

$id_orden = intval($data['id_orden']);

$db = new Database();
$pdo = $db->getConnection();

$sql = "UPDATE ordenes SET estado = 'pagado' WHERE id_orden = ?";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$id_orden])) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "error" => "No se pudo actualizar la orden"]);
}
?>
    