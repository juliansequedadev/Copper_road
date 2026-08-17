<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="public/css/auth.css">
    <link rel="icon" type="image/png" href="public/img/favicon.png">
</head>
<body>

<div class="auth-overlay">
    <div class="auth-card">

        <h2>Recuperar contraseña</h2>

        <hr>

        <form method="POST" action="index.php?c=auth&a=sendReset">

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" required>
            </div>

            <button type="submit">Enviar enlace</button>
        </form>

        <div class="auth-links">
            <a href="index.php">Volver al login</a>
        </div>

    </div>
</div>

</body>
</html>
