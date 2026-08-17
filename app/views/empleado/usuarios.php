<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Usuarios</h2>

<br>

<a href="index.php?c=empleado&a=dashboard" class="btn">⬅️ Volver</a>
<a href="index.php?c=empleado&a=crearUsuario" class="btn">➕ Crear Usuario</a>

<hr>

<table class="tabla-general">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Email</th>
    <th>Rol</th>
    <th>Acciones</th>
</tr>
<?php foreach($usuarios as $u): ?>
<tr>
    <td><?= $u->id ?></td>
    <td><?= $u->nombre ?></td>
    <td><?= $u->apellido ?></td>
    <td><?= $u->email ?></td>
    <td><?= $u->rol ?></td>
    <td>
        <?php if($u->rol_id != 1): // NO permitir editar admins ?>
        <a href="index.php?c=empleado&a=editarUsuario&id=<?= $u->id ?>" class="btn">✏️ Editar</a>
        <?php else: ?>
        <span style="color:gray;">✏️ Editar</span>
        <?php endif; ?>
        <!-- NO se puede eliminar usuarios siendo empleado -->
    </td>
</tr>
<?php endforeach; ?>
</table>

<br><br>

<?php require 'app/views/layouts/footer.php'; ?>
