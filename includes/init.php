<?php

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    $esProduccion = (defined('ENTORNO') && ENTORNO === 'produccion');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $esProduccion,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

function renderizarBadgeEstadoVenta($estado) {
    switch ($estado) {
        case 'pendiente_pago':
            return '<span class="badge bg-warning text-dark">Pendiente de pago</span>';
        case 'pagado':
            return '<span class="badge bg-success">Pagado</span>';
        case 'preparando':
            return '<span class="badge bg-info text-dark">Preparando pedido</span>';
        case 'enviado':
            return '<span class="badge bg-primary">Enviado</span>';
        case 'cancelado':
            return '<span class="badge bg-danger">Cancelado</span>';
        default:
            return '<span class="badge bg-secondary">' . htmlspecialchars($estado) . '</span>';
    }
}