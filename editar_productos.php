<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener los productos del usuario
$stmt = $conexion->prepare("
    SELECT p.*, 
    (SELECT url_imagen FROM imagenes_productos WHERE id_producto = p.id_producto LIMIT 1) as imagen 
    FROM productos p 
    WHERE p.id_usuario = :id_user 
    ORDER BY p.id_producto DESC");
$stmt->execute([':id_user' => $id_usuario]);
$mis_productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Productos - Vexto</title>
    <link rel="stylesheet" href="estilos_inicio.css">
    <style>
        .gestion-contenedor {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        h2 { color: #43198A; margin-bottom: 25px; text-align: center; }
        .tabla-productos {
            width: 100%;
            border-collapse: collapse;
        }
        .tabla-productos th, .tabla-productos td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .tabla-productos th { color: #43198A; font-weight: 600; }
        .img-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        .btn-accion {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: opacity 0.3s;
        }
        .btn-editar { background-color: #43198A; color: white; }
        .btn-eliminar { background-color: #f44336; color: white; margin-left: 10px; }
        .btn-accion:hover { opacity: 0.8; }
    </style>
</head>
<body class="modo-dia">
    <div class="gestion-contenedor">
        <h2>Mis Productos en Venta</h2>
        <?php if (count($mis_productos) > 0): ?>
            <table class="tabla-productos">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mis_productos as $p): ?>
                        <tr>
                            <td>
                                <img src="<?php echo $p['imagen'] ? htmlspecialchars($p['imagen']) : 'img/iconlogo.png'; ?>" class="img-mini">
                            </td>
                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                            <td><?php echo number_format($p['precio'], 2); ?> €</td>
                            <td>
                                <a href="editar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn-accion btn-editar">Editar</a>
                                <a href="eliminar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Seguro que quieres eliminar este producto?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #888;">No tienes productos publicados todavía.</p>
        <?php endif; ?>
        <div style="text-align: center; margin-top: 30px;">
            <a href="inicio.php" style="color: #43198A; text-decoration: none; font-weight: 600;">← Volver al inicio</a>
        </div>
    </div>
</body>
</html>
