<?php
$archivo = __DIR__ . "/contador.txt";

if (!file_exists($archivo)) {
    file_put_contents($archivo, "0");
}

$GLOBALS["visitas"] = (int) file_get_contents($archivo);
$GLOBALS["visitas"]++;
file_put_contents($archivo, (string) $GLOBALS["visitas"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Contador de visitas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 3: Contador de visitas en PHP</h1>
        <p>El contador aumenta cada vez que se carga esta página.</p>

        <section class="contador">
            <span><?= $GLOBALS["visitas"] ?></span>
            <p>visitas registradas</p>
        </section>

        <p class="nota">
            Se usa una variable global durante la ejecución de PHP y un archivo de texto para conservar
            el número de visitas entre recargas.
        </p>
    </main>
</body>
</html>
