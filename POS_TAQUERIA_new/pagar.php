<?php
require_once "conexion/conexion.php";

if (!isset($_GET['id_orden'])) {
    die("Error: No se recibió id_orden");
}

$id_orden = intval($_GET['id_orden']);

$db = new Database();
$pdo = $db->getConnection();

// obtener total
$sql = "SELECT total FROM ordenes WHERE id_orden = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_orden]);
$orden = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$orden) {
    die("Error: La orden no existe");
}

$totalAPagar = $orden['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago</title>
    <link rel="stylesheet" href="CSS/estilos_pago.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

    <div class="contenedor-orden">

        <div class="nav-dinero">

            <div class="billetes">
                <img src="assets/20.jpg" alt="billete-20" id="btnVeinte">
                <img src="assets/50.jpg" alt="billete-50" id="btnCincuenta">
                <img src="assets/100.jpg" alt="billete-100" id="btnCien">
                <img src="assets/200.jpg" alt="billete-200" id="btnDocientos">
                <img src="assets/500.jpg" alt="billete-500" id="btnQuinientos">
                <img src="assets/1000.png" alt="billete-1000" id="btnMil">
            </div>

            <div class="menu_opciones">
                <div class="opciones">
                    <button class="btnMontoExacto" id="abrirTeclado"><i class="fa-regular fa-keyboard"></i> Monto exacto</button>
                    <button id="terminar"><i class="fa-solid fa-check"></i>Terminar</button>
                    <button class="btnEliminar" id="elim"><i class="fa-solid fa-trash"></i> Eliminar</button>
                    <button id="back"><i class="fa-solid fa-arrow-left"></i>Volver</button>

                </div>
            </div>
        </div>

        <div class="orden">
            <div class="titulo">
                <h1>Pago</h1>
            </div>
            <hr>
                <div class="total1" id="total">
                <h2>A pagar</h2>
                    <strong>Total: $<?php echo number_format($totalAPagar, 2); ?></strong>
                </div>
                <div class="pagado" id="pagado">
                    <strong>Seleccionado: $0</strong>
                </div>
        </div>

    </div>
    <div id="tecladoModal" class="modal">
        <div class="modal-content">
            <span class="cerrar" id="cerrarTeclado">&times;</span>

            <h3>Ingresa monto exacto</h3>

            <h3 id="displayMonto">$0</h3>

            <div class="teclado-num">

                <div class="fila">
                    <button class="num">1</button>
                    <button class="num">2</button>
                    <button class="num">3</button>
                </div>

                <div class="fila">
                    <button class="num">4</button>
                    <button class="num">5</button>
                    <button class="num">6</button>
                </div>

                <div class="fila">
                    <button class="num">7</button>
                    <button class="num">8</button>
                    <button class="num">9</button>
                </div>

                <div class="fila">
                    <button class="num">0</button>
                    <button id="borrar"><i class="fa-solid fa-delete-left"></i></button>
                    <button id="ok">OK</button>
                </div>

            </div>
        </div>
    </div>
    <div id="ventanaCambio" class="ventana">
        <div class="contenido">
            <span id="cerrarCambio" class="cerrar"><i class="fa-solid fa-xmark"></i></span>
            <h6>Cambio</h6>
            <p id="montoCambio">$0.00</p>
            <button id="okCambio">Aceptar</button>
        </div>
    </div>
<script src="JS/pagar.js"></script>
    
</body>


</html>