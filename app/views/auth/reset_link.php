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

        <h2>Recuperación de contraseña</h2>
        <hr>

        <p style="text-align:center; font-size:14px;">
            Se ha generado un enlace para restablecer tu contraseña.
        </p>

        <a href="index.php?c=auth&a=reset&token=<?= $token ?>"
           style="
               display:block;
               margin-top:20px;
               text-align:center;
               padding:10px;
               background:#FF8C00;
               color:#fff;
               border-radius:6px;
               text-decoration:none;
               font-weight:bold;
           ">
            Restablecer contraseña
        </a>

        <div class="auth-links">
            <a href="index.php">Volver al login</a>
        </div>

    </div>
</div>

</body>
</html>
