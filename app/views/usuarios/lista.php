<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Usuarios</h2>

<!-- BOTÓN VOLVER | BOTÓN CREAR USUARIO -->
<div style="margin-top: 20px;">
    <a href="index.php?c=admin&a=dashboard" class="btn">⬅️ Volver</a>
    <a href="index.php?c=usuario&a=crear" class="btn">➕ Crear Usuario</a>
</div>

<hr>

<table class="tabla-general">
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

    <?php if(!empty($usuarios)): ?>
        <?php foreach($usuarios as $u): ?>
            <?php
                $imagenUsuario = !empty($u->imagen)
                    ? $u->imagen
                    : 'default_user.png';
            ?>
            <tr>
                <td>
                    <img
                        src="storage/uploads/users/<?= $imagenUsuario ?>"
                        alt="Imagen del usuario"
                        width="60"
                    >
                </td>
                <td><?= $u->nombre ?></td>
                <td><?= $u->apellido ?></td>
                <td><?= $u->email ?></td>
                <td><?= $u->rol ?></td>
                <td>
                    <a href="index.php?c=usuario&a=editar&id=<?= $u->id ?>" class="btn">
                        ✏️ Editar
                    </a>
                    <a href="index.php?c=usuario&a=eliminar&id=<?= $u->id ?>"
                       class="btn"
                       onclick="return confirm('¿Eliminar este usuario?')">
                        🗑️ Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align:center;">
                No hay usuarios registrados.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>

<?php require 'app/views/layouts/footer.php'; ?>
