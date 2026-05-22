<?php
session_start();
$autenticado = isset($_SESSION["usuario"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6 - Sistema de login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 6: Sistema de login</h1>
        <p>
            Este ejercicio utiliza PHP, sesiones y un arreglo para almacenar usuarios.
            El sistema verifica si el usuario está autenticado antes de mostrar el panel.
        </p>

        <section class="datos">
            <h2>Usuario de prueba</h2>
            <p><strong>Correo:</strong> estudiante@demo.com</p>
            <p><strong>Contraseña:</strong> 12345</p>
        </section>

        <?php if ($autenticado): ?>
            <p class="exito">Sesión activa como <?= htmlspecialchars($_SESSION["usuario"]["nombre"]) ?>.</p>
            <a class="boton" href="panel.php">Ir al panel</a>
            <a class="boton secundario" href="logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a class="boton" href="login.php">Iniciar sesión</a>
        <?php endif; ?>
    </main>
</body>
</html>
