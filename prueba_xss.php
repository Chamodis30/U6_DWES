<?php
$comentario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comentario = $_POST['comentario'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Prueba de protección XSS</title>
</head>

<body>

    <h2>Formulario de comentarios</h2>

    <form method="POST">

        <label for="comentario">Escribe un comentario:</label>

        <textarea name="comentario" id="comentario" required></textarea>

        <button type="submit">Enviar comentario</button>

    </form>

    <?php if ($comentario !== ''): ?>

        <h3>Comentario recibido:</h3>

        <p>
            <?= htmlspecialchars(
                $comentario,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>

    <?php endif; ?>

</body>

</html>