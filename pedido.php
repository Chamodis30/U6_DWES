<?php
require_once 'conexion.php';

if (empty($_SESSION['cliente_id'])) {
    http_response_code(401);
    exit('Inicia sesión');
}

$productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!$productoId || !$cantidad || $cantidad < 1 || $cantidad > 99) {
    http_response_code(422);
    exit('Producto o cantidad no válidos');
}

$db = $pdo;

try {
    $db->beginTransaction();

    // Bloquea la venta si no hay stock suficiente.
    $stmt = $db->prepare(
        'UPDATE productos SET stock = stock - ?
         WHERE id = ? AND stock >= ?'
    );
    $stmt->execute([$cantidad, $productoId, $cantidad]);

    if ($stmt->rowCount() !== 1) {
        $db->rollBack();
        http_response_code(409);
        exit('Producto inexistente o stock insuficiente');
    }

    $stmt = $db->prepare('SELECT precio FROM productos WHERE id = ?');
    $stmt->execute([$productoId]);
    $precio = $stmt->fetchColumn();

    if ($precio === false) {
        throw new RuntimeException('Producto no encontrado');
    }

    $precio = (float) $precio;
    $total = round($precio * $cantidad, 2);

    $st = $db->prepare(
        'INSERT INTO pedidos (id_cliente, fecha, total) VALUES (?, NOW(), ?)'
    );
    $st->execute([$_SESSION['cliente_id'], number_format($total, 2, '.', '')]);
    $pedidoId = (int) $db->lastInsertId();

    if (!empty($_POST['simular_fallo'])) {
        throw new RuntimeException('Fallo simulado');
    }

    $st = $db->prepare(
        'INSERT INTO lineas_pedido
         (id_pedido, id_producto, cantidad, precio_unitario)
         VALUES (?, ?, ?, ?)'
    );
    $st->execute([
        $pedidoId,
        $productoId,
        $cantidad,
        number_format($precio, 2, '.', '')
    ]);

    $db->commit();
    echo "Pedido $pedidoId creado";
} catch (Throwable $e) {
    if ($db->inTransaction())
        $db->rollBack();
    http_response_code(500);
    exit('No se pudo completar el pedido');
}