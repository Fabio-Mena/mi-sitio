<?php
// ========================================
// PÁGINA PRINCIPAL - index.php
// ========================================
// Página de inicio del sitio. Contiene:
// - Portada / Hero con título, botones y estadísticas rápidas
// - Sección de estadísticas de impacto
// - Carrusel grande con logros de la comunidad
// - Llamado a la acción (CTA)

// Define el título de la pestaña del navegador.
$pageTitle = 'Recicla Consciente';
// Incluye la cabecera compartida (<head>, <header>, menú, logo).
include __DIR__ . '/header.php';
?>
    <main>
        <!-- ===== FONDO ANIMADO (blobs flotantes) ===== -->
        <!-- Tres manchas de colores difuminadas que se mueven lentamente detrás del contenido. -->
        <div class="bg-blob">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <!-- ===== SECCIÓN PORTADA / HERO ===== -->
        <!-- Sección principal de bienvenida con fondo degradado verde. -->
        <section class="portada contenedor reveal">
            <h1>Recicla Consciente</h1>
            <p>En nuestra comunidad, muchos residuos reciclables acaban en la basura porque no siempre sabemos cómo separarlos ni dónde llevarlos. Organizamos jornadas y talleres para cambiarlo.</p>

            <!-- Botones principales de acción. -->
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

            <!-- Estadísticas rápidas debajo del hero. -->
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

        <!-- ===== ESTADÍSTICAS DE IMPACTO ===== -->
        <!-- Cuatro tarjetas con números grandes que muestran los logros de la organización. -->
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

        <!-- ===== SECCIÓN CARRUSEL GRANDE ===== -->
        <!-- Muestra imágenes y logros de la comunidad con navegación manual y automática. -->
        <section class="carrusel-section reveal">
            <div class="contenedor">
                <!-- Título de la sección con subtítulo, h2, descripción y divisor decorativo. -->
                <div class="section-title text-center">
                    <span class="section-subtitle">Nuestro impacto</span>
                    <h2>Logros de la comunidad</h2>
                    <p>Cada acción cuenta. Mira lo que hemos logrado juntos.</p>
                    <div class="divider"></div>
                </div>

                <!-- Contenedor del carrusel con diapositivas y controles. -->
                <div class="carrusel-wrapper">
                    <div class="carrusel">
                        <!-- Diapositiva 1: activa por defecto (visible al cargar la página). -->
                        <div class="slide activo">
                            <div class="slide-img">
                                <img src="./img/imag1.png" alt="Impacto 1">
                            </div>
                            <p>500 kg de plástico reciclado este año gracias a nuestra comunidad.</p>
                        </div>
                        <!-- Diapositiva 2: oculta hasta que el carrusel avance. -->
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag2.png" alt="Impacto 2">
                            </div>
                            <p>30 voluntarios activos trabajando por un futuro más limpio.</p>
                        </div>
                        <!-- Diapositiva 3: oculta hasta que el carrusel avance. -->
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag3.png" alt="Impacto 3">
                            </div>
                            <p>15 talleres educativos realizados en escuelas y barrios.</p>
                        </div>
                        <!-- Diapositiva 4: oculta hasta que el carrusel avance. -->
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag4.png" alt="Impacto 4">
                            </div>
                            <p>Recolección de papel y cartón en toda la zona norte.</p>
                        </div>
                        <!-- Diapositiva 5: oculta hasta que el carrusel avance. -->
                        <div class="slide">
                            <div class="slide-img">
                                <img src="./img/imag5.png" alt="Impacto 5">
                            </div>
                            <p>Jornadas de limpieza de playas con cientos de voluntarios.</p>
                        </div>
                    </div>

                    <!-- Controles del carrusel: botones anterior/siguiente y dots de paginación. -->
                    <div class="carrusel-controls">
                        <button class="btn-carrusel" id="btnPrev" aria-label="Diapositiva anterior">‹</button>
                        <div class="carrusel-dots" id="carruselDots"></div>
                        <button class="btn-carrusel" id="btnNext" aria-label="Siguiente diapositiva">›</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== LLAMADO A LA ACCIÓN (CTA) ===== -->
        <!-- Sección con fondo degradado que invita al usuario a contactar o ver más. -->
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