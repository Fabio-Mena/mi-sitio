<?php
// Las páginas asignan este título antes de incluir la cabecera.
$titulo = $pageTitle ?? 'Recicla Consciente';
// Determina la página activa para resaltar el enlace del menú.
$paginaActual = basename($_SERVER['PHP_SELF']);
$paginas = [
    'index.php'    => 'Inicio',
    'nosotros.php' => 'Nosotros',
    'servicios.php'=> 'Servicios',
    'contacto.php' => 'Contacto',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Escapar el título evita que caracteres especiales se interpreten como HTML. -->
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="./css/estilos.css">
</head>
<body>
    <!-- Cabecera compartida: así todas las páginas mantienen el mismo menú. -->
    <header class="header">
        <a href="index.php" class="logo">
            <span class="logo-icon">R</span>
            Recicla Consciente
        </a>
        <!-- JavaScript cambia aria-expanded y aria-label al abrir o cerrar el menú. -->
        <button class="hamburguesa" id="btnmenu" type="button" aria-label="Abrir menú" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <div class="menu-overlay" id="menuOverlay"></div>
        <nav class="menu" id="menu">
            <ul class="nav-menu">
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
