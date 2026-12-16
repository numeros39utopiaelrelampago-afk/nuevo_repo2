<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../includes/mercadopago.php';
require_once __DIR__ . '/../includes/mailer.php';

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
            $resultadoVenta = registrarVentaCompleta($idUsuario, $items);
            $idVenta          = $resultadoVenta['id_venta'];
            $itemsVerificados = $resultadoVenta['items'];

            $urlBase     = defined('URL_BASE') ? URL_BASE : "http://localhost/miweb";
            $preferencia = crearPreferenciaMercadoPago($idVenta, $itemsVerificados, $urlBase);

            guardarPreferenciaVenta($idVenta, $preferencia['id']);

            $claveStorage = 'carrito_' . $idUsuario;
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head><meta charset='UTF-8'></head>
            <body>
                <p>Redirigiendo a Mercado Pago...</p>
                <script>
                    localStorage.removeItem('{$claveStorage}');
                    window.location.href = '" . htmlspecialchars($preferencia['init_point'], ENT_QUOTES) . "';
                </script>
            </body>
            </html>";
            exit;

        } catch (Exception $e) {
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

/**
 * 1. Cuando el usuario regresa desde la pantalla de pago de Mercado Pago
 */
function procesarRetornoMercadoPago() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idVenta   = isset($_GET['external_reference']) ? intval($_GET['external_reference']) : 0;
    $paymentId = isset($_GET['payment_id']) ? trim($_GET['payment_id']) : '';

    if ($idVenta <= 0) {
        header("Location: index.php?accion=mis_pedidos");
        exit;
    }

    if (!empty($paymentId) && $paymentId !== 'null') {
        $pago = consultarPagoMercadoPago($paymentId);

        if ($pago && isset($pago['external_reference']) && intval($pago['external_reference']) === $idVenta) {
            if ($pago['status'] === 'approved') {
                // Consultamos antes de actualizar para evitar enviar el correo dos veces
                $datosVenta = obtenerDatosCorreoVenta($idVenta);

                if ($datosVenta && $datosVenta['estado'] !== 'pagado') {
                    actualizarEstadoPagoVenta($idVenta, 'pagado', $paymentId);

                    $asunto = "Pago confirmado - Pedido #{$idVenta} en Store of Ragnarok";
                    $cuerpo = "
                        <h2>¡Gracias por tu compra, " . htmlspecialchars($datosVenta['cliente_nombre']) . "!</h2>
                        <p>Tu pago por el pedido <strong>#{$idVenta}</strong> fue acreditado correctamente.</p>
                        <p><strong>Total abonado:</strong> $" . number_format($datosVenta['total'], 2) . "</p>
                        <p>Ya estamos preparando tus cartas y accesorios. Te avisaremos por este medio cuando despachemos el paquete.</p>
                    ";

                    enviarCorreoTransaccional($datosVenta['cliente_email'], $datosVenta['cliente_nombre'], $asunto, $cuerpo);
                } else {
                    // Si ya figuraba pagada (por ejemplo, si el webhook llegó antes), aseguramos el payment_id
                    actualizarEstadoPagoVenta($idVenta, 'pagado', $paymentId);
                }

                $_SESSION['flash_mensaje'] = "¡Pago acreditado! Tu pedido #{$idVenta} ya está confirmado.";
                header("Location: index.php?accion=mis_pedidos");
                exit;

            } elseif (in_array($pago['status'], ['rejected', 'cancelled'], true)) {
                cancelarVentaYDevolverStock($idVenta);
                $_SESSION['flash_error'] = "El pago del pedido #{$idVenta} fue rechazado y la orden fue cancelada.";
                header("Location: index.php?accion=mis_pedidos");
                exit;
            }
        }
    }

    $_SESSION['flash_mensaje'] = "Tu pedido #{$idVenta} está registrado y aguarda confirmación de pago.";
    header("Location: index.php?accion=mis_pedidos");
    exit;
}

/**
 * 2. Webhook servidor-a-servidor: Mercado Pago avisa por POST cuando cambia un pago
 */
function procesarWebhookMercadoPago() {
    $bodyCrudo = file_get_contents('php://input');
    $data      = json_decode($bodyCrudo, true);

    $tipo      = $_GET['type'] ?? ($data['type'] ?? '');
    $paymentId = $_GET['data_id'] ?? ($_GET['id'] ?? ($data['data']['id'] ?? ''));

    if ($tipo === 'payment' && !empty($paymentId)) {
        $pago = consultarPagoMercadoPago($paymentId);

        if ($pago && !empty($pago['external_reference'])) {
            $idVenta  = intval($pago['external_reference']);
            $estadoMP = $pago['status'] ?? '';

            if ($estadoMP === 'approved') {
                $datosVenta = obtenerDatosCorreoVenta($idVenta);

                if ($datosVenta && $datosVenta['estado'] !== 'pagado') {
                    actualizarEstadoPagoVenta($idVenta, 'pagado', $paymentId);

                    $asunto = "Pago confirmado - Pedido #{$idVenta} en Store of Ragnarok";
                    $cuerpo = "
                        <h2>¡Gracias por tu compra, " . htmlspecialchars($datosVenta['cliente_nombre']) . "!</h2>
                        <p>Tu pago por el pedido <strong>#{$idVenta}</strong> fue acreditado correctamente.</p>
                        <p><strong>Total abonado:</strong> $" . number_format($datosVenta['total'], 2) . "</p>
                        <p>Estoy preparando tu pedido. Te avisaré por este mail cuando lleve el paquete al correo.</p>
                    ";

                    enviarCorreoTransaccional($datosVenta['cliente_email'], $datosVenta['cliente_nombre'], $asunto, $cuerpo);
                }
            } elseif (in_array($estadoMP, ['rejected', 'cancelled'], true)) {
                cancelarVentaYDevolverStock($idVenta);
            }
        }
    }

    http_response_code(200);
    echo "OK";
    exit;
}
