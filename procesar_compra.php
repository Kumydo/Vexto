<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    echo "error_sesion";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_comprador = $_SESSION['id_usuario'];
    $id_vendedor = $_POST['id_vendedor'];
    $id_producto = $_POST['id_producto'];
    $precio = $_POST['precio'];
    $fecha = date("Y-m-d H:i:s"); // Fecha actual

    try {
        $conexion->beginTransaction();

        // 0. Obtener el nombre del producto para el historial
        $stmt_n = $conexion->prepare("SELECT nombre FROM productos WHERE id_producto = :id");
        $stmt_n->execute([':id' => $id_producto]);
        $nombre_producto = $stmt_n->fetchColumn();

        // 1. Insertar el registro de la compra (incluyendo el nombre)
        $stmt = $conexion->prepare("INSERT INTO compras (id_comprador, id_vendedor, id_producto, nombre_producto, precio, fecha) VALUES (:comprador, :vendedor, :producto, :nombre_p, :precio, :fecha)");
        $stmt->execute([
            ':comprador' => $id_comprador,
            ':vendedor' => $id_vendedor,
            ':producto' => $id_producto,
            ':nombre_p' => $nombre_producto,
            ':precio' => $precio,
            ':fecha' => $fecha
        ]);

        // 2. Borrar el producto de la tabla productos
        // Nota: Debido a las claves foráneas, es posible que debas borrar también de tablas relacionadas
        // como categoria_producto, talla_producto e imagenes_productos si no tienen ON DELETE CASCADE.
        
        $conexion->prepare("DELETE FROM categoria_producto WHERE id_producto = :id")->execute([':id' => $id_producto]);
        $conexion->prepare("DELETE FROM talla_producto WHERE id_producto = :id")->execute([':id' => $id_producto]);
        $conexion->prepare("DELETE FROM imagenes_productos WHERE id_producto = :id")->execute([':id' => $id_producto]);
        
        $stmt_del = $conexion->prepare("DELETE FROM productos WHERE id_producto = :id");
        $stmt_del->execute([':id' => $id_producto]);

        $conexion->commit();
        echo "success";
    } catch (PDOException $e) {
        $conexion->rollBack();
        echo $e->getMessage();
    }
}
?>