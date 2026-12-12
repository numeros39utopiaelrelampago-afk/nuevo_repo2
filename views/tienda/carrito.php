<?php 

$tituloPagina = "Mi Carrito";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';
?>

<h2>Mi Carrito de Compras</h2>

<?php if (!empty($_GET['error'])): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<table id="tabla-carrito" class="table table-striped table-hover border">
    <thead class="table-dark">
        <tr>
            <th>Producto</th>
            <th>Precio Unitario</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody id="cuerpo-tabla-carrito">
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-end">Total General:</th>
            <th colspan="2">$<span id="total-pagar">0.00</span></th>
        </tr>
    </tfoot>
</table>

<div class="mb-4">
    <button type="button" class="btn btn-secondary" onclick="vaciarCarrito()">Vaciar Carrito</button>
</div>

<hr>

<section class="mt-4">
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger" style="max-width: 500px;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['id_user'])): ?>
        <form id="form-compra" method="POST" action="index.php?accion=procesar_compra" onsubmit="return prepararEnvioCompra();">
            <input type="hidden" name="carrito_datos" id="input-carrito-datos" value="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(obtenerTokenCsrf()); ?>">
            <p>Comprador: <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></p>
            <button type="submit" class="btn btn-success btn-lg">
                Confirmar y Finalizar Compra
            </button>
        </form>
    <?php else: ?>
        <div class="alert alert-warning" style="max-width: 500px;">
            <p class="mb-2"><strong>Atención:</strong> Para poder confirmar tu compra tenés que identificarte.</p>
            <a href="index.php?accion=login" class="btn btn-primary">
                Iniciar Sesión o Crear Cuenta
            </a>
        </div>
    <?php endif; ?>
</section>

<script>
function prepararEnvioCompra() {
    var carrito = obtenerCarritoStorage();
    if (carrito.length === 0) {
        alert("El carrito está vacío.");
        return false;
    }

    var payloadSeguro = carrito.map(function(item) {
        return {
            id: item.id,
            cantidad: item.cantidad
        };
    });

    document.getElementById("input-carrito-datos").value = JSON.stringify(payloadSeguro);
    return true;
}
</script>

<?php 
include __DIR__ . '/../../includes/footer.php'; 

?>