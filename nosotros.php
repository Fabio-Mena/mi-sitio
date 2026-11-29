<?php
// ========================================
// PÁGINA NOSOTROS - nosotros.php
// ========================================
// Página informativa sobre la organización: misión, historia y logros.

// Define el título de la pestaña del navegador.
$pageTitle = 'Nosotros - Recicla Consciente';
// Incluye la cabecera compartida (<head>, <header>, menú, logo).
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <div class="bg-blob fondo-animado" aria-hidden="true">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <!-- Título principal de la página. -->
        <h1>Nosotros</h1>

        <!-- Descripción de la misión de la organización. -->
        <p>Misión: promover el reciclaje y la educación ambiental en la comunidad.</p>

        <!-- Sección de historia: subtítulo y texto sobre el origen. -->
        <h2>Historia</h2>
        <p>Nacimos en 2020 de un grupo de vecinos preocupados por la basura.</p>

        <!-- Sección de logros: subtítulo y tarjetas con métricas destacadas. -->
        <h2>Logros</h2>

        <!-- Contenedor de tarjetas que muestran los logros destacados de la organización. -->
        <div class="cards">
            <!-- Tarjeta individual con un logro: 120 toneladas recicladas. -->
            <div class="tarjeta"><h3>120 toneladas recicladas</h3></div>
            <!-- Tarjeta individual con un logro: 30 voluntarios activos. -->
            <div class="tarjeta"><h3>30 voluntarios activos</h3></div>
            <!-- Tarjeta individual con un logro: 15 talleres educativos. -->
            <div class="tarjeta"><h3>15 talleres educativos</h3></div>
            <!-- Tarjeta individual con un logro: 8 comunidades atendidas. -->
            <div class="tarjeta"><h3>8 comunidades atendidas</h3></div>
        </div>
    </main>
<?php include __DIR__ . '/footer.php'; ?>