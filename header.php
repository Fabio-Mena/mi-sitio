<?php
// Las páginas asignan este título antes de incluir la cabecera.
$titulo = $pageTitle ?? 'Recicla Consciente';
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
        <a href="index.php" class="logo">Recicla Consciente</a>
        <!-- JavaScript cambia aria-expanded y aria-label al abrir o cerrar el menú. -->
        <button class="hamburguesa" id="btnmenu" type="button" aria-label="Abrir menú" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <nav class="menu" id="menu">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="servicios.php">Servicios</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
