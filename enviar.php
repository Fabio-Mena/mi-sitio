<?php
// ========================================
// PROCESADOR DE FORMULARIO LEGACY - enviar.php
// ========================================
// Archivo antiguo de procesamiento de formulario.
// NOTA: No se usa en el flujo actual. contacto.php envía directamente a gracias.php.
// Se conserva por compatibilidad o referencia histórica.

$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Obtiene y limpia los campos enviados por POST.
  $nombre  = trim($_POST["nombre"] ?? "");
  $correo  = trim($_POST["correo"] ?? "");
  $mensaje = trim($_POST["mensaje"] ?? "");

  // Validaciones básicas de los campos.
  if ($nombre === "") $errores[] = "El nombre es obligatorio.";
  if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo inválido.";
  if ($mensaje === "") $errores[] = "El mensaje es obligatorio.";

  // Si no hay errores, envía el correo y redirige a gracias.php.
  if (count($errores) === 0) {
    mail("info@midominio.com", "Mensaje desde el sitio",
         "Nombre: $nombre\nCorreo: $correo\n\n$mensaje",
         "From: no-reply@midominio.com");
    header("Location: gracias.php");
    exit;
  }
}
?>
<?php include "header.php"; ?>
<main class="contenedor">
  <h1>Revise el formulario</h1>
  <!-- Muestra lista de errores si los hay. -->
  <ul>
    <?php foreach ($errores as $error) { echo "<li>" . htmlspecialchars($error) . "</li>"; } ?>
  </ul>
  <a href="contacto.php" class="boton">Volver al formulario</a>
</main>
<?php include "footer.php"; ?>