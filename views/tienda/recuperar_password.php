<?php

$tituloPagina = "Recuperar Contraseña";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';

$errorTexto   = !empty($error) ? $error : ($_GET['error'] ?? '');
$mensajeTexto = !empty($mensaje) ? $mensaje : ($_GET['mensaje'] ?? '');
?>
<div class="container my-5" style="max-width: 450px;">
    <h3 class="mb-3">Recuperar Contraseña</h3>
    <?php if (!empty($errorTexto)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($errorTexto); ?></div><?php endif; ?>
    <?php if (!empty($mensajeTexto)): ?><div class="alert alert-success"><?php echo htmlspecialchars($mensajeTexto); ?></div><?php endif; ?>

    <form method="POST" action="index.php?accion=recuperar_password">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
        <div class="mb-3">
            <label class="form-label">Ingresá el email de tu cuenta:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Enviar enlace de recuperación</button>
    </form>
</div>
<?php

include __DIR__ . '/../../includes/footer.php';

?>