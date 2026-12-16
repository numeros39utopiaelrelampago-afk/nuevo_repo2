<?php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../includes/mailer.php';

// ==========================================
// SECCIÓN: VENTAS Y FACTURAS
// ==========================================

function listarVentasAdmin() {
    verificarEsAdmin();
    $ventas = obtenerTodasLasVentas();
    require_once __DIR__ . '/../views/admin/ventas.php';
}

function verFacturaDetalle() {
    verificarEsAdmin();
    $idVenta = isset($_GET['id']) ? intval($_GET['id']) : 0;

    $factura = obtenerVentaPorId($idVenta);
    if (!$factura) {
        header("Location: index.php?accion=admin_ventas");
        exit;
    }

    $items = obtenerDetalleItemsVenta($idVenta);
    require_once __DIR__ . '/../views/admin/factura_detalle.php';
}

// ==========================================
// SECCIÓN: ABML CLIENTES
// ==========================================

// Listado
function listarClientesAdmin() {
    verificarEsAdmin();

    $porPagina = 10;
    $paginaActual = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;

    $totalClientes = contarTotalClientesAdmin();
    $totalPaginas  = ceil($totalClientes / $porPagina);
    if ($totalPaginas < 1) $totalPaginas = 1;

    if ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }

    $offset = ($paginaActual - 1) * $porPagina;
    $clientes = obtenerClientesPaginadosAdmin($porPagina, $offset);

    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
    $error   = isset($_GET['error']) ? $_GET['error'] : '';

    require_once __DIR__ . '/../views/admin/clientes.php';
}

// Alta
function crearClienteAdmin() {
    verificarEsAdmin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $email  = isset($_POST['email']) ? trim($_POST['email']) : '';
        $pass   = isset($_POST['pass']) ? $_POST['pass'] : '';

        if (empty($nombre) || empty($email) || empty($pass)) {
            header("Location: index.php?accion=admin_clientes&error=Todos los campos son obligatorios");
            exit;
        }

        $patronEmail = '/^[a-zA-Z0-9._%+-]{3,}@[a-zA-Z]{5,}\.com$/';
        if (!preg_match($patronEmail, $email)) {
            header("Location: index.php?accion=admin_clientes&error=El email no cumple con el formato solicitado (mínimo 3 caracteres antes del @, dominio de 5 letras y terminar en .com)");
            exit;
        }

        $resultadoPassword = validarSeguridadPassword($pass, $nombre, $email);
        if ($resultadoPassword !== true) {
            header("Location: index.php?accion=admin_clientes&error=" . urlencode($resultadoPassword));
            exit;
        }

        registrarUsuario($nombre, $pass, $email);
        header("Location: index.php?accion=admin_clientes&mensaje=Cliente agregado con éxito");
        exit;
    }
}

// Modificación
function editarClienteAdmin() {
    verificarEsAdmin();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $nombre        = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $apellido      = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
        $email         = isset($_POST['email']) ? trim($_POST['email']) : '';
        $telefono      = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $direccion     = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
        $provincia     = isset($_POST['provincia']) ? trim($_POST['provincia']) : '';
        $ciudad        = isset($_POST['ciudad']) ? trim($_POST['ciudad']) : '';
        $codigoPostal  = isset($_POST['codigo_postal']) ? trim($_POST['codigo_postal']) : '';

        if ($id <= 0 || empty($nombre) || empty($email)) {
            header("Location: index.php?accion=admin_cliente_editar&id={$id}&error=" . urlencode("Nombre y email son obligatorios"));
            exit;
        }

        actualizarCliente(
            $id,
            $nombre,
            $apellido,
            $email,
            $telefono,
            $direccion,
            $provincia,
            $ciudad,
            $codigoPostal
        );

        header("Location: index.php?accion=admin_clientes&mensaje=" . urlencode("Cliente modificado con éxito"));
        exit;
    }

    $cliente = obtenerClientePorId($id);
    if (!$cliente) {
        header("Location: index.php?accion=admin_clientes");
        exit;
    }
    require_once __DIR__ . '/../views/admin/cliente_editar.php';
}

