<?php
// ========================================
// PIE DE PÁGINA COMPARTIDO - footer.php
// ========================================
// Este archivo se incluye al final de todas las páginas.
// Contiene el <footer> con marca, contacto, redes sociales y newsletter,
// y cierra las etiquetas </body> y </html>.
?>

    <!-- Pie de página compartido para conservar la misma información en todas las páginas. -->
    <footer class="footer">
        <div class="contenedor">
            <!-- Sección de marca: nombre, descripción y datos de contacto. -->
            <div class="footer-brand">
                <strong>Recicla Consciente</strong>
                <p>Transformamos residuos en oportunidades para nuestra comunidad.</p>
                <p class="footer-contact">
                    <strong>Teléfono:</strong> 2222-2222<br>
                    <strong>Correo:</strong> info@recicla.com
                </p>
                <!-- Enlaces a redes sociales (abren en pestaña nueva). -->
                <div class="footer-redes">
                    <ul>
                        <li><a href="https://www.facebook.com/" target="_blank" rel="noopener">Facebook</a></li>
                        <li><a href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram</a></li>
                    </ul>
                </div>
            </div>

            <!-- Sección de newsletter para captar correos de interesados. -->
            <div class="newsletter">
                <h4>Mantente informado</h4>
                <p>Suscríbete para recibir noticias sobre nuestros proyectos y talleres.</p>
<form class="newsletter-form" action="#">
    <input type="email" id="newsletter-email" name="email" placeholder="Tu correo electrónico" autocomplete="email" required>
    <button type="submit" id="newsletter-btn" class="boton boton-outline">Suscribirme</button>
</form>
            </div>
        </div>
        <!-- Línea de derechos de autor al final del footer. -->
        <p class="footer-copy">&copy; 2026 Recicla Consciente</p>
    </footer>
    <!-- Carga la lógica JavaScript del sitio (menú, carrusel, acordeón, tarjetas, validación). -->
    <script src="./js/main.js?v=<?= filemtime(__DIR__ . '/js/main.js') ?>"></script>
</body>
</html>