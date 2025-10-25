<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bienvenida - Proyecto</title>
</head>
<body>
    <h1>Bienvenida al Proyecto</h1>
    <p>Hola, <?= esc($user['username'] ?? 'invitado') ?> — este es tu proyecto de ejemplo.</p>
</body>
</html>
