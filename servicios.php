<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Servicios - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <h1>Servicios</h1>
        <!-- Descripción breve de las formas de ayudar y proyectos activos -->
        <p>Formas de ayudar y proyectos activos.</p>
        <!-- Contenedor donde JavaScript inyecta dinámicamente las tarjetas de servicios -->
        <div class="cards" id="cards"></div>
    </main>
<?php include __DIR__ . '/footer.php'; ?>
