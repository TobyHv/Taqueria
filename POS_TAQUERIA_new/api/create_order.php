<?php




error_reporting(E_ALL);
ini_set('display_errors', 1);

//respuesta siempre sea JSON
header('Content-Type: application/json; charset=utf-8');


require_once __DIR__ . '/../conexion/conexion.php';


$raw = file_get_contents("php://input");


if (!$raw) {
    echo json_encode([
        "ok" => false,
        "error" => "No llegó información (body vacío)"
    ]);
    exit;
}

//  convertir a array
$data = json_decode($raw, true);


if (!is_array($data)) {
    echo json_encode([
        "ok" => false,
        "error" => "JSON inválido",
        "recibido" => $raw
    ]);
    exit;
}


// VALIDAR DATOS

if (!isset($data["items"]) || !is_array($data["items"]) || count($data["items"]) == 0) {
    echo json_encode([
        "ok" => false,
        "error" => "La orden no contiene productos"
    ]);
    exit;
}

$id_usuario = $data["id_usuario"] ?? null;
$items      = $data["items"];
$total      = isset($data["total"]) ? floatval($data["total"]) : 0.0;


// 3. INSERTAR ORDEN

try {
    $db = new Database();
    $pdo = $db->getConnection();

    
    $pdo->beginTransaction();

    // Insertar la orden
    $stmt = $pdo->prepare("
        INSERT INTO ordenes (id_usuario, total, estado)
        VALUES (:id_usuario, :total, 'pendiente')
    ");

    $stmt->execute([
        ":id_usuario" => $id_usuario,
        ":total"      => $total
    ]);

    // ID de la orden recién creada
    $id_orden = $pdo->lastInsertId();

    // Insertar productos de la orden
    $stmtItem = $pdo->prepare("
        INSERT INTO orden_items (id_orden, id_producto, cantidad, precio_unit)
        VALUES (:id_orden, :id_producto, :cantidad, :precio_unit)
    ");

    foreach ($items as $it) {
        if (!isset($it["id_producto"], $it["cantidad"], $it["precio_unit"])) {
            throw new Exception("Falta info en un item");
        }

        $stmtItem->execute([
            ":id_orden"    => $id_orden,
            ":id_producto" => $it["id_producto"],
            ":cantidad"    => $it["cantidad"],
            ":precio_unit" => $it["precio_unit"]
        ]);
    }

    
    $pdo->commit();

    echo json_encode([
        "ok"       => true,
        "id_orden" => (int)$id_orden
    ]);
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        "ok"    => false,
        "error" => "Error interno: " . $e->getMessage()
    ]);
    exit;
}
