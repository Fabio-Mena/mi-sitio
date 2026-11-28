<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Contacto - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <h1>Contacto</h1>
        <!-- FORMULARIO DE CONTACTO: envía los datos al archivo gracias.php mediante el método POST -->
        <form class="formulario" action="gracias.php" method="post">
            <label for="nombre">Nombre</label>
            <!-- Campo de texto obligatorio para el nombre del usuario -->
            <input type="text" id="nombre" name="nombre" required>

            <label for="correo">Correo</label>
            <!-- Campo de correo electrónico obligatorio con validación de formato -->
            <input type="email" id="correo" name="correo" required>

            <label for="telefono">Teléfono</label>
            <!-- Campo de texto obligatorio para el número de teléfono -->
            <input type="text" id="telefono" name="telefono" required>

            <label for="tipo">Tipo de ayuda</label>
            <!-- Menú desplegable para seleccionar el tipo de ayuda que interesa -->
            <select id="tipo" name="tipo" required>
                <option value="">Selecciona</option>
                <option value="Voluntariado">Voluntariado</option>
                <!-- Las opciones deben coincidir con la lista permitida en gracias.php. -->
                <option value="Donación">Donación</option>
            </select>

            <label for="motivo">Disponibilidad o motivo</label>
            <!-- Área de texto multilínea obligatoria para el mensaje del usuario -->
            <textarea id="motivo" name="motivo" rows="5" required></textarea>

            <!-- Botón para enviar el formulario -->
            <button type="submit">Enviar</button>
        </form>
        <!-- Elemento donde JavaScript muestra mensajes de validación o errores -->
        <p id="mensajes"></p>

        <!-- SECCIÓN PREGUNTAS FRECUENTES: acordeón con preguntas y respuestas -->
        <h2>Preguntas frecuentes</h2>
        <div class="accordion">
            <div class="item">
                <!-- Botón que al hacer clic abre o cierra la respuesta correspondiente -->
                <button class="titulo">¿Requisitos para voluntariado?</button>
                <!-- Contenido de la respuesta, oculto por defecto hasta que se abre el ítem -->
                <div class="contenido"><p>Ser mayor de 18 años y tener ganas de ayudar.</p></div>
            </div>
            <div class="item">
                <button class="titulo">¿Horarios del voluntariado?</button>
                <div class="contenido"><p>Sábados de 8am a 12pm.</p></div>
            </div>
            <div class="item">
                <button class="titulo">¿Cómo se usan las donaciones?</button>
                <div class="contenido"><p>Se destinan a materiales y talleres.</p></div>
            </div>
        </div>
    </main>
<?php include __DIR__ . '/footer.php'; ?>
