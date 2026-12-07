<?php
require_once __DIR__ . '/../config/conexion.php';

function contarProductosConFiltro($termino = '', $categorias = [], $rarezas = []) {
    $conexion = obtenerConexion();
    $sql = "SELECT COUNT(*) as total FROM productos WHERE stock > 0";
    $parametros = [];

    if (!empty($termino)) {
        $sql .= " AND nombre LIKE :termino";
        $parametros[':termino'] = '%' . $termino . '%';
    }

    if (!empty($categorias) && is_array($categorias)) {
    $categorias = array_filter($categorias);
    if (!empty($categorias)) {
        $placeholdersCat = [];
        foreach ($categorias as $i => $catId) {
            $clave = ":cat_" . $i;
            $placeholdersCat[] = $clave;
            $parametros[$clave] = (int)$catId;
        }
        $sql .= " AND id_categoria IN (" . implode(', ', $placeholdersCat) . ")";
    }
}

    if (!empty($rarezas) && is_array($rarezas)) {
        $rarezas = array_filter($rarezas);
        if (!empty($rarezas)) {
            $placeholdersRar = [];
            foreach ($rarezas as $i => $rar) {
                $clave = ":rar_" . $i;
                $placeholdersRar[] = $clave;
                $parametros[$clave] = $rar;
            }
            $sql .= " AND rareza IN (" . implode(', ', $placeholdersRar) . ")";
        }
    }

    $stmt = $conexion->prepare($sql);
    $stmt->execute($parametros);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);
    return intval($fila['total']);
}

