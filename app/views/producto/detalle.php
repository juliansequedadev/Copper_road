<h3>Calificar producto</h3>

<form method="POST" action="index.php?c=calificacion&a=guardar">
    <input type="hidden" name="producto" value="<?= $producto->id ?>">

    <label>Estrellas</label>
    <select name="estrellas" required>
        <option value="5">★★★★★</option>
        <option value="4">★★★★☆</option>
        <option value="3">★★★☆☆</option>
        <option value="2">★★☆☆☆</option>
        <option value="1">★☆☆☆☆</option>
    </select>

    <textarea name="comentario" placeholder="Comentario (opcional)"></textarea>

    <button type="submit">Enviar calificación</button>
</form>