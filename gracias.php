<?php
// Solo se procesa un envío del formulario; abrir esta página directamente vuelve al formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.php');
    exit;
}

// Obtiene un campo como texto y elimina espacios; rechaza valores que no sean texto.
function obtenerCampo(string $nombreCampo): string
{
    $valor = $_POST[$nombreCampo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

$nombre = obtenerCampo('nombre');
$correo = obtenerCampo('correo');
$telefono = obtenerCampo('telefono');
$tipo = obtenerCampo('tipo');
$motivo = obtenerCampo('motivo');
$tiposPermitidos = ['Voluntariado', 'Donación'];
$errores = [];

// Validaciones del servidor: son obligatorias aunque el navegador también revise el formulario.
if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
}
if ($correo === '' || filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = 'Ingresa un correo electrónico válido.';
}
// La expresión exige exactamente ocho dígitos, sin espacios ni otros caracteres.
if (!preg_match('/^\d{8}$/', $telefono)) {
    $errores[] = 'El teléfono debe tener exactamente 8 dígitos.';
}
if (!in_array($tipo, $tiposPermitidos, true)) {
    $errores[] = 'Selecciona un tipo de ayuda válido.';
}
if ($motivo === '') {
    $errores[] = 'La disponibilidad o el motivo es obligatorio.';
} else {
    // El modificador u cuenta caracteres UTF-8 y s también cuenta los saltos de línea.
    $cantidadCaracteres = preg_match_all('/./us', $motivo, $coincidencias);
    if ($cantidadCaracteres === false || $cantidadCaracteres < 20) {
        $errores[] = 'El mensaje debe tener al menos 20 caracteres.';
    }
}

$pageTitle = empty($errores) ? 'Gracias - Recicla Consciente' : 'Revisa tu inscripción - Recicla Consciente';
include __DIR__ . '/header.php';
?>
    <main class="contenedor">
        <!-- Se informa cada error sin confirmar la inscripción si algún dato no es válido. -->
        <?php if (!empty($errores)): ?>
            <h1>Revisa tu inscripción</h1>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="contacto.php">Volver al formulario</a></p>
        <?php else: ?>
            <h1>Gracias</h1>
            <!-- Escapar los datos antes de mostrarlos evita que se interpreten como código HTML. -->
            <p>Gracias <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?> por tu interés en <?= htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') ?>.</p>
        <?php endif; ?>
    </main>
<?php include __DIR__ . '/footer.php'; ?>
