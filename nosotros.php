<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Nosotros - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <h1>Nosotros</h1>
        <!-- Descripción de la misión de la organización -->
        <p>Misión: promover el reciclaje y la educación ambiental en la comunidad.</p>
        <!-- Subtítulo que introduce la sección de historia -->
        <h2>Historia</h2>
        <!-- Texto que describe el origen de la organización -->
        <p>Nacimos en 2020 de un grupo de vecinos preocupados por la basura.</p>
        <!-- Subtítulo que introduce la sección de logros -->
        <h2>Logros</h2>
        <!-- Contenedor de tarjetas que muestran los logros destacados -->
        <div class="cards">
            <!-- Tarjeta individual con un logro -->
            <div class="tarjeta"><h3>120 toneladas recicladas</h3></div>
            <!-- Tarjeta individual con un logro -->
            <div class="tarjeta"><h3>30 voluntarios activos</h3></div>
            <!-- Tarjeta individual con un logro -->
            <div class="tarjeta"><h3>15 talleres educativos</h3></div>
            <!-- Tarjeta individual con un logro -->
            <div class="tarjeta"><h3>8 comunidades atendidas</h3></div>
        </div>
    </main>
<?php include __DIR__ . '/footer.php'; ?>
