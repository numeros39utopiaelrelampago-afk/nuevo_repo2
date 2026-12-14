<?php
// 1. Cargar configuración y constantes del entorno primero
require_once __DIR__ . '/config/config.php';

// 2. Configurar e iniciar la sesión usando la constante ENTORNO
if (session_status() === PHP_SESSION_NONE) {
    $esProduccion = (defined('ENTORNO') && ENTORNO === 'produccion');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $esProduccion, // true en HTTPS, false en localhost HTTP
        'httponly' => true,          // Bloquea acceso desde document.cookie (protección XSS)
        'samesite' => 'Lax'          // Permite volver desde Mercado Pago sin perder la sesión
    ]);

    session_start();
}


require_once 'includes/init.php';
require_once 'config/conexion.php';
require_once 'controllers/CatalogoController.php';

mostrarCatalogo();