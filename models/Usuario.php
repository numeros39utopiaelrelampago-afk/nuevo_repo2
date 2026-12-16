<?php
require_once __DIR__ . '/../config/conexion.php';

function obtenerUsuarioPorNombre($nombre) {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, pass, email, tipo FROM usuarios WHERE nombre = :nombre LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':nombre' => $nombre]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function registrarUsuario($nombre, $pass, $email) {
    $conexion = obtenerConexion();

    $sqlCheck = "SELECT id FROM usuarios WHERE nombre = :nombre OR email = :email LIMIT 1";
    $check = $conexion->prepare($sqlCheck);
    $check->execute([':nombre' => $nombre]);
    if ($check->fetch()) {
        return false; 
    }

    $passHash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, pass, email, tipo) VALUES (:nombre, :pass, :email, 'cliente')";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':nombre' => $nombre,
        ':pass'   => $passHash,
        ':email'  => $email
    ]);
}

function obtenerTodosLosClientes() {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, email, tipo FROM usuarios WHERE tipo = 'cliente' ORDER BY id DESC";
    $stmt = $conexion->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerClientePorId($id) {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, email, tipo FROM usuarios WHERE id = :id AND tipo = 'cliente'";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function actualizarCliente($id, $nombre, $apellido, $email, $telefono, $direccion, $provincia, $ciudad, $codigoPostal) {
    $pdo = obtenerConexion();
    $sql = "UPDATE usuarios
            SET nombre = :nombre,
                apellido = :apellido,
                email = :email,
                telefono = :telefono,
                direccion = :direccion,
                provincia = :provincia,
                ciudad = :ciudad,
                codigo_postal = :codigo_postal
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id'            => $id,
        ':nombre'        => $nombre,
        ':apellido'      => $apellido,
        ':email'         => $email,
        ':telefono'      => $telefono,
        ':direccion'     => $direccion,
        ':provincia'     => $provincia,
        ':ciudad'        => $ciudad,
        ':codigo_postal' => $codigoPostal
    ]);
}

function eliminarCliente($id) {
    $conexion = obtenerConexion();
    $sql = "DELETE FROM usuarios WHERE id = :id AND tipo = 'cliente'";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([':id' => $id]);
}

function obtenerPerfilUsuario($id) {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, apellido, email, telefono, direccion, provincia, ciudad, codigo_postal 
            FROM usuarios WHERE id = :id LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function actualizarPerfilCompleto($id, $nombre, $apellido, $email, $telefono, $direccion, $provincia, $ciudad, $cp) {
    $conexion = obtenerConexion();
    $sql = "UPDATE usuarios SET 
                nombre = :nombre,
                apellido = :apellido,
                email = :email,
                telefono = :telefono,
                direccion = :direccion,
                provincia = :provincia,
                ciudad = :ciudad,
                codigo_postal = :cp
            WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':nombre'    => $nombre,
        ':apellido'  => $apellido,
        ':email'     => $email,
        ':telefono'  => $telefono,
        ':direccion' => $direccion,
        ':provincia' => $provincia,
        ':ciudad'    => $ciudad,
        ':cp'        => $cp,
        ':id'        => $id
    ]);
}

function contarTotalClientesAdmin() {
    $conexion = obtenerConexion();
    $stmt = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);
    return intval($fila['total']);
}

function obtenerClientesPaginadosAdmin($limite = 10, $offset = 0) {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, email FROM usuarios ORDER BY id DESC LIMIT :limite OFFSET :offset";
    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Busca usuario por email y guarda un token con validez de 1 hora
function generarTokenRecuperacion($email) {
    $conexion = obtenerConexion();

    $stmt = $conexion->prepare("SELECT id, nombre FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        return false;
    }

    $token  = bin2hex(random_bytes(32)); // 64 caracteres hexadecimales
    $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $update = $conexion->prepare("UPDATE usuarios SET token_recuperacion = :token, token_expira = :expira WHERE id = :id");
    $update->execute([
        ':token'  => $token,
        ':expira' => $expira,
        ':id'     => $usuario['id']
    ]);

    return [
        'nombre' => $usuario['nombre'],
        'token'  => $token
    ];
}

// Verifica que el token exista y no esté vencido
function validarTokenRecuperacion($token) {
    if (empty($token)) return false;

    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre FROM usuarios 
            WHERE token_recuperacion = :token 
              AND token_expira > NOW() 
            LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':token' => $token]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Actualiza la contraseña con hash e invalida el token
function restablecerPasswordConToken($token, $nuevaPass) {
    $usuario = validarTokenRecuperacion($token);
    if (!$usuario) {
        return false;
    }

    $conexion = obtenerConexion();
    $passHash = password_hash($nuevaPass, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios 
            SET pass = :pass, token_recuperacion = NULL, token_expira = NULL 
            WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':pass' => $passHash,
        ':id'   => $usuario['id']
    ]);
}
