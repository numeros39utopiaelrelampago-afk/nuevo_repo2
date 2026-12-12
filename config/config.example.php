<?php
// Cambiá a 'produccion' únicamente cuando subas los archivos al hosting
define('ENTORNO', 'local');

if (ENTORNO === 'local') {
    // --- ENTORNO LOCAL (XAMPP) ---
    define('URL_BASE', 'http://localhost/miweb');

    // Base de datos local
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'e-commerce');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    // Mercado Pago Sandbox
    define('MP_ACCESS_TOKEN', 'TEST-TU_TOKEN_DE_PRUEBA_AQUI');
    define('MP_AUTO_RETURN', false); // En localhost se desactiva para evitar error 400

    // Errores visibles para desarrollo
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // --- ENTORNO PRODUCCIÓN (HOSTING HTTPS) ---
    define('URL_BASE', 'https://tudominio.com.ar');

    // Base de datos del hosting
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'usuario_store_ragnarok');
    define('DB_USER', 'usuario_db');
    define('DB_PASS', 'CLAVE_SEGURA_MYSQL');

    // Mercado Pago Producción
    define('MP_ACCESS_TOKEN', 'APP_USR-TU_TOKEN_DE_PRODUCCION_AQUI');
    define('MP_AUTO_RETURN', true); // Con HTTPS público se activa el retorno automático

    // Ocultar errores al usuario y guardarlos en log privado
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
}

// --- CONFIGURACIÓN SMTP (CORREO TRANSACCIONAL) ---
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'correo@mail.com');
define('SMTP_PASS', '');
define('SMTP_FROM_NAME', 'Store of Ragnarok');