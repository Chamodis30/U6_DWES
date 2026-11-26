<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $stock = $_POST['stock'] ?? '';

    if ($nombre === '' || $tipo === '') {
        $mensaje = 'El nombre y el tipo son obligatorios.';
    } elseif (!is_numeric($precio) || $precio < 0) {
        $mensaje = 'El precio debe ser un número positivo.';
    } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $mensaje = 'El stock debe ser un número entero positivo.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO productos (nombre, tipo, precio, stock)
VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([$nombre, $tipo, $precio, $stock]);

        $mensaje = 'Producto añadido correctamente.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Alta de producto</title>
</head>

<body>

    <h1>Alta de producto</h1>

    <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Tipo:</label>
        <input type="text" name="tipo" required>
        <br><br>

        <label>Precio:</label>
        <input type="number" name="precio" min="0" step="0.01" required>
        <br><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" step="1" required>
        <br><br>

        <button type="submit">Guardar producto</button>
    </form>

</body>

</html>