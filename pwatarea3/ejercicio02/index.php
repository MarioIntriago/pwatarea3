<?php
$enviado = false;
$nombre = "";
$correo = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");

    if ($nombre !== "" && filter_var($correo, FILTER_VALIDATE_EMAIL) && $mensaje !== "") {
        $enviado = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Formulario de contacto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 2: Formulario de contacto</h1>
        <p>El formulario valida que todos los campos estén llenos y que el correo tenga un formato correcto.</p>

        <?php if ($enviado): ?>
            <div class="exito">
                <h2>Formulario enviado correctamente</h2>
                <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
                <p><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></p>
                <p><strong>Mensaje:</strong> <?= nl2br(htmlspecialchars($mensaje)) ?></p>
            </div>
        <?php endif; ?>

        <form id="formularioContacto" method="POST" action="index.php" novalidate>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre">

            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com">

            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" placeholder="Escriba su mensaje"></textarea>

            <p id="error" class="error"></p>
            <button type="submit">Enviar formulario</button>
        </form>
    </main>

    <script src="validacion.js"></script>
</body>
</html>
