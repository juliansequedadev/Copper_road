<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Editar Usuario</h2>

<hr>

<form class="form-general" action="index.php?c=usuario&a=editar&id=<?= $usuario->id ?>" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="imagen_actual" value="<?= $usuario->imagen ?? '' ?>">

    <b>
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $usuario->nombre ?>" required><br><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?= $usuario->apellido ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $usuario->email ?>" required><br><br>

        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="Masculino" <?= $usuario->sexo=='Masculino' ? 'selected':'' ?>>Masculino</option>
            <option value="Femenino" <?= $usuario->sexo=='Femenino' ? 'selected':'' ?>>Femenino</option>
            <option value="Otro" <?= $usuario->sexo=='Otro' ? 'selected':'' ?>>Otro</option>
        </select><br><br>

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" value="<?= $usuario->fecha_nacimiento ?>" required><br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= $usuario->telefono ?>" required><br><br>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?= $usuario->direccion ?>" required><br><br>

        <label>Rol:</label>
        <select name="rol_id" required>
            <option value="1" <?= $usuario->rol_id==1 ? 'selected':'' ?>>Administrador</option>
            <option value="2" <?= $usuario->rol_id==2 ? 'selected':'' ?>>Empleado</option>
            <option value="3" <?= $usuario->rol_id==3 ? 'selected':'' ?>>Cliente</option>
        </select><br><br>

        <label>Password (dejar vacío si no deseas cambiarla):</label>
        <input type="password" name="password"><br><br>

        <label>Foto de perfil:</label>
    </b>

    <?php if(!empty($usuario->imagen)): ?>
        <img
            src="storage/uploads/users/<?= $usuario->imagen ?>"
            alt="Imagen de Perfil"
            width="100"
            style="display:block;margin-bottom:10px;">
    <?php endif; ?>

    <input type="file" name="imagen" accept="image/*">

    <div class="form-actions">
        <button type="submit" class="btn">✔️ Confirmar</button>
        <a href="index.php?c=usuario&a=index" class="btn">❌ Cancelar</a>
    </div>
</form>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
