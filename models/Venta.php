<?php
require_once __DIR__ . '/../config/conexion.php'; 

function registrarVentaCompleta($idUsuario, $itemsCarrito) {
    $conexion = obtenerConexion();

    if (empty($itemsCarrito) || !is_array($itemsCarrito)) {
        throw new Exception("El carrito está vacío o tiene un formato inválido.");
    }

    try {
        $conexion->beginTransaction();

        $totalGeneral = 0;
        $itemsVerificados = [];

        // Preparamos la lectura bloqueando la fila y trayendo nombre y estado activo desde la BD
        $stmt = $conexion->prepare("SELECT nombre, precio, stock, activo FROM productos WHERE id = :id FOR UPDATE");

        foreach ($itemsCarrito as $item) {
            $idProd   = isset($item['id']) ? intval($item['id']) : 0;
            $cantidad = isset($item['cantidad']) ? intval($item['cantidad']) : 0;

            if ($idProd <= 0 || $cantidad <= 0) {
                throw new Exception("Datos de producto o cantidad inválidos en el carrito.");
            }

            $stmt->execute([':id' => $idProd]);
            $prodBd = $stmt->fetch(PDO::FETCH_ASSOC);

            // 1. Verificar existencia y que no esté dado de baja (borrado lógico)
            if (!$prodBd || intval($prodBd['activo']) !== 1) {
                $nombreRef = $prodBd ? $prodBd['nombre'] : "ID #" . $idProd;
                throw new Exception("El producto '{$nombreRef}' ya no está disponible para la venta.");
            }

            // 2. Verificar stock real usando el nombre real de la base de datos
            $stockActual = intval($prodBd['stock']);
            if ($stockActual < $cantidad) {
                throw new Exception("Stock insuficiente para '{$prodBd['nombre']}'. Disponible: {$stockActual} unidad(es).");
            }

            // 3. Tomar el precio real exclusivamente desde MySQL
            $precioReal = floatval($prodBd['precio']);
            $totalGeneral += $precioReal * $cantidad;

            $itemsVerificados[] = [
                'id_prod'  => $idProd,
                'cantidad' => $cantidad,
                'precio'   => $precioReal
            ];
        }

        // Insertar cabecera de venta
        $stmtVenta = $conexion->prepare("INSERT INTO ventas (id_user, total, fecha) VALUES (:id_user, :total, NOW())");
        $stmtVenta->execute([
            ':id_user' => $idUsuario,
            ':total'   => $totalGeneral
        ]);

        $idVenta = $conexion->lastInsertId();

        // Insertar ítems con el precio verificado en servidor y descontar stock
        $stmtItem  = $conexion->prepare("INSERT INTO items (id_venta, id_prod, cantidad, precio) VALUES (:id_venta, :id_prod, :cantidad, :precio)");
        $stmtStock = $conexion->prepare("UPDATE productos SET stock = stock - :cantidad WHERE id = :id");

        foreach ($itemsVerificados as $verificado) {
            $stmtItem->execute([
                ':id_venta' => $idVenta,
                ':id_prod'  => $verificado['id_prod'],
                ':cantidad' => $verificado['cantidad'],
                ':precio'   => $verificado['precio']
            ]);

            $stmtStock->execute([
                ':cantidad' => $verificado['cantidad'],
                ':id'       => $verificado['id_prod']
            ]);
        }

        $conexion->commit();
        return $idVenta;

    } catch (Exception $e) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        // Relanzamos el error para que el controlador capture el mensaje exacto
        throw $e;
    }
}

function obtenerTodasLasVentas() {
    $conexion = obtenerConexion();
    $sql = "SELECT v.id_ventas, v.fecha, v.total, u.nombre AS cliente, u.email
            FROM ventas v
            JOIN usuarios u ON v.id_user = u.id
            ORDER BY v.id_ventas DESC";
    $stmt = $conexion->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerVentaPorId($idVenta) {
    $conexion = obtenerConexion();
    $sql = "SELECT v.id_ventas, v.fecha, v.total, u.nombre AS cliente, u.email
            FROM ventas v
            JOIN usuarios u ON v.id_user = u.id
            WHERE v.id_ventas = :id_ventas";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id_ventas' => $idVenta]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function obtenerDetalleItemsVenta($idVenta) {
    $conexion = obtenerConexion();
    $sql = "SELECT i.id_item, i.cantidad, i.precio, p.nombre AS producto
            FROM items i
            JOIN productos p ON i.id_prod = p.id
            WHERE i.id_venta = :id_venta";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id_venta' => $idVenta]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerVentasPorCliente($idUser) {
    $conexion = obtenerConexion();
    $sql = "SELECT id_ventas, fecha, total 
            FROM ventas 
            WHERE id_user = :id_user 
            ORDER BY id_ventas DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id_user' => $idUser]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerVentaClientePorId($idVenta, $idUser) {
    $conexion = obtenerConexion();
    $sql = "SELECT id_ventas, fecha, total 
            FROM ventas 
            WHERE id_ventas = :id_ventas AND id_user = :id_user 
            LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':id_ventas' => $idVenta,
        ':id_user'   => $idUser
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>