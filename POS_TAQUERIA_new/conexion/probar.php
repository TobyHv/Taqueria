<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php';

$db = new Database();
$conexion = $db->getConnection();

if ($conexion) {
    echo "Conexión exitosa";
} else {
    echo "Error al conectar";
}
