<?php require 'app/views/layouts/header.php'; ?>

<h2 class="titulo-centrado">Gestión de Usuarios</h2>

<br>

<!-- BOTÓN VOLVER | BOTÓN CREAR NUEVO USUARIO -->
<a href="index.php?c=empleado&a=dashboard" class="btn">⬅️ Volver</a>
<a href="index.php?c=empleado&a=crearUsuario" class="btn">➕ Crear Usuario</a>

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
                <?php $imagenUsuario = !empty($u->imagen) ? $u->imagen : 'default_user.png'; ?>
                <tr>
                    <td><img src="storage/uploads/users/<?= $imagenUsuario ?>" alt="Imagen" width="60"></td>
                    <td><?= $u->nombre ?></td>
                    <td><?= $u->apellido ?></td>
                    <td><?= $u->email ?></td>
                    <td><?= $u->rol ?></td>
                    <td>
                        <?php
                        // Botones unificados con clase btn / btn-disabled
                        if($u->rol_id == 1):
                        ?>
                            <button class="btn btn-disabled" onclick="alert('Los empleados no tienen permisos para modificar los datos de los administradores')">
                                ✏️ Editar
                            </button>
                        <?php else: ?>
                            <a href="index.php?c=empleado&a=editarUsuario&id=<?= $u->id ?>" class="btn">
                                ✏️ Editar
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">No hay usuarios registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br /><br />

<?php require 'app/views/layouts/footer.php'; ?>
