<?php
// Cada página define su título antes de reutilizar la cabecera común.
$pageTitle = 'Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main>
        <!-- Fondo animado con blobs flotantes -->
        <div class="bg-blob">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <!-- SECCIÓN PORTADA / HERO -->
        <section class="portada contenedor reveal">
            <h1>Recicla Consciente</h1>
            <p>Transformamos residuos en oportunidades para construir una comunidad más verde y sostenible.</p>
            <div class="portada-actions">
                <a href="servicios.php" class="boton">
                    <span class="boton-icon">🌱</span>
                    Conocer servicios
                </a>
                <a href="contacto.php" class="boton boton-outline">
                    <span class="boton-icon">✉️</span>
                    Quiero ayudar
                </a>
            </div>
            <div class="portada-stats">
                <div class="stat-item">
                    <span class="number">500+</span>
                    <span class="label">kg reciclados</span>
                </div>
                <div class="stat-item">
                    <span class="number">30</span>
                    <span class="label">voluntarios</span>
                </div>
                <div class="stat-item">
                    <span class="number">15</span>
                    <span class="label">talleres</span>
                </div>
            </div>
        </section>

        <!-- Estadísticas de impacto -->
        <section class="section bg-alt reveal">
            <div class="stats">
                <div class="stat-card">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">kg de plástico reciclado este año</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">30</span>
                    <span class="stat-label">voluntarios activos en la comunidad</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">15</span>
                    <span class="stat-label">talleres educativos realizados</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">compromiso con el medio ambiente</span>
                </div>
            </div>
        </section>

        <!-- SECCIÓN CARRUSEL GRANDE -->
        <section class="carrusel-section reveal">
            <div class="contenedor">
                <div class="section-title text-center">
                    <span class="section-subtitle">Nuestro impacto</span>
                    <h2>Logros de la comunidad</h2>
                    <p>Cada acción cuenta. Mira lo que hemos logrado juntos.</p>
                    <div class="divider"></div>
                </div>

                <div class="carrusel-wrapper">
                    <div class="carrusel">
                        <div class="slide activo">
                            <div class="slide-img">
                                <img src="./img/imag1.png" alt="Impacto 1">
                            </div>
                            <p>500 kg de plástico reciclado este año gracias a nuestra comunidad.</p>
                        </div>
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag2.png" alt="Impacto 2">
                            </div>
                            <p>30 voluntarios activos trabajando por un futuro más limpio.</p>
                        </div>
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag3.png" alt="Impacto 3">
                            </div>
                            <p>15 talleres educativos realizados en escuelas y barrios.</p>
                        </div>
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag4.png" alt="Impacto 4">
                            </div>
                            <p>Recolección de papel y cartón en toda la zona norte.</p>
                        </div>
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag5.png" alt="Impacto 5">
                            </div>
                            <p>Jornadas de limpieza de playas con cientos de voluntarios.</p>
                        </div>
                    </div>

                    <div class="carrusel-controls">
                        <button class="btn-carrusel" id="btnPrev" aria-label="Diapositiva anterior">‹</button>
                        <div class="carrusel-dots" id="carruselDots"></div>
                        <button class="btn-carrusel" id="btnNext" aria-label="Siguiente diapositiva">›</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Llamado a la acción -->
        <section class="section reveal">
            <div class="cta">
                <h2>¿Listo para empezar a reciclar?</h2>
                <p>Únete a nuestra comunidad y haz la diferencia hoy mismo.</p>
                <div class="cta-actions">
                    <a href="contacto.php" class="boton">
                        <span class="boton-icon">📞</span>
                        Contáctanos
                    </a>
                    <a href="index.php" class="boton boton-outline">
                        <span class="boton-icon">ℹ️</span>
                        Ver más
                    </a>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>