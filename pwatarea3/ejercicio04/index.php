<?php
session_start();

if (!isset($_SESSION["numero_secreto"]) || isset($_GET["reiniciar"])) {
    $_SESSION["numero_secreto"] = random_int(1, 20);
    $_SESSION["intentos"] = 0;
}

$resultado = "";
$clase = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adivinanza = (int) ($_POST["numero"] ?? 0);
    $_SESSION["intentos"]++;

    if ($adivinanza === $_SESSION["numero_secreto"]) {
        $resultado = "¡Correcto! Adivinaste el número en " . $_SESSION["intentos"] . " intento(s).";
        $clase = "exito";
        unset($_SESSION["numero_secreto"]);
    } elseif ($adivinanza < $_SESSION["numero_secreto"]) {
        $resultado = "No acertaste. El número secreto es mayor. Intenta otra vez.";
        $clase = "alerta";
    } else {
        $resultado = "No acertaste. El número secreto es menor. Intenta otra vez.";
        $clase = "alerta";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 - Juego de adivinanzas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 4: Juego de adivinanzas</h1>
        <p>PHP genera un número aleatorio entre 1 y 20. Intenta adivinarlo.</p>

        <?php if ($resultado !== ""): ?>
            <div class="<?= $clase ?>">
                <?= htmlspecialchars($resultado) ?>
            </div>
        <?php endif; ?>

        <form id="formJuego" method="POST" action="index.php" novalidate>
            <label for="numero">Ingrese un número del 1 al 20</label>
            <input type="number" id="numero" name="numero" min="1" max="20" placeholder="Ejemplo: 7">
            <p id="error" class="error"></p>
            <button type="submit">Adivinar</button>
            <a class="reiniciar" href="index.php?reiniciar=1">Reiniciar juego</a>
        </form>
    </main>

    <script src="juego.js"></script>
</body>
</html>
