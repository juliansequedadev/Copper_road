<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado"><?= isset($usuario) ? 'Editar Usuario' : 'Crear Usuario' ?></h2>

<!-- BOTÓN VOLVER -->
<div style="margin-top: 20px;">
    <a href="index.php?c=empleado&a=usuarios" class="btn">⬅️ Volver</a>
</div>

<hr>

<form class="form-general" action="index.php?c=empleado&a=<?= isset($usuario) ? 'actualizarUsuario' : 'guardarUsuario' ?>" method="POST" enctype="multipart/form-data">
    
<input type="hidden" name="id" value="<?= $usuario->id ?? '' ?>">

<b>
<label>Nombre:</label>
<input type="text" name="nombre" value="<?= $usuario->nombre ?? '' ?>" required><br><br>

<label>Apellido:</label>
<input type="text" name="apellido" value="<?= $usuario->apellido ?? '' ?>" required><br><br>

<label>Email:</label>
<input type="email" name="email" value="<?= $usuario->email ?? '' ?>" required><br><br>

<label>Sexo:</label>
<select name="sexo" required>
    <option value="Masculino" <?= (isset($usuario) && $usuario->sexo=='Masculino') ? 'selected':'' ?>>Masculino</option>
    <option value="Femenino" <?= (isset($usuario) && $usuario->sexo=='Femenino') ? 'selected':'' ?>>Femenino</option>
    <option value="Otro" <?= (isset($usuario) && $usuario->sexo=='Otro') ? 'selected':'' ?>>Otro</option>
</select><br><br>

<label>Fecha de Nacimiento:</label>
<input type="date" name="fecha" value="<?= $usuario->fecha_nacimiento ?? '' ?>" required><br><br>

<label>Teléfono:</label>
<input type="text" name="telefono" value="<?= $usuario->telefono ?? '' ?>" required><br><br>

<label>Dirección:</label>
<input type="text" name="direccion" value="<?= $usuario->direccion ?? '' ?>" required><br><br>

<label>Contraseña:</label>
<input type="password" name="password" <?= isset($usuario) ? '' : 'required' ?>><br><br>

<label>Rol:</label>
<select name="rol_id" required>
    <?php if(!isset($_SESSION['user']) || $_SESSION['user']->rol_id == 1): ?>
        <option value="1" <?= (isset($usuario) && $usuario->rol_id==1) ? 'selected':'' ?>>Administrador</option>
    <?php endif; ?>
    <option value="2" <?= (isset($usuario) && $usuario->rol_id==2) ? 'selected':'' ?>>Empleado</option>
    <option value="3" <?= (isset($usuario) && $usuario->rol_id==3) ? 'selected':'' ?>>Cliente</option>
</select><br><br>

<label>Imagen de Perfil (opcional):</label>
</b>
<?php $imagenUsuario = isset($usuario->imagen) && $usuario->imagen != '' ? $usuario->imagen : 'default_user.png'; ?>
<img src="storage/uploads/users/<?= $imagenUsuario ?>" alt="Imagen de perfil" width="100" style="display:block;margin-bottom:10px;">
<input type="file" name="imagen" accept="image/*">

<div class="form-actions">
<button type="submit" class="btn">Confirmar</button>
<div>
</form>

<br><br>
<?php require 'app/views/layouts/footer.php'; ?>
