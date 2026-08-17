<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva contraseña</title>
    <link rel="stylesheet" href="public/css/auth.css">
    <link rel="icon" type="image/png" href="public/img/favicon.png">
</head>
<body>

<div class="auth-overlay">
    <div class="auth-card">

        <h2>Nueva contraseña</h2>

        <hr>

        <form method="POST" action="index.php?c=auth&a=updatePassword">

            <input type="hidden" name="token" value="<?= $_GET['token'] ?>">

            <div class="form-group">
                <label>Nueva contraseña</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirmar contraseña</label>
                <input type="password" name="password2" required>
            </div>

            <button type="submit">Cambiar contraseña</button>

            <div class="auth-links">
                <a href="index.php">Volver al login</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
