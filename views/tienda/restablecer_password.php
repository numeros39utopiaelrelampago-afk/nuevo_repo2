<?php 

$tituloPagina = "Nueva Contraseña";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';
?>
<div class="container my-5" style="max-width: 450px;">
    <h3 class="mb-3">Crear Nueva Contraseña</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="POST" action="index.php?accion=restablecer_password">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <div class="mb-3">
            <label class="form-label">Nueva contraseña (mínimo 6 caracteres):</label>
            <input type="password" name="pass_nueva" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña:</label>
            <input type="password" name="pass_confirmar" class="form-control" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Guardar Nueva Contraseña</button>
    </form>
</div>
<?php 
include __DIR__ . '/../../includes/footer.php';

?>
