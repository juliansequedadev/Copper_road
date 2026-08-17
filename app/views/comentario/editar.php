<?php require 'app/views/layouts/header.php'; ?>

<div class="catalogo-container" style="max-width:600px">

    <h2 class="titulo-centrado">✏️ Editar comentario</h2>

    <hr>

    <form method="POST"
          action="index.php?c=comentario&a=actualizar">

        <input type="hidden" name="id" value="<?= $comentario->id ?>">
        <input type="hidden" name="producto_id" value="<?= $comentario->producto_id ?>">

        <div style="margin-top:15px">
            <textarea
                name="comentario"
                rows="5"
                required
                placeholder="Escribe tu comentario sobre aquí..."
                style="
                    width:100%;
                    padding:12px;
                    border-radius:8px;
                    border:1px solid #ccc;
                    font-size:14px;
                    resize:none;
                " ><?= htmlspecialchars($comentario->comentario) ?>
            </textarea>
        </div>
    

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Guardar cambios
            </button>

            <a href="index.php?c=comentario&a=ver&id=<?= $comentario->producto_id ?>"
               class="btn-secondary">
                Cancelar
            </a>
        </div>

    </form>

</div>

<?php require 'app/views/layouts/footer.php'; ?>
