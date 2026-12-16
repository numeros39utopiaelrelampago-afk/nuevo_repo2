<?php

$tituloPagina = "Iniciar sesión";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';

$errorTexto   = !empty($error) ? $error : ($_GET['error'] ?? '');
$mensajeTexto = !empty($mensaje) ? $mensaje : ($_GET['mensaje'] ?? '');
?>

<div style="width: 100%;">
    <?php if (!empty($errorTexto)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px;">
            <?php echo htmlspecialchars($errorTexto); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($mensajeTexto)): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px;">
            <?php echo htmlspecialchars($mensajeTexto); ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; gap: 50px; flex-wrap: wrap;">
        <div style="border: 1px solid #ccc; padding: 20px; width: 320px;">
            <h3>Iniciar Sesión</h3>
            <form method="POST" action="index.php?accion=autenticar">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
                <p>
                    <label>Usuario:</label><br>
                    <input type="text" name="nombre" required class="form-control">
                </p>
                <p>
                    <label>Contraseña:</label><br>
                    <input type="password" name="pass" required class="form-control">
                </p>
                <button type="submit" class="btn btn-primary">Ingresar</button>
                <div class="mt-2">
                    <a href="index.php?accion=recuperar_password" class="small">¿Olvidaste tu contraseña?</a>
                </div>
            </form>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px; width: 320px;">
            <h3>Crear Cuenta Nueva</h3>
            <form method="POST" action="index.php?accion=registro">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
                <p>
                    <label>Nombre de usuario:</label><br>
                    <input type="text" name="nombre" required class="form-control">
                </p>
                <p>
                    <label>Email:</label><br>
                    <input
                        type="text"
                        name="email"
                        placeholder="ejemplo@correo.com"
                        pattern="^[a-zA-Z0-9._%+-]{3,}@[a-zA-Z]{5,}\.com$"
                        title="Debe tener mínimo 3 caracteres antes del @, al menos 5 letras en el dominio y terminar exactamente en .com"
                        required
                        class="form-control">
                </p>
                <p>
                    <label>Contraseña:</label><br>
                    <input
                        type="password"
                        name="pass"
                        minlength="8"
                        maxlength="72"
                        class="form-control"
                        oninvalid="this.setCustomValidity(this.value.length < 8 ? 'Ingresá al menos 8 caracteres (actualmente tenés ' + this.value.length + ').' : 'Completá este campo.')"
                        oninput="this.setCustomValidity('')"
                        required>
                    <small class="form-text text-muted">Mínimo 8 caracteres, incluyendo al menos una letra y un número.</small>
                </p>
                <button type="submit" class="btn btn-success">Registrarse</button>
            </form>
        </div>
    </div>
</div>

<?php

include __DIR__ . '/../../includes/footer.php';

?>