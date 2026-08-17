<?php require 'app/views/layouts/header.php'; ?>

<div class="catalogo-container">

    <h2 class="titulo-centrado">🗨️ Comentarios del producto</h2>

    <hr>

    <div style="margin-top:20px">

        <?php if(!empty($comentarios)): ?>
            <?php foreach($comentarios as $c): ?>

                <div class="comment-item">

                    <!-- Avatar -->
                    <img class="comment-avatar"
                         src="storage/uploads/users/<?= $c->imagen ?? 'default.png' ?>"
                         alt="Avatar">

                    <!-- Contenido -->
                    <div class="comment-body">

                        <div class="comment-header">
                            <strong>
                                <?= htmlspecialchars($c->nombre) ?>
                                <?= htmlspecialchars($c->apellido) ?>
                            </strong>
                            <span class="comment-date">
                                <?= date('d/m/Y H:i', strtotime($c->fecha)) ?>
                            </span>
                        </div>

                        <p class="comment-text">
                            <?= nl2br(htmlspecialchars($c->comentario)) ?>
                        </p>

                        <!-- Acciones SOLO del dueño -->
                        <?php if(isset($_SESSION['user']) && $_SESSION['user']->id == $c->usuario_id): ?>
                            <div class="comment-owner-actions">
                                <a href="index.php?c=comentario&a=editar&id=<?= $c->id ?>" class="btn">
                                    ✏️ Editar
                                </a>
                                <a href="index.php?c=comentario&a=eliminar&id=<?= $c->id ?>&producto=<?= $_GET['id'] ?>"
                                   onclick="return confirm('¿Eliminar comentario?')" class="btn">
                                    🗑️ Eliminar
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>

            <p style="text-align:center; color:#777; font-size:14px;">
                No hay comentarios aún. Sé el primero en comentar 😉
            </p>

        <?php endif; ?>

    </div>

    <!-- Botones inferiores -->
    <div class="form-actions">

        <a href="index.php?c=producto&a=catalogo" class="btn-secondary">
           Volver al catálogo
        </a>

        <?php if(isset($_SESSION['user'])): ?>
            <a href="index.php?c=comentario&a=crear&id=<?= $_GET['id'] ?>"
               class="btn-primary">
               Redactar comentario
            </a>
        <?php endif; ?>

    </div>

</div>

<?php require 'app/views/layouts/footer.php'; ?>
