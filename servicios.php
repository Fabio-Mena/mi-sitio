<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Servicios - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <!-- Encabezado de sección -->
        <section class="section">
            <div class="section-title">
                <span class="section-subtitle">Nuestros servicios</span>
                <h2>Soluciones de Reciclaje</h2>
                <p>Servicios especializados para transformar residuos en recursos valiosos para tu comunidad.</p>
                <div class="divider"></div>
            </div>

            <!-- Introducción -->
            <div class="services-intro">
                <p>Ofrecemos recolección, clasificación y procesamiento de materiales reciclables, comprometidos con el cuidado del medio ambiente y la economía circular.</p>
            </div>

            <!-- Estadísticas de impacto -->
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

            <!-- Tarjetas de servicios -->
            <div class="cards" id="cards"></div>
        </section>

        <!-- Llamado a la acción -->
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