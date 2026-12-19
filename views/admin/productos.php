<?php 

$tituloPagina = "Inventario";
include __DIR__ . '/../../includes/head.php';
?>

<?php require_once __DIR__ . '/../layouts/admin_nav.php'; ?>

<main class="flex-grow-1" style="max-width: 100% !important; margin: 0 !important; padding: 20px 30px;">

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row mt-3">
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card shadow-sm border p-3">
                <h4 class="mb-3">Cargar Nuevo Producto</h4>
                <form method="POST" action="index.php?accion=admin_prod_crear" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
    <div class="mb-2">
        <label class="form-label fw-bold">Nombre:</label>
        <input type="text" name="nombre" class="form-control" placeholder="Ej: forbidden droplet..." required>
    </div>
    <div class="mb-2">
        <label class="form-label fw-bold">Precio ($):</label>
        <input type="number" step="0.01" min="0.01" name="precio" class="form-control" required>
    </div>
    <div class="mb-2">
        <label class="form-label fw-bold">Stock:</label>
        <input type="number" step="1" min="0" name="stock" value="1" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="rareza" class="form-label">Rareza:</label>
        <select name="rareza" id="rareza" class="form-select" required>
            <option value="">Seleccione una rareza</option>
            <option value="common">Common</option>
            <option value="rare">Rare</option>
            <option value="super">Super</option>
            <option value="ultra">Ultra</option>
            <option value="secret">Secret</option>
            <option value="ultimate">Ultimate</option>
            <option value="ghost">Ghost</option>
            <option value="gold">Gold</option>
            <option value="platinum">Platinum</option>
            <option value="prismatic ultimate">Prismatic Ultimate</option>
            <option value="prismatic collector">Prismatic Collector</option>
            <option value="prismatic secret">Prismatic Secret</option>
            <option value="qcr">QCR</option>
            <option value="starfoil">Starfoil</option>
            <option value="shatterfoil">Shatterfoil</option>
            <option value="mosaic">Mosaic</option>
            <option value="collector">Collector</option>
            <option value="otra">Otra</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="categoria" class="form-label">Categoría:</label>
        <select name="categoria" id="categoria" class="form-select" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach ($listaCategorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción / Estado de la carta</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" 
                placeholder="Ej: Estado Near Mint (NM), edición unlimited..."></textarea>
    </div>
    <div class="mb-3">
        <label for="imagen" class="form-label">Imagen Principal:</label>
        <input class="form-control" type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp">
        <div class="mb-3">
    <label for="imagenes_extra" class="form-label">Fotos adicionales (dorso, esquinas, detalles):</label>
    <input class="form-control" type="file" id="imagenes_extra" name="imagenes_extra[]" accept="image/jpeg, image/png, image/webp" multiple>
    <small class="text-muted">Podés seleccionar varias fotos manteniendo presionada la tecla Ctrl.</small>
</div>
        <small class="text-muted">Si no elegís ninguna, usará default.jpg.</small>
    </div>
    <button type="submit" class="btn btn-primary w-100">Agregar Producto</button>
</form>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="card shadow-sm border p-3">
                <h4>Listado de Productos</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover border align-middle mt-2">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Rareza</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $p): ?>
    <tr <?php echo ($p['stock'] == 0) ? 'style="background-color: #ffebee;"' : ''; ?>>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
        <td>$<?php echo number_format($p['precio'], 2); ?></td>
        <td>
            <strong><?php echo $p['stock']; ?></strong>
            <?php if ($p['stock'] == 0): ?>
                <span class="text-danger small">(Agotado)</span>
            <?php endif; ?>
        </td>
        <td class="text-uppercase"><?php echo htmlspecialchars($p['rareza']); ?></td>
        <td><?php echo htmlspecialchars($p['categoria']); ?></td>
        
        <td>
            <?php if (!empty($p['activo']) && $p['stock'] > 0): ?>
                <span class="badge bg-success">Activo</span>
            <?php else: ?>
                <span class="badge bg-secondary">Inactivo</span>
            <?php endif; ?>
        </td>

        <td class="text-nowrap">
            <a href="index.php?accion=admin_prod_editar&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Modificar</a>  
            <form method="POST" action="index.php?accion=admin_prod_eliminar" class="d-inline" onsubmit="return confirm('¿Dar de baja este producto?');">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
    <button type="submit" class="btn btn-sm btn-danger">Baja</button>
</form>

        </td>
    </tr>
<?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPaginas > 1): ?>
                    <nav class="mt-3">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($paginaActual <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="index.php?accion=admin_productos&p=<?php echo $paginaActual - 1; ?>">« Anterior</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                                <li class="page-item <?php echo ($i === $paginaActual) ? 'active' : ''; ?>">
                                    <a class="page-link" href="index.php?accion=admin_productos&p=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo ($paginaActual >= $totalPaginas) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="index.php?accion=admin_productos&p=<?php echo $paginaActual + 1; ?>">Siguiente »</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php 
include __DIR__ . '/../../includes/footer.php'; 

?>