function buscarProductosPaginados($termino = '', $categorias = [], $rarezas = [], $limite = 20, $offset = 0) {
    $conexion = obtenerConexion();

$sql = "SELECT p.*, c.nombre AS categoria 
        FROM productos p 
        LEFT JOIN categorias c ON p.id_categoria = c.id 
        WHERE p.activo = 1 AND p.stock > 0";
    $parametros = [];

    if (!empty($termino)) {
        $sql .= " AND p.nombre LIKE :termino";
        $parametros[':termino'] = '%' . $termino . '%';
    }

    if (!empty($categorias) && is_array($categorias)) {
        $categorias = array_filter($categorias);
        if (!empty($categorias)) {
            $placeholdersCat = [];
            foreach ($categorias as $i => $catId) {
                $clave = ":cat_" . $i;
                $placeholdersCat[] = $clave;
                $parametros[$clave] = (int)$catId;
            }
            $sql .= " AND p.id_categoria IN (" . implode(', ', $placeholdersCat) . ")";
        }
    }

    if (!empty($rarezas) && is_array($rarezas)) {
        $rarezas = array_filter($rarezas);
        if (!empty($rarezas)) {
            $placeholdersRar = [];
            foreach ($rarezas as $i => $rar) {
                $clave = ":rar_" . $i;
                $placeholdersRar[] = $clave;
                $parametros[$clave] = $rar;
            }
            $sql .= " AND p.rareza IN (" . implode(', ', $placeholdersRar) . ")";
        }
    }

    $sql .= " ORDER BY p.nombre ASC LIMIT :limite OFFSET :offset";

    $stmt = $conexion->prepare($sql);

    foreach ($parametros as $clave => $valor) {
        $stmt->bindValue($clave, $valor);
    }
    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerCategorias() {
    $conexion = obtenerConexion();
    $stmt = $conexion->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerRarezas() {
    $conexion = obtenerConexion();
    $sql = "SELECT DISTINCT rareza FROM productos WHERE rareza IS NOT NULL AND rareza != '' ORDER BY rareza ASC";
    $stmt = $conexion->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerProductoPorId($id) {
    $conexion = obtenerConexion();
    
    $sql = "SELECT p.*, c.nombre AS categoria 
            FROM productos p 
            LEFT JOIN categorias c ON p.id_categoria = c.id 
            WHERE p.id = :id AND p.stock > 0 
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function obtenerProductoPorIdAdmin($id) {
    $conexion = obtenerConexion();
    
    $sql = "SELECT p.*, c.nombre AS categoria 
            FROM productos p 
            LEFT JOIN categorias c ON p.id_categoria = c.id 
            WHERE p.id = :id 
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Listado 
function obtenerTodosLosProductosAdmin() {
    $conexion = obtenerConexion();
    $sql = "SELECT id, nombre, precio, stock, rareza, descripcion, categoria FROM productos ORDER BY id DESC";
    $stmt = $conexion->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Alta 
function crearProducto($nombre, $precio, $stock, $rareza, $descripcion, $idCategoria, $imagen = null) {
    $conexion = obtenerConexion();
    
    $sql = "INSERT INTO productos (nombre, precio, stock, rareza, descripcion, imagen, id_categoria) 
            VALUES (:nombre, :precio, :stock, :rareza, :descripcion, :imagen, :id_categoria)";
            
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':nombre'       => $nombre,
        ':precio'       => $precio,
        ':stock'        => (int)$stock,
        ':rareza'       => $rareza,
        ':descripcion'  => !empty($descripcion) ? $descripcion : null,
        ':imagen'       => $imagen,
        ':id_categoria' => (int)$idCategoria
    ]);

    return $conexion->lastInsertId();
}

// Modificacion
function actualizarProducto($id, $nombre, $precio, $stock, $rareza, $descripcion, $idCategoria, $imagen = null) {
    $conexion = obtenerConexion();
    
    $sql = "UPDATE productos 
            SET nombre = :nombre, 
                precio = :precio, 
                stock = :stock, 
                rareza = :rareza, 
                descripcion = :descripcion, 
                imagen = :imagen,
                id_categoria = :id_categoria 
            WHERE id = :id";
            
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':id'           => (int)$id,
        ':nombre'       => $nombre,
        ':precio'       => $precio,
        ':stock'        => (int)$stock,
        ':rareza'       => $rareza,
        ':descripcion'  => !empty($descripcion) ? $descripcion : null,
        ':imagen'       => $imagen,
        ':id_categoria' => (int)$idCategoria
    ]);
}
// Baja 
function eliminarProducto($id) {
    $conexion = obtenerConexion();
    $sql = "UPDATE productos SET activo = 0 WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([':id' => (int)$id]);
}

function contarTotalProductosAdmin() {
    $conexion = obtenerConexion();
    $stmt = $conexion->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fila ? (int)$fila['total'] : 0;
}

function obtenerProductosPaginadosAdmin($limite = 10, $offset = 0) {
    $conexion = obtenerConexion();
    
    $sql = "SELECT p.*, c.nombre AS categoria 
            FROM productos p 
            LEFT JOIN categorias c ON p.id_categoria = c.id 
            ORDER BY p.id ASC 
            LIMIT :limite OFFSET :offset";

    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function agregarImagenProducto($idProducto, $nombreImagen) {
    $conexion = obtenerConexion();
    $sql = "INSERT INTO producto_imagenes (id_producto, imagen) VALUES (:id_producto, :imagen)";
    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        ':id_producto' => (int)$idProducto,
        ':imagen'      => $nombreImagen
    ]);
}

function obtenerImagenesProducto($idProducto) {
    $conexion = obtenerConexion();
    $sql = "SELECT * FROM producto_imagenes WHERE id_producto = :id_producto ORDER BY id ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id_producto' => (int)$idProducto]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function eliminarImagenSecundaria($idImagen) {
    $conexion = obtenerConexion();
    $stmtSelect = $conexion->prepare("SELECT imagen FROM producto_imagenes WHERE id = :id");
    $stmtSelect->execute([':id' => (int)$idImagen]);
    $fila = $stmtSelect->fetch(PDO::FETCH_ASSOC);

    if ($fila) {
        $rutaArchivo = __DIR__ . '/../assets/img/productos/' . $fila['imagen'];
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }
        $stmtDelete = $conexion->prepare("DELETE FROM producto_imagenes WHERE id = :id");
        return $stmtDelete->execute([':id' => (int)$idImagen]);
    }
    return false;
}