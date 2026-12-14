
<?php
require_once 'conexion.php';

$productos = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre === '') {
        $error = 'Debes introducir un nombre de producto.';
    } else {
        $sql = "SELECT id, nombre, tipo, precio, stock
                FROM productos
                WHERE nombre LIKE ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['%' . $nombre . '%']);

        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscador seguro</title>
</head>
<body>

<h2>Buscador seguro de productos</h2>

<form method="POST">

    <label for="nombre">Nombre del producto:</label>

    <input
        type="text"
        id="nombre"
        name="nombre"
        required
    >

    <button type="submit">Buscar</button>

</form>

<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if (!empty($productos)): ?>

    <h3>Resultados</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>

        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?= htmlspecialchars((string)$producto['id']) ?></td>
                <td><?= htmlspecialchars($producto['nombre']) ?></td>
                <td><?= htmlspecialchars($producto['tipo']) ?></td>
                <td><?= htmlspecialchars((string)$producto['precio']) ?></td>
                <td><?= htmlspecialchars((string)$producto['stock']) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

<?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === ''): ?>

    <p>No se han encontrado productos.</p>

<?php endif; ?>

</body>
</html>
