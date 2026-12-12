<?php 

$tituloPagina = "Ventas";
include __DIR__ . '/../../includes/head.php';
?>

<?php require_once __DIR__ . '/../layouts/admin_nav.php'; ?>

<main class="flex-grow-1">
    <h2>Ventas Realizadas</h2>

    <?php if (!empty($_GET['mensaje'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <table class="table table-striped table-hover border align-middle">
        <thead class="table-dark">
            <tr>
                <th>N° Venta</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Total Facturado</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($ventas)): ?>
                <tr><td colspan="6" class="text-center py-3">No hay ventas registradas aún.</td></tr>
            <?php else: ?>
                <?php foreach ($ventas as $v): ?>
                    <?php $estadoActual = $v['estado'] ?? 'pendiente_pago'; ?>
                    <tr>
                        <td><strong>#<?php echo $v['id_ventas']; ?></strong></td>
                        <td><?php echo $v['fecha']; ?></td>
                        <td><?php echo htmlspecialchars($v['cliente']); ?> (<?php echo htmlspecialchars($v['email']); ?>)</td>
                        <td>$<?php echo number_format($v['total'], 2); ?></td>
                        <td>
                            <?php echo renderizarBadgeEstadoVenta($estadoActual); ?>
                            <form method="POST" action="index.php?accion=admin_venta_estado" class="d-flex flex-column gap-1 mt-1">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
    <input type="hidden" name="id_venta" value="<?php echo $v['id_ventas']; ?>">

    <div class="d-flex gap-1">
        <select name="estado" class="form-select form-select-sm" style="width: auto;">
            <option value="pendiente_pago" <?php echo ($estadoActual === 'pendiente_pago') ? 'selected' : ''; ?>>Pendiente</option>
            <option value="pagado" <?php echo ($estadoActual === 'pagado') ? 'selected' : ''; ?>>Pagado</option>
            <option value="preparando" <?php echo ($estadoActual === 'preparando') ? 'selected' : ''; ?>>Preparando</option>
            <option value="enviado" <?php echo ($estadoActual === 'enviado') ? 'selected' : ''; ?>>Enviado</option>
            <option value="cancelado" <?php echo ($estadoActual === 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-dark">Guardar</button>
    </div>

    <div class="d-flex gap-1">
        <input type="text" name="empresa_envio" class="form-control form-control-sm" 
               placeholder="Correo (ej. Andreani)" value="<?php echo htmlspecialchars($v['empresa_envio'] ?? ''); ?>">
        <input type="text" name="codigo_seguimiento" class="form-control form-control-sm" 
               placeholder="N° Seguimiento" value="<?php echo htmlspecialchars($v['codigo_seguimiento'] ?? ''); ?>">
    </div>
</form>
</td>
                        <td>
                            <a href="index.php?accion=admin_factura&id=<?php echo $v['id_ventas']; ?>" class="btn btn-sm btn-primary">
                                Ver Factura 📄
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php 
include __DIR__ . '/../../includes/footer.php'; 

?>
