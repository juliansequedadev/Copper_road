<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Crear usuario</h2>

<hr>

<form class="form-general" action="index.php?c=usuario&a=crear" method="POST" enctype="multipart/form-data">
    <b>
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
            <option value="Otro">Otro</option>
        </select><br><br>

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required><br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" required><br><br>

        <label>Dirección:</label>
        <input type="text" name="direccion" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Rol:</label>
        <select name="rol_id" required>
            <option value="1">Administrador</option>
            <option value="2">Empleado</option>
            <option value="3">Cliente</option>
        </select><br><br>

        <label>Foto de perfil:</label>
    </b>

    <input type="file" name="imagen" accept="image/*">

    <!-- BOTONES -->
    <div class="form-actions">
        <button type="submit" class="btn">✔️ Confirmar</button>
        <a href="index.php?c=usuario&a=index" class="btn">❌ Cancelar</a>
    </div>
    </form>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
