<?php
// Cada página define su título antes de reutilizar la cabecera común.
$pageTitle = 'Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main>
        <!-- SECCIÓN PORTADA / HERO: presentación principal del sitio -->
        <section class="portada contenedor reveal">
            <h1>Recicla Consciente</h1>
            <p>Transformamos residuos en oportunidades para nuestra comunidad.</p>
            <div class="portada-actions">
                <a href="servicios.php" class="boton">Conocer servicios</a>
                <a href="contacto.php" class="boton boton-outline">Quiero ayudar</a>
            </div>
        </section>

        <!-- Estadísticas de impacto -->
        <section class="section bg-alt">
            <div class="stats reveal">
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">kg de plástico reciclado este año</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">30</div>
                    <div class="stat-label">voluntarios activos en la comunidad</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15</div>
                    <div class="stat-label">talleres educativos realizados</div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN IMPACTO: muestra logros mediante un carrusel de diapositivas -->
        <section class="section contenedor reveal">
            <div class="section-title">
                <h2>Nuestro Impacto</h2>
                <p>Logros alcanzados gracias a la participación de nuestra comunidad.</p>
            </div>
            <div class="carrusel reveal">
                <div class="slide activo">
                    <img src="./img/imag1.png" alt="Impacto 1">
                    <p>500 kg de plástico reciclado este año.</p>
                </div>
                <div class="slide">
                    <img src="./img/imag2.png" alt="Impacto 2">
                    <p>30 voluntarios activos en la comunidad.</p>
                </div>
                <div class="slide">
                    <img src="./img/imag3.png" alt="Impacto 3">
                    <p>15 talleres educativos realizados.</p>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>