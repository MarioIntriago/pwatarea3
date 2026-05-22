<?php
$ejercicios = [
    ["carpeta" => "ejercicio01", "titulo" => "Ejercicio 1: Menú desplegable", "descripcion" => "Menú de navegación con opciones ocultas que se muestran al hacer clic."],
    ["carpeta" => "ejercicio02", "titulo" => "Ejercicio 2: Formulario de contacto", "descripcion" => "Formulario con campos de nombre, correo y mensaje validado con JavaScript."],
    ["carpeta" => "ejercicio03", "titulo" => "Ejercicio 3: Contador de visitas en PHP", "descripcion" => "Contador persistente usando PHP y archivo de texto."],
    ["carpeta" => "ejercicio04", "titulo" => "Ejercicio 4: Juego de adivinanzas", "descripcion" => "Juego en PHP y JavaScript para adivinar un número aleatorio."],
    ["carpeta" => "ejercicio05", "titulo" => "Ejercicio 5: Galería de imágenes", "descripcion" => "Galería cargada dinámicamente desde un directorio usando PHP."],
    ["carpeta" => "ejercicio06", "titulo" => "Ejercicio 6: Sistema de login", "descripcion" => "Inicio de sesión con PHP, arreglo de usuarios y sesiones."],
]
        
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación Web Tarea 3 - Ejercicios Web</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header class="hero">
        <nav class="topbar">
            <h1>Programación Web Tarea 3</h1>
            <a href="#ejercicios">Ver ejercicios</a>
        </nav>

        <section class="hero-content">
            <p class="etiqueta">HTML · CSS · JavaScript · PHP</p>
            <h2>Ejercicios de complejidad baja y media para páginas web</h2>
            <p>
                Proyecto desarrollado como práctica de programación web, aplicando estructuras básicas,
                validaciones, manejo de sesiones y generación dinámica de contenido con PHP.
            </p>
            <a class="boton" href="#ejercicios">Ingresar al menú</a>
        </section>
    </header>

    <main>
        <section class="intro">
            <h2>Objetivo</h2>
            <p>
                Desarrollar habilidades de programación y resolución de problemas mediante el uso de
                HTML, CSS, JavaScript y PHP en páginas y sitios web.
            </p>
        </section>

        <section id="ejercicios" class="grid">
            <?php foreach ($ejercicios as $item): ?>
                <article class="card">
                    <span><?= htmlspecialchars($item["carpeta"]) ?></span>
                    <h3><?= htmlspecialchars($item["titulo"]) ?></h3>
                    <p><?= htmlspecialchars($item["descripcion"]) ?></p>
                    <a href="<?= htmlspecialchars($item["carpeta"]) ?>/index.php">Abrir ejercicio</a>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <footer>
        <p>Autor: Mario Intriago · Asignatura: Programación Web</p>
    </footer>
</body>
</html>
