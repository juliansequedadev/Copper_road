<?php require 'app/views/layouts/header.php'; ?>

<div class="catalogo-container" style="max-width:600px">

    <h2 class="titulo-centrado">💬 Redactar comentario</h2>

    <hr>

    <form method="POST" action="index.php?c=comentario&a=guardar">

        <input type="hidden" name="producto_id" value="<?= htmlspecialchars($producto_id) ?>">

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
                "
            ></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
               Publicar
            </button>

            <a href="index.php?c=comentario&a=ver&id=<?= $producto_id ?>"
            class="btn-secondary">
               Cancelar
            </a>
        </div>
    </form>
</div>

<?php require 'app/views/layouts/footer.php'; ?>
