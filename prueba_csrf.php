<?php
require_once 'conexion.php';

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token_recibido = $_POST['csrf_token'] ?? '';

    if (
        empty($token_recibido) ||
        !hash_equals($_SESSION['csrf_token'], $token_recibido)
    ) {
        http_response_code(403);
        $mensaje = 'Error: token CSRF inválido.';
    } else {
        $mensaje = 'Operación de prueba realizada correctamente. Token CSRF válido.';

        // Renovar el token después de la operación
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Prueba de protección CSRF</title>
</head>

<body>

    <h2>Formulario protegido contra CSRF</h2>

    <?php if (!empty($mensaje)): ?>
        <p>
            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="prueba_csrf.php">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Realizar operación de prueba</button>

    </form>

</body>

</html>