<?php
$tituloPagina = "Modificar cliente";
include __DIR__ . '/../../includes/head.php';
?>

<main class="container my-4">
    <?php require_once __DIR__ . '/../layouts/admin_nav.php'; ?>

    <h2>Modificar Cliente #<?php echo htmlspecialchars((string)$cliente['id']); ?></h2>

    <form method="POST" action="index.php?accion=admin_cliente_editar&id=<?php echo (int)$cliente['id']; ?>">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" id="apellido" name="apellido" class="form-control" value="<?php echo htmlspecialchars($cliente['apellido'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($cliente['email'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" id="telefono" name="telefono" class="form-control" value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección de envío</label>
            <input type="text" id="direccion" name="direccion" class="form-control" value="<?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="provincia" class="form-label">Provincia</label>
            <input type="text" id="provincia" name="provincia" class="form-control" value="<?php echo htmlspecialchars($cliente['provincia'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad / Localidad</label>
            <input type="text" id="ciudad" name="ciudad" class="form-control" value="<?php echo htmlspecialchars($cliente['ciudad'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="codigo_postal" class="form-label">Código Postal</label>
            <input type="text" id="codigo_postal" name="codigo_postal" class="form-control" value="<?php echo htmlspecialchars($cliente['codigo_postal'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="index.php?accion=admin_clientes" class="btn btn-secondary">Cancelar</a>
    </form>
</main>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
