<?php
// ========================================
// PÁGINA CONTACTO - contacto.php
// ========================================
// Página de contacto con formulario, información de la empresa y preguntas frecuentes.

// Define el título de la pestaña del navegador.
$pageTitle = 'Contacto - Recicla Consciente';
// Incluye la cabecera compartida (<head>, <header>, menú, logo).
include __DIR__ . '/header.php';
?>
    <main class="contenedor contacto-page">
        <div class="bg-blob fondo-animado" aria-hidden="true">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <!-- ===== ENCABEZADO DE SECCIÓN ===== -->
        <!-- Título, subtítulo, descripción y divisor decorativo. -->
        <section class="section reveal">
            <div class="section-title titulo-contacto">
                <span class="section-subtitle">Contáctanos</span>
                <h2>¿Tienes dudas?</h2>
                <p>Escríbenos y con gusto te ayudaremos a sumarte a nuestras iniciativas de reciclaje.</p>
                <div class="divider"></div>
            </div>

        <!-- ===== GRID DE CONTACTO ===== -->
        <!-- Dos columnas: formulario a la izquierda, información a la derecha. -->
        <div class="contacto-section reveal">

            <!-- ===== FORMULARIO DE CONTACTO ===== -->
            <!-- Envía los datos a gracias.php mediante el método POST. -->
            <form class="contacto-form formulario reveal" action="gracias.php" method="post" novalidate>
                <!-- Campo: Nombre completo -->
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Juan Pérez" autocomplete="name" required>
                    <span class="form-error">El nombre es obligatorio.</span>
                </div>

                <!-- Campo: Correo electrónico -->
                <div class="form-group">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" placeholder="juan@correo.com" autocomplete="email" required>
                    <span class="form-error">Ingresa un correo electrónico válido.</span>
                </div>

                <!-- Campo: Teléfono (8 dígitos) -->
                <div class="form-group">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="22222222" autocomplete="tel" required maxlength="8">
                    <span class="form-help">8 dígitos sin espacios.</span>
                    <span class="form-error">El teléfono debe tener exactamente 8 dígitos.</span>
                </div>

                <!-- Campo: Tipo de ayuda (menú desplegable) -->
                <div class="form-group">
                    <label for="tipo" class="form-label">Tipo de ayuda</label>
                    <select id="tipo" name="tipo" class="form-control" autocomplete="off" required>
                        <option value="">Selecciona una opción</option>
                        <option value="Voluntariado">Voluntariado</option>
                        <option value="Donación">Donación</option>
                    </select>
                    <span class="form-error">Selecciona un tipo de ayuda válido.</span>
                </div>

                <!-- Campo: Disponibilidad o motivo (área de texto) -->
                <div class="form-group">
                    <label for="motivo" class="form-label">Disponibilidad o motivo</label>
                    <textarea id="motivo" name="motivo" class="form-control" rows="5" placeholder="Cuéntanos cómo te gustaría colaborar..." autocomplete="off" required></textarea>
                    <span class="form-help">Mínimo 20 caracteres.</span>
                    <span class="form-error">El mensaje debe tener al menos 20 caracteres.</span>
                </div>

                <!-- Botón de enviar con ícono de flecha. -->
                <button type="submit" class="btn-send">
                    <span class="btn-send-icon">→</span>
                    Enviar mensaje
                </button>
            </form>

            <!-- Elemento donde JavaScript muestra mensajes de validación o errores. -->
            <p id="mensajes"></p>

            <!-- ===== INFORMACIÓN DE CONTACTO ===== -->
            <!-- Tarjetas con teléfono, correo, dirección y mapa placeholder. -->
            <div class="contacto-info reveal">
                <div class="contacto-card">
                    <div class="contacto-icon">📍</div>
                    <div class="contacto-detalle">
                        <h4>Visítenos</h4>
                        <p>Centro de Acopio Principal<br>San José, Costa Rica</p>
                    </div>
                </div>
                <div class="contacto-card">
                    <div class="contacto-icon">📞</div>
                    <div class="contacto-detalle">
                        <h4>Teléfono</h4>
                        <p>2222-2222<br>Lunes a viernes 8am - 5pm</p>
                    </div>
                </div>
                <div class="contacto-card">
                    <div class="contacto-icon">✉️</div>
                    <div class="contacto-detalle">
                        <h4>Correo</h4>
                        <p>info@recicla.com<br>Respuesta en 24 horas</p>
                    </div>
                </div>
                <div class="mapa-placeholder">
                    Mapa de ubicación próximamente
                </div>
            </div>

        </div>

        <!-- ===== PREGUNTAS FRECUENTES (ACORDEÓN) ===== -->
        <!-- Sección con acordeón expandible para preguntas comunes. -->
        <section class="contacto-faq reveal">
            <div class="accordion">
                <div class="item">
                    <button class="titulo">¿Requisitos para voluntariado?</button>
                    <div class="contenido"><p>Ser mayor de 18 años y tener ganas de ayudar.</p></div>
                </div>
                <div class="item">
                    <button class="titulo">¿Horarios del voluntariado?</button>
                    <div class="contenido"><p>Sábados de 8am a 12pm.</p></div>
                </div>
                <div class="item">
                    <button class="titulo">¿Cómo se usan las donaciones?</button>
                    <div class="contenido"><p>Se destinan a materiales y talleres educativos.</p></div>
                </div>
                <div class="item">
                    <button class="titulo">¿En cuánto tiempo recibo respuesta?</button>
                    <div class="contenido"><p>Nuestro equipo responde en un plazo de 24 horas hábiles.</p></div>
                </div>
            </div>
        </section>
    </main>
<?php include __DIR__ . '/footer.php'; ?>