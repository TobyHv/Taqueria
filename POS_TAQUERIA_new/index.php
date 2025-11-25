<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS_TAQUERIA</title>
    <link rel="stylesheet" href="CSS/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">

</head>

<body class="cuerpo_pagina">

    <div class="menu_opciones">
        <h2>El Vaquero</h2>
        <div class="opciones">
            <button class="cancelar" id="btnCancelar"><i class="fa-solid fa-ban"></i>Cancelar</button>
            <button class="Pagar" id="btnPagar"><i class="fa-solid fa-money-bill"></i>Pagar</button>
            <button class="pendiente" id="btnGuardarPendiente"><i class="fa-solid fa-clock"></i> Mandar a Pendiente</button>
            <button id="btnPendientes"><i class="fa-solid fa-clock-rotate-left"></i>Pendientes</button>
            <button id="btnReporte"><i class="fa-solid fa-chart-column"></i>Reporte</button>

            <button class="btnLogin" id="btnLogin"><i class="fa-regular fa-user"></i>Usuario</button>
        </div>
    </div>

    <div class="contenedor_contenido">
        <div class="contenido_orden" id="contenido_orden">    
            <h2>Orden</h2>
        </div>
        <div class="tot" id="total"><strong>Total: $0.00</strong></div>     
    </div>

    <div class="contenedor_principal">

       <div class="menu_iterac">
            <button class="tacos" id="btnTacos"><i class="fa-solid fa-utensils"></i>Tacos</button>
            <button class="bebidas" id="btnBebidas"><i class="fa-solid fa-bottle-water"></i>Bebidas</button>
            <button class="mas" id="btnMas"><i class="fa-solid fa-plus"></i>Complementos</button>
        </div>
        
        <div id="contenidoMenu" class="contenido_menu"></div>
   
        
    </div>

   <!-- PANEL DE PENDIENTES -->
<div id="panelPendientes" class="panel-derecho">
    <div class="panel-header">
        <h2>Cuentas Pendientes</h2>
        <button id="cerrarPendientes" class="btnCerrar"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <table id="tablaPendientes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- PANEL DE REPORTE -->
<div id="panelReporte" class="panel-derecho">
    <div class="panel-header">
        <h2>Reporte del Día</h2>
        <button id="cerrarReporte" class="btnCerrar"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <h3 id="totalDia">Total del día: $0</h3>

    <table id="tablaReporte">
        <thead>
            <tr>
                <th>ID</th>
                <th>Total</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

</body>
<script src="JS/script.js"></script>
</html>