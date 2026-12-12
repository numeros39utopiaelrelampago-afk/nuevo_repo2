<?php

require_once __DIR__ . '/config.php';

function obtenerConexion() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $conexion = new PDO($dsn, DB_USER, DB_PASS);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        error_log("Error de conexión PDO: " . $e->getMessage());
        die("Error interno al conectar con la base de datos.");
    }
}