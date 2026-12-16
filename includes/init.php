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

function validarSeguridadPassword($password, $nombreUsuario = '', $email = '') {
    // 1. Verificar longitud mínima y máxima (72 es el límite efectivo de bcrypt)
    $longitud = mb_strlen($password, 'UTF-8');
    if ($longitud < 8) {
        return "La contraseña debe tener al menos 8 caracteres.";
    }
    if ($longitud > 72) {
        return "La contraseña no puede superar los 72 caracteres.";
    }

    // 2. Exigir al menos una letra y al menos un número
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        return "La contraseña debe incluir al menos una letra y un número.";
    }

    // 3. Bloquear contraseñas demasiado comunes o predecibles
    $clavesProhibidas = [
        '12345678', '123456789', '1234567890', 'password1', 'password123',
        'qwerty123', 'admin123', 'ragnarok1', 'ragnarok123'
    ];
    if (in_array(strtolower($password), $clavesProhibidas, true)) {
        return "Esa contraseña es demasiado común. Elegí una más segura.";
    }

    // 4. Evitar que use su propio nombre de usuario o la parte inicial de su correo
    $passLower = strtolower($password);
    if (!empty($nombreUsuario) && strlen($nombreUsuario) >= 3 && str_contains($passLower, strtolower($nombreUsuario))) {
        return "La contraseña no puede contener tu nombre de usuario.";
    }

    if (!empty($email)) {
        $prefijoEmail = strtolower(strstr($email, '@', true) ?: '');
        if (strlen($prefijoEmail) >= 3 && str_contains($passLower, $prefijoEmail)) {
            return "La contraseña no puede contener tu dirección de correo.";
        }
    }

    return true; // Contraseña válida
}