// Baja
function borrarClienteAdmin() {
    verificarEsAdmin();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id > 0) {
        eliminarCliente($id);
    }
    header("Location: index.php?accion=admin_clientes&mensaje=Cliente eliminado");
    exit;
}



// ==========================================
// SECCIÓN: ABML PRODUCTOS
// ==========================================

// Listado
function listarProductosAdmin() {
    verificarEsAdmin();

    $porPagina = 10;
    $paginaActual = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;

    $totalProductos = contarTotalProductosAdmin();
    $totalPaginas   = ceil($totalProductos / $porPagina);
    if ($totalPaginas < 1) $totalPaginas = 1;

    if ($paginaActual > $totalPaginas) {
        $paginaActual = $totalPaginas;
    }

    $offset = ($paginaActual - 1) * $porPagina;
    $productos = obtenerProductosPaginadosAdmin($porPagina, $offset);

    $listaCategorias = obtenerCategorias();

    $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
    $error   = isset($_GET['error']) ? $_GET['error'] : '';

    require_once __DIR__ . '/../views/admin/productos.php';
}

// Alta
function crearProductoAdmin() {
    verificarEsAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $nombre      = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $precio      = isset($_POST['precio']) ? floatval($_POST['precio']) : 0.0;
        $stock       = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
        $rareza      = isset($_POST['rareza']) ? strtolower(trim($_POST['rareza'])) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        $idCategoria = isset($_POST['categoria']) ? intval($_POST['categoria']) : 0;

        $categoriasBD = obtenerCategorias();
        $idsValidos   = array_column($categoriasBD, 'id');

        if (!in_array($idCategoria, $idsValidos, false) || $idCategoria <= 0) {
            header("Location: index.php?accion=admin_productos&error=Categoría no válida");
            exit;
        }

        $rarezasValidas = [
            'common', 'rare', 'super', 'ultra', 'secret', 'ultimate', 'ghost',
            'gold', 'platinum', 'prismatic collector', 'prismatic secret', 
            'qcr', 'shatterfoil', 'collector', 'otra'
        ];

        if (!in_array($rareza, $rarezasValidas, true)) {
            header("Location: index.php?accion=admin_productos&error=Rareza no válida seleccionada");
            exit;
        }

        if (empty($nombre) || $precio <= 0 || $stock < 0) {
            header("Location: index.php?accion=admin_productos&error=Completá todos los campos obligatorios y asegurate de ingresar valores válidos");
            exit;
        }

        // Procesar imagen principal
        $nombreImagen = procesarSubidaImagen('imagen');
        if ($nombreImagen === false) {
            header("Location: index.php?accion=admin_productos&error=Error al subir la imagen. Solo se permiten formatos JPG, PNG o WEBP");
            exit;
        }

        // Se pasa $nombreImagen (puede ser 'prod_xxx.jpg' o null si no subió foto)
        $nuevoId = crearProducto($nombre, $precio, $stock, $rareza, $descripcion, $idCategoria, $nombreImagen);
            if ($nuevoId) {
                procesarSubidaImagenesExtra($nuevoId);
            }
        header("Location: index.php?accion=admin_productos&mensaje=Carta agregada con éxito");
        exit;
    }
}

