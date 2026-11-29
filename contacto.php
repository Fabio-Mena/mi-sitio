<?php
// Define el texto de la pestaña y carga la cabecera y el menú compartidos.
$pageTitle = 'Contacto - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <!-- Encabezado de sección -->
        <section class="section reveal">
            <div class="section-title">
                <span class="section-subtitle">Contáctanos</span>
                <h2>¿Tienes dudas?</h2>
                <p>Escríbenos y con gusto te ayudaremos a sumarte a nuestras iniciativas de reciclaje.</p>
                <div class="divider"></div>
            </div>

        <!-- Grid de contacto: formulario + información -->
        <div class="contacto-section reveal">

            <!-- Formulario de contacto -->
            <form class="contacto-form formulario reveal" action="gracias.php" method="post" novalidate>
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Juan Pérez" required>
                    <span class="form-error">El nombre es obligatorio.</span>
                </div>

                <div class="form-group">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" placeholder="juan@correo.com" required>
                    <span class="form-error">Ingresa un correo electrónico válido.</span>
                </div>

                <div class="form-group">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="22222222" required maxlength="8">
                    <span class="form-help">8 dígitos sin espacios.</span>
                    <span class="form-error">El teléfono debe tener exactamente 8 dígitos.</span>
                </div>

                <div class="form-group">
                    <label for="tipo" class="form-label">Tipo de ayuda</label>
                    <select id="tipo" name="tipo" class="form-control" required>
                        <option value="">Selecciona una opción</option>
                        <option value="Voluntariado">Voluntariado</option>
                        <option value="Donación">Donación</option>
                    </select>
                    <span class="form-error">Selecciona un tipo de ayuda válido.</span>
                </div>

                <div class="form-group">
                    <label for="motivo" class="form-label">Disponibilidad o motivo</label>
                    <textarea id="motivo" name="motivo" class="form-control" rows="5" placeholder="Cuéntanos cómo te gustaría colaborar..." required></textarea>
                    <span class="form-help">Mínimo 20 caracteres.</span>
                    <span class="form-error">El mensaje debe tener al menos 20 caracteres.</span>
                </div>

                <button type="submit" class="btn-send">
                    <span class="btn-send-icon">→</span>
                    Enviar mensaje
                </button>
            </form>

            <p id="mensajes"></p>

            <!-- Información de contacto -->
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

        <!-- Preguntas frecuentes -->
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