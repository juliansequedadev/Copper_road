<?php require 'app/views/layouts/header.php'; ?>

<div class="catalogo-overlay">

    <div class="catalogo-container">

        <h2 class="titulo-centrado">Catálogo de Productos</h2>

        <!-- 🔍 BARRA DE BÚSQUEDA -->
        <form method="GET" action="index.php" class="search-bar">
            <input type="hidden" name="c" value="producto">
            <input type="hidden" name="a" value="catalogo">

            <!-- 🔄 Refrescar -->
            <a href="index.php?c=producto&a=catalogo"
               class="btn-icon"
               title="Refrescar">
                <img src="public/img/icon/refresh.png" alt="Refrescar">
            </a>

            <!-- 📝 Input -->
            <input type="text"
                   name="q"
                   placeholder="Buscar productos..."
                   value="<?= $_GET['q'] ?? '' ?>">

            <!-- 🎯 Filtro -->
            <select name="f">
                <?php
                $filtro = $_GET['f'] ?? 'nombre';
                $campos = ['nombre','codigo','descripcion','precio','stock'];
                foreach($campos as $c):
                ?>
                    <option value="<?= $c ?>" <?= $filtro == $c ? 'selected' : '' ?>>
                        <?= ucfirst($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- 🔎 Buscar -->
            <button type="submit" class="btn-search" title="Buscar">
                <img src="public/img/icon/search.png" alt="Buscar">
                <span>Buscar</span>
            </button>
        </form>

        <hr>

        <!-- 🧱 GRID DE PRODUCTOS -->
        <div class="grid">
        <?php if(!empty($productos)): ?>
            <?php foreach($productos as $p): ?>
                <div class="card">

                    <img src="storage/uploads/products/<?= $p->imagen ?>" alt="<?= $p->nombre ?>">

                    <h3><?= $p->nombre ?></h3>

                    <p class="product-price">
                        $<?= number_format($p->precio, 0, ',', '.') ?>
                    </p>

                    <p class="stock">Stock: <?= $p->stock ?></p>

                    <p class="rating">
                        ⭐ <span><?= number_format($p->rating, 1) ?></span>
                        (<?= $p->total_votos ?? 0 ?>)
                    </p>

                    <p class="ventas">
                        🛒 <span><?= $p->vendidos ?? 0 ?></span> vendidos
                    </p>

                    <p class="ventas">
                        💬 <span><?= $p->total_comentarios ?? 0 ?></span> comentarios
                    </p>

                    <?php if($p->vendidos > 10): ?>
                        <div class="badge-top">🔥 Más vendido</div>
                    <?php endif; ?>

                    <a class="btn" href="index.php?c=carrito&a=agregar&id=<?= $p->id ?>">
                        <img src="public/img/icon/shopping-cart.png" alt="">
                        Agregar al carrito
                    </a>


                    <!-- ⭐ CALIFICAR -->
                    <form class="rating-form"
                        method="POST"
                        action="index.php?c=calificacion&a=guardar">

                        <input type="hidden" name="producto_id" value="<?= $p->id ?>">

                        <select name="estrellas" required>
                            <option value="">Calificar</option>
                            <option value="1">⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                        </select>

                        <button type="submit" class="btn-small">
                            Enviar
                        </button>
                    </form>

                    <!-- 💬 COMENTARIOS -->
                    <div class="comment-actions">

                        <a href="index.php?c=comentario&a=crear&id=<?= $p->id ?>"
                        class="comment-btn"
                        title="Redactar un comentario">
                            <img src="public/img/icon/redacted-comment.png">
                            Redactar comentario
                        </a>

                        <a href="index.php?c=comentario&a=ver&id=<?= $p->id ?>"
                        class="comment-btn"
                        title="Ver comentarios">
                            <img src="public/img/icon/view-comment.png">
                            Ver comentarios
                        </a>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-results">No se encontraron productos.</p>
        <?php endif; ?>
        </div>

    </div>

</div>

<?php require 'app/views/layouts/footer.php'; ?>
