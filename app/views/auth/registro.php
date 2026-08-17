<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="public/css/auth.css">
    <link rel="icon" type="image/png" href="public/img/favicon.png">
</head>
<body>

<div class="auth-overlay">
    <div class="auth-card">

        <h2>Registro</h2>

        <hr>

        <form action="index.php?c=auth&a=guardar" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            
            <div class="form-group">
                <label>Apellido</label>
                <input type="text" name="apellido" required>
            </div>

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Sexo</label>
                <select name="sexo" required>
                    <option value="Masculino" <?= (isset($usuario) && $usuario->sexo=='Masculino') ? 'selected':'' ?>>Masculino</option>
                    <option value="Femenino" <?= (isset($usuario) && $usuario->sexo=='Femenino') ? 'selected':'' ?>>Femenino</option>
                    <option value="Otro" <?= (isset($usuario) && $usuario->sexo=='Otro') ? 'selected':'' ?>>Otro</option>
                </select><br><br>
            </div>

            <div class="form-group">
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha" required>
            </div>

            <div class="form-group">
                <label>Teléfono</label>
                <input type="number" name="telefono" required>
            </div>

            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" required>
            </div>

            <div class="form-group">
                <label>Rol</label>
                <select name="rol_id" required>
                    <option value="2" <?= (isset($usuario) && $usuario->rol_id==2) ? 'selected':'' ?>>Empleado</option>
                    <option value="3" <?= (isset($usuario) && $usuario->rol_id==3) ? 'selected':'' ?>>Cliente</option>
                </select>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Foto de perfil</label>
                <input type="file" name="imagen" accept="image/*">
            </div>

            <button type="submit">Registrarse</button>
        </form>

        <div class="auth-links">
            <a href="index.php">¿Ya tienes cuenta? Inicia sesión</a>
        </div>

    </div>
</div>

</body>
</html>
