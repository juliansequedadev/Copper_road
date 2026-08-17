<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="public/css/auth.css">
    <link rel="icon" type="image/png" href="public/img/favicon.png">
</head>
<body>

<div class="auth-overlay">
    <div class="auth-card">

        <h2>Iniciar sesión</h2>

        <hr>

        <?php
        if (isset($_SESSION['error'])) {
            echo '<p class="error">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="index.php?c=auth&a=autenticar" method="POST">

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <div class="pass">
                    <input type="password" id="pass" name="password" required>
                    <button
                        type="button"
                        class="toggle-pass"
                        onclick="togglePassword(this)"
                        data-tooltip="Ver contraseña">
                        <img src="public/img/icon/on-view.png" alt="Ver contraseña">
                    </button>
                </div>
            </div>

            <button type="submit">Entrar</button>
        </form>

        <div class="auth-links">
            <a href="index.php?c=auth&a=forgot">¿Olvidaste tu contraseña?</a>
            <br><br>
            <a href="index.php?c=auth&a=registro">Crear una cuenta</a>
        </div>

    </div>
</div>

<script src="public/js/auth.js"></script>
</body>
</html>
