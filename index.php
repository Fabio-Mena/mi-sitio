<?php
// Cada página define su título antes de reutilizar la cabecera común.
$pageTitle = 'Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main>
        <!-- SECCIÓN PORTADA / HERO: presentación principal del sitio -->
        <section class="portada contenedor">
            <h1>Recicla Consciente</h1>
            <p>Transformamos residuos en oportunidades para nuestra comunidad.</p>
            <!-- Botón que redirige al formulario de contacto -->
            <a href="contacto.php" class="boton">Quiero ayudar</a>
        </section>
        <!-- SECCIÓN IMPACTO: muestra logros mediante un carrusel de diapositivas -->
        <section class="contenedor">
            <h2>Impacto</h2>
            <!-- Contenedor del carrusel/slideshow automático -->
            <div class="carrusel">
                <!-- La clase activo indica cuál diapositiva se muestra al inicio. -->
                <!-- Diapositiva 1: activa por defecto (visible al cargar la página) -->
                <div class="slide activo">
                    <img src="./img/imag1.png" alt="Impacto 1">
                    <p>500 kg de plástico reciclado este año.</p>
                </div>
                <!-- Diapositiva 2: oculta hasta que el carrusel avance -->
                <div class="slide">
                    <img src="./img/imag2.png" alt="Impacto 2">
                    <p>30 voluntarios activos en la comunidad.</p>
                </div>
                <!-- Diapositiva 3: oculta hasta que el carrusel avance -->
                <div class="slide">
                    <img src="./img/imag3.png" alt="Impacto 3">
                    <p>15 talleres educativos realizados.</p>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>
