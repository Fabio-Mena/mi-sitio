<?php
// ========================================
// CABECERA COMPARTIDA - header.php
// ========================================
// Este archivo se incluye en todas las páginas del sitio.
// Define el <head> y el <header> (logo + menú) para evitar duplicar código.

// Determina el título de la página.
// Si la página que llama definió $pageTitle, se usa ese; si no, se usa el valor por defecto.
$titulo = $pageTitle ?? 'Recicla Consciente';

// Determina qué página está activa actualmente para resaltar el enlace correspondiente en el menú.
// basename($_SERVER['PHP_SELF']) obtiene el nombre del archivo PHP que se está ejecutando.
$paginaActual = basename($_SERVER['PHP_SELF']);

// Array que mapea cada archivo PHP a la etiqueta que se mostrará en el menú.
// Se usa para generar los enlaces de navegación dinámicamente.
$paginas = [
    'index.php'    => 'La causa',
    'nosotros.php' => 'Nuestra historia',
    'servicios.php'=> 'Cómo ayudar',
    'contacto.php' => 'Súmate',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Escapar el título evita que caracteres especiales se interpreten como HTML (previene XSS). -->
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <!-- Vincula la hoja de estilos principal del sitio. -->
    <link rel="stylesheet" href="./css/estilos.css?v=<?= filemtime(__DIR__ . '/css/estilos.css') ?>">
    <link rel="icon" type="image/svg+xml" href="./img/favicon.svg">
</head>
<body>
    <!-- Cabecera compartida: logo a la izquierda, menú a la derecha. -->
    <header class="header">
        <!-- Logo con ícono de letra "R" y nombre de la marca. -->
        <a href="index.php" class="logo">
            <span class="logo-icon">R</span>
            Recicla Consciente
        </a>
        <!-- Botón hamburguesa: abre/cierra el menú en dispositivos móviles.
             Los atributos aria-expanded y aria-label se actualizan por JavaScript para accesibilidad. -->
        <button class="hamburguesa" id="btnmenu" type="button" aria-label="Abrir menú" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <!-- Overlay oscuro que cubre la pantalla cuando el menú móvil está abierto. -->
        <div class="menu-overlay" id="menuOverlay"></div>
        <!-- Navegación principal con enlaces a todas las páginas. -->
        <nav class="menu" id="menu">
            <ul class="nav-menu">
                <!-- Recorre el array $paginas y genera un <li> con un <a> para cada una.
                     Si el archivo actual coincide con $paginaActual, se agrega la clase "active". -->
                <?php foreach ($paginas as $archivo => $etiqueta): ?>
                    <li>
                        <a href="<?= $archivo ?>" class="<?= $archivo === $paginaActual ? 'active' : '' ?>">
                            <?= htmlspecialchars($etiqueta) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>