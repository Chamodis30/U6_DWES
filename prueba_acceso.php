<?php
require_once 'conexion.php';

// Comprobar que el usuario ha iniciado sesión
if (empty($_SESSION['cliente_id'])) {
    http_response_code(401);
    exit('Acceso denegado. Debes iniciar sesión.');
}

// Obtener únicamente los datos del cliente autenticado
$stmt = $pdo->prepare(
    "SELECT id, nombre, email, ciudad
     FROM clientes
     WHERE id = ?"
);

$stmt->execute([$_SESSION['cliente_id']]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    http_response_code(403);
    exit('Acceso denegado. Cliente no autorizado.');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Área privada</title>
</head>

<body>

    <h2>Área privada del cliente</h2>

    <p>
        Bienvenido,
        <?= htmlspecialchars($cliente['nombre'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Email:
        <?= htmlspecialchars($cliente['email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Ciudad:
        <?= htmlspecialchars($cliente['ciudad'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>Solo se muestran los datos del cliente que ha iniciado sesión.</p>

</body>

</html>