function modificarProductoAdmin() {
    verificarEsAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $id          = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $nombre      = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $precio      = isset($_POST['precio']) ? floatval($_POST['precio']) : 0.0;
        $stock       = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
        $rareza      = isset($_POST['rareza']) ? strtoupper(trim($_POST['rareza'])) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        $idCategoria = isset($_POST['categoria']) ? intval($_POST['categoria']) : 0;

        if ($id <= 0) {
            header("Location: index.php?accion=admin_productos&error=ID de producto inválido");
            exit;
        }

        if (empty($nombre) || empty($rareza) || empty($idCategoria)) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=Todos los campos de texto son obligatorios");
            exit;
        }

        if ($precio <= 0) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=El precio debe ser un valor positivo mayor a 0");
            exit;
        }

        if ($stock < 0) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=El stock no puede ser un número negativo");
            exit;
        }

        $categoriasBD = obtenerCategorias();
        $idsValidos   = array_column($categoriasBD, 'id');

        if (!in_array($idCategoria, $idsValidos, false)) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=Categoría no válida");
            exit;
        }

        $rarezasValidas = [
            'COMMON', 'RARE', 'SUPER', 'ULTRA', 'SECRET', 'ULTIMATE', 'GHOST',
            'GOLD', 'PLATINUM', 'PRISMATIC COLLECTOR', 'PRISMATIC SECRET', 
            'QCR', 'SHATTERFOIL', 'COLLECTOR', 'OTRA'
        ];

        if (!in_array($rareza, $rarezasValidas, true)) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=Rareza no válida seleccionada");
            exit;
        }

        $productoActual = obtenerProductoPorIdAdmin($id);
        $imagenFinal = $productoActual['imagen'] ?? null;

        $nuevaImagen = procesarSubidaImagen('imagen');
        if ($nuevaImagen === false) {
            header("Location: index.php?accion=admin_prod_editar&id={$id}&error=Formato de imagen inválido. Usá JPG, PNG o WEBP");
            exit;
        }

        if ($nuevaImagen !== null) {
            if (!empty($imagenFinal) && $imagenFinal !== 'default.jpg') {
                $rutaVieja = __DIR__ . '/../assets/img/productos/' . $imagenFinal;
                if (file_exists($rutaVieja)) {
                    unlink($rutaVieja);
                }
            }
            $imagenFinal = $nuevaImagen;
        }

        actualizarProducto($id, $nombre, $precio, $stock, $rareza, $descripcion, $idCategoria, $imagenFinal);
        procesarSubidaImagenesExtra($id);
        header("Location: index.php?accion=admin_productos&mensaje=Producto modificado con éxito");
        exit;
    }
}

function editarProductoAdmin() {
    verificarEsAdmin();

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        header("Location: index.php?accion=admin_productos&error=ID de producto inválido");
        exit;
    }

    $producto = obtenerProductoPorIdAdmin($id);
    if (!$producto) {
        header("Location: index.php?accion=admin_productos&error=Producto no encontrado");
        exit;
    }

    $listaCategorias = obtenerCategorias();
    $imagenesExtra = obtenerImagenesProducto($id);
    $error = $_GET['error'] ?? '';

    require_once __DIR__ . '/../views/admin/producto_editar.php';
}

// Baja
function borrarProductoAdmin() {
    verificarEsAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();

        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id > 0) {
            eliminarProducto($id);
        }
        header("Location: index.php?accion=admin_productos&mensaje=" . urlencode("Producto dado de baja con éxito"));
        exit;
    }

    // Si entran por GET sin enviar el formulario, redirige al listado sin hacer nada
    header("Location: index.php?accion=admin_productos");
    exit;
}


function procesarSubidaImagen($nombreInput = 'imagen') {
    if (!isset($_FILES[$nombreInput]) || $_FILES[$nombreInput]['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // No se seleccionó ningún archivo
    }

    if ($_FILES[$nombreInput]['error'] !== UPLOAD_ERR_OK) {
        return false; // Ocurrió un error en la transferencia
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $nombreOriginal = $_FILES[$nombreInput]['name'];
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas, true)) {
        return false; // Formato no permitido
    }

    // Ruta física a assets/img/productos/ desde la carpeta controllers/
    $carpetaDestino = __DIR__ . '/../assets/img/productos/';
    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0755, true);
    }

    $nombreUnico = uniqid('prod_') . '.' . $extension;
    $rutaFinal = $carpetaDestino . $nombreUnico;

    if (move_uploaded_file($_FILES[$nombreInput]['tmp_name'], $rutaFinal)) {
        return $nombreUnico;
    }

    return false;
}

