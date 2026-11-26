<?php
require_once 'conexion.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$q = trim((string) ($_GET['q'] ?? ''));

$stmt = $pdo->prepare(
    'SELECT id, nombre, tipo, precio, stock
    FROM productos
    WHERE nombre LIKE ?
    ORDER BY nombre'
);

$stmt->execute(['%' . $q . '%']);
$productos = $stmt->fetchAll();
?>
<!doctype html>
<meta charset="utf-8">
<title>Buscar productos</title>
<form method="get">
    <input name="q" value="<?= h($q) ?>">
    <button>Buscar</button>
</form>
<?php if (!$productos): ?>
    <p>No hay resultados para «<?= h($q) ?>»</p>
<?php endif; ?>
<ul>
    <?php foreach ($productos as $p): ?>
        <li><?= h($p['nombre']) ?> · <?= h($p['tipo']) ?> ·
            <?= number_format((float) $p['precio'], 2, ',', '.') ?> € ·
            Stock: <?= (int) $p['stock'] ?>
        </li>
    <?php endforeach; ?>
</ul>