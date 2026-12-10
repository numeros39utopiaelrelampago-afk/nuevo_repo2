<?php
require_once __DIR__ . '/../models/Venta.php';

function procesarCompra() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: index.php?accion=login");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $idUsuario = intval($_SESSION['id_user']);
        $datosJson = isset($_POST['carrito_datos']) ? $_POST['carrito_datos'] : '[]';
        $items     = json_decode($datosJson, true);

        if (empty($items) || !is_array($items)) {
            header("Location: index.php?accion=carrito&error=" . urlencode("El carrito está vacío"));
            exit;
        }

        try {
            // Intentamos registrar la venta (si falla stock o activo=0, salta directo al catch)
            $idVenta = registrarVentaCompleta($idUsuario, $items);

            $claveStorage = 'carrito_' . $idUsuario;
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head><meta charset='UTF-8'></head>
            <body>
                <script>
                    localStorage.removeItem('{$claveStorage}');
                    alert('¡Compra #{$idVenta} confirmada con éxito!');
                    window.location.href = 'index.php?accion=historial_pedidos&mensaje=Compra exitosa';
                </script>
            </body>
            </html>";
            exit;

        } catch (Exception $e) {
            // Captura el mensaje exacto lanzado por registrarVentaCompleta()
            header("Location: index.php?accion=carrito&error=" . urlencode($e->getMessage()));
            exit;
        }
    }

    // Si alguien intenta entrar a procesar_compra por URL (GET), lo devolvemos al carrito
    header("Location: index.php?accion=carrito");
    exit;
}


function mostrarMisPedidos() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: index.php?accion=login&error=Inicia sesión para ver tus pedidos");
        exit;
    }

    $idUser = $_SESSION['id_user'];
    $pedidos = obtenerVentasPorCliente($idUser);

    require_once __DIR__ . '/../views/tienda/mis_pedidos.php';
}

function verDetallePedidoCliente() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: index.php?accion=login");
        exit;
    }

    $idUser = $_SESSION['id_user'];
    $idVenta = isset($_GET['id']) ? intval($_GET['id']) : 0;

    $pedido = obtenerVentaClientePorId($idVenta, $idUser);

    if (!$pedido) {
        header("Location: index.php?accion=mis_pedidos");
        exit;
    }

    $items = obtenerDetalleItemsVenta($idVenta);

    require_once __DIR__ . '/../views/tienda/pedido_detalle.php';
}