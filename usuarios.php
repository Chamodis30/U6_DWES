<?php
require_once 'conexion.php';

$permitidas = [
    'id' => 'id',
    'nombre' => 'nombre',
    'email' => 'email',
    'ciudad' => 'ciudad',
    'fecha_alta' => 'fecha_alta',
];
$orden = (string) ($_GET['orden'] ?? 'nombre');
$columna = $permitidas[$orden] ?? 'nombre';

$dir = strtoupper((string) ($_GET['dir'] ?? 'ASC'));
$direccion = in_array($dir, ['ASC', 'DESC'], true) ? $dir : 'ASC';

header('Content-Type: application/json; charset=utf-8');
$sql = "SELECT id, nombre, email, ciudad, fecha_alta
        FROM clientes ORDER BY $columna $direccion";
echo json_encode(
    $pdo->query($sql)->fetchAll(),
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS |
    JSON_HEX_QUOT | JSON_HEX_AMP
);