<?php
require_once 'conexion.php';

if (empty($_SESSION['cliente_id'])) {
    http_response_code(401);
    exit('Inicia sesión');
}

$clienteId = (int) $_SESSION['cliente_id'];

// Comprobar que la cuenta pertenece al cliente.
$stmt = $pdo->prepare(
    'SELECT id FROM cuentas WHERE cliente_id = ?'
);
$stmt->execute([$clienteId]);

$cuentaId = $stmt->fetchColumn();

if ($cuentaId === false) {
    exit('No tienes ninguna cuenta asociada');
}

// Consultar únicamente los movimientos de su cuenta.
$stmt = $pdo->prepare(
    'SELECT id, origen, destino, importe, referencia, fecha
     FROM movimientos
     WHERE origen = ? OR destino = ?
     ORDER BY fecha DESC'
);

$stmt->execute([(int) $cuentaId, (int) $cuentaId]);

$movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Mis movimientos</h2>

<?php if (empty($movimientos)): ?>

    <p>No tienes movimientos registrados.</p>

<?php else: ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Origen</th>
            <th>Destino</th>
            <th>Importe</th>
            <th>Referencia</th>
            <th>Fecha</th>
        </tr>

        <?php foreach ($movimientos as $movimiento): ?>

            <tr>
                <td>
                    <?= (int) $movimiento['id'] ?>
                </td>

                <td>
                    <?= (int) $movimiento['origen'] ?>
                </td>

                <td>
                    <?= (int) $movimiento['destino'] ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $movimiento['importe'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?> €
                </td>

                <td>
                    <?= htmlspecialchars(
                        $movimiento['referencia'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $movimiento['fecha'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

<?php endif; ?>