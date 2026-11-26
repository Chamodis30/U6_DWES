<?php
require_once 'conexion.php';

if (empty($_SESSION['cliente_id'])) {
    http_response_code(401);
    exit('Inicia sesión');
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Solicitud no válida');
    }

    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if (!$email) {
        http_response_code(422);
        exit('Email no válido');
    }

    $stmt = $pdo->prepare('UPDATE clientes SET email = ? WHERE id = ?');
    $stmt->execute([$email, $_SESSION['cliente_id']]);
    echo 'Email cambiado';
}
?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="email" name="email" required>
    <button>Cambiar email</button>
</form>