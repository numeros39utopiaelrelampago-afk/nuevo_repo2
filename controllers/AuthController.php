<?php
require_once __DIR__ . '/../models/Usuario.php';

function mostrarLogin() {
    $error   = isset($_GET['error']) ? $_GET['error'] : '';
    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
    require_once __DIR__ . '/../views/tienda/login.php'; 
}

function procesarLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $pass   = isset($_POST['pass']) ? trim($_POST['pass']) : '';

        if (empty($nombre) || empty($pass)) {
            header("Location: index.php?accion=login&error=" . urlencode("Completá todos los campos"));
            exit;
        }

        $usuario = obtenerUsuarioPorNombre($nombre);

        // Verificación estricta solo contra hash seguro
        if ($usuario && password_verify($pass, $usuario['pass'])) {
            // Previene ataques de Session Fixation regenerando el ID de cookie
            session_regenerate_id(true);

            $_SESSION['id_user'] = $usuario['id'];
            $_SESSION['nombre']  = $usuario['nombre'];
            $_SESSION['tipo']    = $usuario['tipo'];

            if ($usuario['tipo'] === 'admin') {
                header("Location: index.php?accion=admin_ventas");
            } else {
                header("Location: index.php?accion=carrito");
            }
            exit;
        } else {
            header("Location: index.php?accion=login&error=" . urlencode("Usuario o contraseña incorrectos"));
            exit;
        }
    }
}

function procesarRegistro() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $email  = isset($_POST['email']) ? trim($_POST['email']) : '';
        $pass   = isset($_POST['pass']) ? trim($_POST['pass']) : '';

        if (empty($nombre) || empty($email) || empty($pass)) {
            header("Location: index.php?accion=registro&error=Todos los campos son obligatorios");
            exit;
        }

        $patronEmail = '/^[a-zA-Z0-9._%+-]{3,}@[a-zA-Z]{5,}\.com$/i';
        if (!preg_match($patronEmail, $email)) {
            header("Location: index.php?accion=registro&error=" . urlencode("El email debe tener al menos 3 caracteres antes del @, un dominio de mínimo 5 letras y terminar en .com"));
            exit;
        }

        registrarUsuario($nombre, $pass, $email);
        header("Location: index.php?accion=login&mensaje=" . urlencode("Cuenta creada con éxito"));
        exit;
    }
}

function cerrarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();

    header("Location: listado.php");
    exit;
}

function verificarEsAdmin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'admin') {
        header("Location: index.php?accion=login&error=Acceso denegado. Se requieren permisos de administrador.");
        exit;
    }
}

function mostrarMiPerfil() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['id_user'])) {
        header("Location: index.php?accion=login");
        exit;
    }

    $id = $_SESSION['id_user'];
    $usuario = obtenerPerfilUsuario($id);
    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';

    require_once __DIR__ . '/../views/tienda/perfil.php';
}

function procesarGuardarPerfil() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['id_user'])) {
        header("Location: index.php?accion=login");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $id        = $_SESSION['id_user'];
        $nombre    = trim($_POST['nombre']);
        $apellido  = trim($_POST['apellido']);
        $email     = trim($_POST['email']);
        $telefono  = trim($_POST['telefono']);
        $direccion = trim($_POST['direccion']);
        $provincia = trim($_POST['provincia']);
        $ciudad    = trim($_POST['ciudad']);
        $cp        = trim($_POST['codigo_postal']);

        actualizarPerfilCompleto($id, $nombre, $apellido, $email, $telefono, $direccion, $provincia, $ciudad, $cp);
        
        $_SESSION['nombre'] = $nombre;

        header("Location: index.php?accion=mi_perfil&mensaje=Datos guardados correctamente");
        exit;
    }
}

// Genera o devuelve el token CSRF actual de la sesión
function obtenerTokenCsrf() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verifica que el token enviado por POST coincida con el de la sesión
function verificarTokenCsrf() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $tokenRecibido = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $tokenRecibido)) {
        http_response_code(403);
        die("Error de seguridad (CSRF): Petición no autorizada. Recargá la página e intentá nuevamente.");
    }
}