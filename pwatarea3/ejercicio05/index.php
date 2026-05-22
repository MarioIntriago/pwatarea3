<?php
$directorio = __DIR__ . "/img";
$extensiones = ["jpg", "jpeg", "png", "gif", "webp", "svg"];
$imagenes = [];

if (is_dir($directorio)) {
    foreach (scandir($directorio) as $archivo) {
        $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        if (in_array($extension, $extensiones, true)) {
            $imagenes[] = "img/" . $archivo;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5 - Galería de imágenes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 5: Galería de imágenes</h1>
        <p>Las imágenes se cargan automáticamente desde el directorio <strong>img</strong> usando PHP.</p>

        <section class="galeria">
            <?php if (count($imagenes) > 0): ?>
                <?php foreach ($imagenes as $imagen): ?>
                    <article class="foto">
                        <img src="<?= htmlspecialchars($imagen) ?>" alt="Imagen de galería">
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No se encontraron imágenes en el directorio.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
