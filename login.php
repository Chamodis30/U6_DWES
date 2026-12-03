
<?php
require_once 'conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = filter_var(
        $_POST['email'] ?? '',
        FILTER_VALIDATE_EMAIL
    );

    $password = $_POST['password'] ?? '';

    if (!$email || $password === '') {
        $error = 'Email o contraseña no válidos';
    } else {

        $stmt = $pdo->prepare(
            'SELECT id, password_hash
             FROM clientes
             WHERE email = ?'
        );

        $stmt->execute([$email]);

        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $cliente &&
            !empty($cliente['password_hash']) &&
            password_verify($password, $cliente['password_hash'])
        ) {

            session_regenerate_id(true);

            $_SESSION['cliente_id'] = (int) $cliente['id'];

            header('Location: cambiar_password.php');
            exit;

        } else {
            $error = 'Credenciales incorrectas';
        }
    }
}
?>

<h2>Iniciar sesión</h2>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="POST">

    <label>Email:</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Entrar</button>

</form>
