<?php
session_start();
require_once "usuarios.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = trim($_POST["password"] ?? "");

    foreach ($usuarios as $usuario) {
        if ($usuario["correo"] === $correo && $usuario["password"] === $password) {
            $_SESSION["usuario"] = [
                "nombre" => $usuario["nombre"],
                "correo" => $usuario["correo"]
            ];
            header("Location: panel.php");
            exit;
        }
    }

    $error = "Correo o contraseña incorrectos.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="index.php">← Volver</a>
        <h1>Iniciar sesión</h1>

        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form id="formLogin" method="POST" action="login.php" novalidate>
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" placeholder="estudiante@demo.com">

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="12345">

            <p id="errorJS" class="error"></p>
            <button type="submit">Entrar</button>
        </form>
    </main>

    <script src="login.js"></script>
</body>
</html>
