<?php
require_once 'conexion.php';

if (empty($_SESSION['cliente_id'])) {
    http_response_code(401);
    exit('Inicia sesión');
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !hash_equals(
            $_SESSION['csrf'],
            (string) ($_POST['csrf'] ?? '')
        )
    ) {
        http_response_code(419);
        exit('Solicitud no válida');
    }

    $actual = $_POST['password_actual'] ?? '';
    $nueva = $_POST['password_nueva'] ?? '';
    $confirmacion = $_POST['password_confirmacion'] ?? '';

    if ($nueva !== $confirmacion) {
        $mensaje = 'Las contraseñas nuevas no coinciden';

    } elseif (strlen($nueva) < 12) {
        $mensaje = 'La contraseña debe tener al menos 12 caracteres';

    } else {

        $stmt = $pdo->prepare(
            'SELECT password_hash FROM clientes WHERE id = ?'
        );

        $stmt->execute([$_SESSION['cliente_id']]);

        $hashActual = $stmt->fetchColumn();

        if (
            !$hashActual ||
            !password_verify($actual, $hashActual)
        ) {
            $mensaje = 'La contraseña actual es incorrecta';

        } else {

            $nuevoHash = password_hash(
                $nueva,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                'UPDATE clientes
                 SET password_hash = ?
                 WHERE id = ?'
            );

            $stmt->execute([
                $nuevoHash,
                $_SESSION['cliente_id']
            ]);

            session_regenerate_id(true);

            $mensaje = 'Contraseña cambiada correctamente';
        }
    }
}
?>

<h2>Cambiar contraseña</h2>

<?php if ($mensaje !== ''): ?>
    <p>
        <?= htmlspecialchars(
            $mensaje,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf" value="<?= htmlspecialchars(
        $_SESSION['csrf'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>">

    <label>Contraseña actual:</label>
    <input type="password" name="password_actual" required>

    <br><br>

    <label>Nueva contraseña:</label>
    <input type="password" name="password_nueva" required>

    <br><br>

    <label>Confirmar nueva contraseña:</label>
    <input type="password" name="password_confirmacion" required>

    <br><br>

    <button type="submit">Cambiar contraseña</button>

</form>