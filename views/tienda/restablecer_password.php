<?php

$tituloPagina = "Nueva Contraseña";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';

$errorTexto = !empty($error) ? $error : ($_GET['error'] ?? '');
$tokenValor = $token ?? ($_GET['token'] ?? '');
?>

<div class="container my-5" style="max-width: 450px;">
    <h3 class="mb-3">Crear Nueva Contraseña</h3>
    <?php if (!empty($errorTexto)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($errorTexto); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?accion=restablecer_password">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($tokenValor); ?>">
        <div class="mb-3">
            <label class="form-label">Nueva contraseña:</label>
            <input
                type="password"
                name="pass_nueva"
                class="form-control"
                minlength="8"
                maxlength="72"
                oninvalid="this.setCustomValidity(this.value.length < 8 ? 'Ingresá al menos 8 caracteres (actualmente tenés ' + this.value.length + ').' : 'Completá este campo.')"
                oninput="this.setCustomValidity('')"
                required>
            <small class="form-text text-muted">Mínimo 8 caracteres, incluyendo al menos una letra y un número.</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña:</label>
            <input
                type="password"
                name="pass_confirmar"
                class="form-control"
                minlength="8"
                maxlength="72"
                oninvalid="this.setCustomValidity(this.value.length < 8 ? 'Ingresá al menos 8 caracteres (actualmente tenés ' + this.value.length + ').' : 'Completá este campo.')"
                oninput="this.setCustomValidity('')"
                required>
        </div>
        <button type="submit" class="btn btn-success w-100">Guardar Nueva Contraseña</button>
    </form>
</div>
<?php

include __DIR__ . '/../../includes/footer.php';

?>