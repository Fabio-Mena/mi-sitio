<?php
// ========================================
// PÁGINA SERVICIOS - servicios.php
// ========================================
// Página que muestra los servicios ofrecidos.
// Incluye: encabezado de sección, introducción, estadísticas,
// tarjetas generadas dinámicamente por JavaScript y un llamado a la acción (CTA).

// Define el título de la pestaña del navegador.
$pageTitle = 'Servicios - Recicla Consciente';
// Incluye la cabecera compartida (<head>, <header>, menú, logo).
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <div class="bg-blob fondo-animado" aria-hidden="true">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <!-- ===== ENCABEZADO DE SECCIÓN ===== -->
        <!-- Título, subtítulo, descripción y divisor decorativo. -->
        <section class="section">
            <div class="section-title titulo-servicios">
                <span class="section-subtitle">Nuestros servicios</span>
                <h2>Soluciones de Reciclaje</h2>
                <p>Servicios especializados para transformar residuos en recursos valiosos para tu comunidad.</p>
                <div class="divider"></div>
            </div>

            <!-- ===== INTRODUCCIÓN ===== -->
            <!-- Texto centrado que explica qué servicios se ofrecen. -->
            <div class="services-intro">
                <p>Ofrecemos recolección, clasificación y procesamiento de materiales reciclables, comprometidos con el cuidado del medio ambiente y la economía circular.</p>
            </div>

            <!-- ===== ESTADÍSTICAS DE IMPACTO ===== -->
            <!-- Cuatro tarjetas con números grandes que muestran los logros de la organización. -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">kg de plástico reciclado</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">30</div>
                    <div class="stat-label">voluntarios activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15</div>
                    <div class="stat-label">talleres educativos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">compromiso ambiental</div>
                </div>
            </div>

            <!-- ===== TARJETAS DE SERVICIOS (DINÁMICAS) ===== -->
            <!-- Contenedor vacío que JavaScript llena con las tarjetas de servicios (definidas en js/main.js). -->
            <div class="cards" id="cards"></div>
        </section>

        <!-- ===== LLAMADO A LA ACCIÓN (CTA) ===== -->
        <!-- Sección con fondo alternado que invita a contactar o ver más información. -->
        <section class="section bg-alt">
            <div class="cta reveal">
                <h2>¿Listo para empezar a reciclar?</h2>
                <p>Únete a nuestra comunidad y haz la diferencia hoy mismo.</p>
                <div class="cta-actions">
                    <a href="contacto.php" class="boton">Contáctanos</a>
                    <a href="index.php" class="boton boton-outline">Ver más</a>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>