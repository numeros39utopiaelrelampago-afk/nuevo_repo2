<?php 

$tituloPagina = "Modificar producto";
include __DIR__ . '/../../includes/head.php';
?>

    <?php require_once __DIR__ . '/../layouts/admin_nav.php'; ?>

    <main>
        <h2>Modificar Producto #<?php echo $producto['id']; ?></h2>

        <?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 500px;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>
        
    <form method="POST" action="index.php?accion=admin_prod_editar&id=<?php echo $producto['id']; ?>" enctype="multipart/form-data" style="max-width: 500px;">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
    
            <p>
                <label>Nombre:</label><br>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required style="width: 100%;">
            </p>

            <p>
                <label>Precio ($):</label><br>
                    <input type="number" 
                    name="precio" 
                    step="0.01" 
                    min="0.01" 
                    value="<?php echo htmlspecialchars($producto['precio']); ?>" 
                    required 
                    style="width: 100%;">
                <small class="text-muted">Debe ser mayor a $0.00</small>
            </p>

            <p>
                <label>Stock:</label><br>
                    <input type="number" 
                    name="stock" 
                    step="1" 
                    min="0" 
                    value="<?php echo htmlspecialchars($producto['stock']); ?>" 
                    required 
                    style="width: 100%;">
                <small class="text-muted">No puede ser negativo (0 = agotado)</small>
            </p>

            <p>
                <label for="rareza" class="form-label">Rareza:</label>
    <select name="rareza" id="rareza" class="form-select" required>
        <option value="">Seleccione una rareza</option>
        <?php 
        $listaRarezasOpciones = [
            'common', 'rare', 'super', 'ultra', 'secret', 'ultimate', 'ghost', 
            
            'gold', 'platinum', 'prismatic collector', 'prismatic ultimate', 'prismatic secret rare', 
            'QCR', 'starfoil', 'mosaic', 'shatterfoil', 'collector', 'otra'
        ];
        foreach ($listaRarezasOpciones as $r): 
        ?>
            <option value="<?php echo strtolower($r); ?>" <?php echo (strtoupper($producto['rareza']) === $r) ? 'selected' : ''; ?>>
    <?php echo ucwords(strtolower($r)); ?>
</option>
        <?php endforeach; ?>
    </select>
            </p>
            <p>
                <label for="categoria" class="form-label">Categoría:</label>
                <select name="categoria" id="categoria" class="form-select" required>
                    <option value="">Seleccione una categoría</option>
                    <?php foreach ($listaCategorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                            <?php echo ($cat['id'] == $producto['id_categoria']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="3" 
                placeholder="Estado de la carta, edición, detalles..."><?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen Principal:</label>
                <?php if (!empty($producto['imagen'])): ?>
                    <div class="mb-2">
                        <img src="assets/img/productos/<?php echo htmlspecialchars($producto['imagen']); ?>" 
                             alt="Imagen actual" 
                             class="img-thumbnail" 
                             style="max-height: 120px;">
                        <small class="d-block text-muted">Si no seleccionás una nueva, se mantiene la actual.</small>
                    </div>
                <?php endif; ?>
                <input class="form-control" type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp">
            </div>

            <div class="mb-3">
                <label for="imagenes_extra" class="form-label">Fotos adicionales (dorso, esquinas, detalles):</label>
                <input class="form-control" type="file" id="imagenes_extra" name="imagenes_extra[]" accept="image/jpeg, image/png, image/webp" multiple>
                <small class="text-muted">Podés seleccionar varias fotos manteniendo presionada la tecla Ctrl.</small>

                <?php if (!empty($imagenesExtra)): ?>
                    <div class="mt-3">
                        <label class="form-label d-block">Fotos adicionales actuales:</label>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach ($imagenesExtra as $img): ?>
                                <?php $rutaExtra = "assets/img/productos/" . htmlspecialchars($img['imagen']); ?>
                                <div class="border rounded p-2 text-center bg-light" style="width: 110px;">
                                    <?php if (file_exists($rutaExtra)): ?>
                                        <img src="<?php echo $rutaExtra; ?>" 
                                             alt="Foto extra" 
                                             class="img-thumbnail mb-2" 
                                             style="width: 85px; height: 85px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="text-muted small py-3">Sin archivo</div>
                                    <?php endif; ?>

                                    <a href="index.php?accion=admin_prod_borrar_img&id_img=<?php echo (int)$img['id']; ?>&id_prod=<?php echo (int)$producto['id']; ?>" 
                                       class="btn btn-sm btn-danger w-100 py-0"
                                       onclick="return confirm('¿Eliminar esta foto de la galería?');">
                                        Borrar
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="index.php?accion=admin_productos" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </main>

<?php 
include __DIR__ . '/../../includes/footer.php'; 

?>