function procesarSubidaImagenesExtra($idProducto, $nombreInput = 'imagenes_extra') {
    if (!isset($_FILES[$nombreInput]) || empty($_FILES[$nombreInput]['name'][0])) {
        return;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $carpetaDestino = __DIR__ . '/../assets/img/productos/';
    $totalArchivos = count($_FILES[$nombreInput]['name']);

    for ($i = 0; $i < $totalArchivos; $i++) {
        if ($_FILES[$nombreInput]['error'][$i] === UPLOAD_ERR_OK) {
            $nombreOriginal = $_FILES[$nombreInput]['name'][$i];
            $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

            if (in_array($extension, $extensionesPermitidas, true)) {
                $nombreUnico = uniqid('prod_' . $idProducto . '_extra_') . '.' . $extension;
                $rutaFinal = $carpetaDestino . $nombreUnico;

                if (move_uploaded_file($_FILES[$nombreInput]['tmp_name'][$i], $rutaFinal)) {
                    agregarImagenProducto($idProducto, $nombreUnico);
                }
            }
        }
    }
}

function borrarImagenSecundariaAdmin() {
    verificarEsAdmin();

    $idImagen   = isset($_GET['id_img']) ? (int)$_GET['id_img'] : 0;
    $idProducto = isset($_GET['id_prod']) ? (int)$_GET['id_prod'] : 0;

    if ($idImagen > 0 && $idProducto > 0) {
        if (eliminarImagenSecundaria($idImagen)) {
            header("Location: index.php?accion=admin_prod_editar&id={$idProducto}&mensaje=Foto secundaria eliminada");
            exit;
        }
    }

    header("Location: index.php?accion=admin_prod_editar&id={$idProducto}&error=No se pudo eliminar la foto");
    exit;
}

function actualizarEstadoVentaAdmin() {
    verificarEsAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verificarTokenCsrf();
        $idVenta           = isset($_POST['id_venta']) ? intval($_POST['id_venta']) : 0;
        $nuevoEstado       = $_POST['estado'] ?? '';
        $empresaEnvio      = $_POST['empresa_envio'] ?? '';
        $codigoSeguimiento = $_POST['codigo_seguimiento'] ?? '';

        $datosPrevios = obtenerDatosCorreoVenta($idVenta);

        if ($idVenta > 0 && cambiarEstadoLogisticoVenta($idVenta, $nuevoEstado, $empresaEnvio, $codigoSeguimiento)) {
            // Si pasó a 'enviado' y antes no estaba en ese estado, notificamos al cliente
            if ($nuevoEstado === 'enviado' && $datosPrevios && $datosPrevios['estado'] !== 'enviado') {
                $transporte = !empty(trim($empresaEnvio)) ? htmlspecialchars(trim($empresaEnvio)) : 'Correo';
                $tracking   = !empty(trim($codigoSeguimiento)) ? htmlspecialchars(trim($codigoSeguimiento)) : 'Sin código asignado';

                $asunto = "¡Tu pedido #{$idVenta} fue despachado! - Store of Ragnarok";
                $cuerpo = "
                    <h2>¡Tu paquete ya está en camino, " . htmlspecialchars($datosPrevios['cliente_nombre']) . "!</h2>
                    <p>Despachamos tu pedido <strong>#{$idVenta}</strong>.</p>
                    <ul>
                        <li><strong>Empresa de envío:</strong> {$transporte}</li>
                        <li><strong>Código de seguimiento:</strong> {$tracking}</li>
                    </ul>
                    <p>Podés ver el estado actualizado en cualquier momento desde la sección <em>Mis Pedidos</em> de nuestra tienda.</p>
                ";

                enviarCorreoTransaccional($datosPrevios['cliente_email'], $datosPrevios['cliente_nombre'], $asunto, $cuerpo);
            }

            header("Location: index.php?accion=admin_ventas&mensaje=" . urlencode("Estado del pedido #{$idVenta} actualizado."));
        } else {
            header("Location: index.php?accion=admin_ventas&error=" . urlencode("No se pudo actualizar el estado."));
        }
        exit;
    }
}
