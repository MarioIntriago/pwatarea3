<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 - Menú desplegable</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <a class="volver" href="../index.php">← Volver al inicio</a>
        <h1>Ejercicio 1: Menú desplegable</h1>
        <p>Haz clic en cada opción principal para mostrar u ocultar sus opciones adicionales.</p>

        <nav class="menu">
            <div class="item">
                <button class="menu-btn">Desarrollo Web</button>
                <ul class="submenu">
                    <li>HTML5</li>
                    <li>CSS3</li>
                    <li>JavaScript</li>
                </ul>
            </div>

            <div class="item">
                <button class="menu-btn">Backend</button>
                <ul class="submenu">
                    <li>PHP</li>
                    <li>MySQL</li>
                    <li>Sesiones</li>
                </ul>
            </div>

            <div class="item">
                <button class="menu-btn">Herramientas</button>
                <ul class="submenu">
                    <li>VS Code</li>
                    <li>Laragon</li>
                    <li>GitHub</li>
                </ul>
            </div>
        </nav>
    </main>

    <script src="script.js"></script>
</body>
</html>
