<?php
session_start();
require_once 'conexion/conexion.php';

$db = new Database();
$conn = $db->getConnection();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT contrasenia_hash FROM usuario WHERE nombre = :username LIMIT 1");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $hash_bd = $row['contrasenia_hash'];

        //  contraseña  a hash SHA-256
        $password_hash = hash('sha256', $password);

        if ($password_hash === $hash_bd) {
            
            $_SESSION['usuario'] = $username;
            header('Location: index.php'); 
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
if ($error !== '') {
    echo "<script>alert('$error');</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="CSS/estilos_login.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/all.min.css">
</head>
<body>
      <div class="menu_opciones">
        <h2>El Vaquero</h2>
        <div class="opciones">
            <button id="btnInicio"><i class="fa-solid fa-arrow-left"></i>Volver</button>
        </div>
    </div>
    <div class="contenedor_login">
        <form action="login.php" method="post" id="myForm">
          <div>
          <div class="inicio">
            <h1 class="Lini">Iniciar sesion</h1>
            <input type="text" placeholder="Usuario" name="username" id="username" required>
            <input type="password" placeholder="Contraseña" name="password" id="password" required>
            <button class="login_btn" type="submit" id="login">Iniciar</button>
            </div>
          </div>
        </form>
     </div>
</body>
<script src="JS/login.js"></script>
</html>
