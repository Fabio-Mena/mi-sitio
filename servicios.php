<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Servicios - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <!-- Encabezado de sección -->
        <section class="section">
            <div class="section-title">
                <h2>Nuestros Servicios</h2>
                <p>Soluciones integrales de reciclaje y gestión de residuos para tu comunidad.</p>
            </div>

            <!-- Introducción -->
            <div class="services-intro">
                <p>Ofrecemos servicios especializados de recolección, clasificación y procesamiento de materiales reciclables, comprometidos con el cuidado del medio ambiente y la economía circular.</p>
            </div>

            <!-- Tarjetas de servicios -->
            <div class="cards" id="cards"></div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>