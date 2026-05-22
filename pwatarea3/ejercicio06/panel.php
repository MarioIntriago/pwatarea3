<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION["usuario"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel privado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <h1>Panel privado</h1>
        <p class="exito">Bienvenido, <?= htmlspecialchars($usuario["nombre"]) ?>.</p>
        <p>Este contenido solo puede verse si el usuario inició sesión correctamente.</p>

        <a class="boton" href="index.php">Inicio del ejercicio</a>
        <a class="boton secundario" href="logout.php">Cerrar sesión</a>
    </main>
</body>
</html>
