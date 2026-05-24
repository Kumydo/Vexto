<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Procesar extracción de dinero
$mensaje_extraccion = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['extraer'])) {
    // 1. Obtener la cantidad total antes de resetear
    $stmt_suma = $conexion->prepare("SELECT SUM(precio) FROM compras WHERE id_vendedor = :id AND cobrado = 0");
    $stmt_suma->execute([':id' => $id_usuario]);
    $total_a_extraer = $stmt_suma->fetchColumn();

    if ($total_a_extraer > 0) {
        // 2. Marcar como cobradas todas las ventas pendientes
        $stmt_upd = $conexion->prepare("UPDATE compras SET cobrado = 1 WHERE id_vendedor = :id AND cobrado = 0");
        $stmt_upd->execute([':id' => $id_usuario]);
        
        $fecha_hoy = date("d/m/Y");
        $mensaje_extraccion = "El dinero ha sido extraído. " . number_format($total_a_extraer, 2) . " € han sido extraídos el " . $fecha_hoy;
    }
}

// Obtener ventas pendientes de cobro
$stmt_ventas = $conexion->prepare("
    SELECT c.precio, c.fecha, u.username as comprador, c.nombre_producto
    FROM compras c
    JOIN usuarios u ON c.id_comprador = u.id_usuario
    WHERE c.id_vendedor = :id AND c.cobrado = 0
    ORDER BY c.fecha DESC");
$stmt_ventas->execute([':id' => $id_usuario]);
$ventas = $stmt_ventas->fetchAll(PDO::FETCH_ASSOC);

$total_ganado = 0;
foreach ($ventas as $v) {
    $total_ganado += $v['precio'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vexto - Mis Ventas</title>
    <link rel="icon" type="image/png" href="img/vextologoredondo.png">
    <link rel="stylesheet" href="estilos_inicio.css">
    <style>
        .container-ventas { max-width: 800px; margin: 50px auto; padding: 30px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        h1 { color: #43198A; text-align: center; margin-bottom: 30px; }
        .tabla-ventas { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .tabla-ventas th, .tabla-ventas td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .total-caja { background: #F3E5F5; padding: 20px; border-radius: 15px; text-align: center; font-size: 1.5rem; font-weight: bold; color: #43198A; margin-bottom: 20px; }
        .btn-extraer { background: #43198A; color: white; border: none; padding: 15px 30px; border-radius: 10px; font-size: 1.1rem; cursor: pointer; display: block; margin: 0 auto; transition: transform 0.2s; }
        .btn-extraer:hover { transform: scale(1.05); }
        .alerta-extraccion { background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px; font-weight: 600; }
        .modal-extraccion { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 20px; width: 90%; max-width: 450px; }
    </style>
</head>
<body class="modo-dia">
    <div class="container-ventas">
        <h1>Mis Ventas (Vendidos)</h1>

        <?php if($mensaje_extraccion): ?>
            <div class="alerta-extraccion"><?php echo $mensaje_extraccion; ?></div>
        <?php endif; ?>

        <table class="tabla-ventas">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Comprado por</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($ventas)): ?>
                    <tr><td colspan="4" style="text-align: center;">No tienes ventas pendientes de cobro.</td></tr>
                <?php else: ?>
                    <?php foreach($ventas as $v): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($v['producto_nombre'] ?? 'Producto borrado'); ?></td>
                            <td><?php echo htmlspecialchars($v['comprador']); ?></td>
                            <td><?php echo number_format($v['precio'], 2); ?> €</td>
                            <td><?php echo date("d/m/Y", strtotime($v['fecha'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="total-caja">
            Total Ganado: <?php echo number_format($total_ganado, 2); ?> €
        </div>

        <?php if($total_ganado > 0): ?>
            <button class="btn-extraer" onclick="abrirModalExtraccion()">Extraer Dinero</button>
        <?php endif; ?>
        
        <a href="inicio.php" style="display: block; text-align: center; margin-top: 20px; color: #43198A; text-decoration: none; font-weight: 600;">← Volver al Inicio</a>
    </div>

    <!-- Modal Extracción -->
    <div id="modalExtraccion" class="modal-extraccion">
        <div class="modal-content">
            <h2 style="color: #43198A; margin-bottom: 20px;">Datos Bancarios</h2>
            <p style="margin-bottom: 20px; font-size: 0.9rem; color: #666;">Introduce tus datos para recibir el dinero.</p>
            <form method="POST">
                <input type="hidden" name="extraer" value="1">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nombre del Titular</label>
                <input type="text" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #E1BEE7; border-radius: 10px;">
                
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">IBAN / Número de Cuenta</label>
                <input type="text" required placeholder="ESXX XXXX XXXX XXXX XXXX" style="width: 100%; padding: 12px; margin-bottom: 20px; border: 2px solid #E1BEE7; border-radius: 10px;">
                
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="cerrarModal()" style="flex: 1; padding: 12px; border: none; border-radius: 10px; background: #eee; cursor: pointer;">Cancelar</button>
                    <button type="submit" style="flex: 1; padding: 12px; border: none; border-radius: 10px; background: #43198A; color: white; cursor: pointer; font-weight: bold;">Confirmar Extracción</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalExtraccion() {
            document.getElementById('modalExtraccion').style.display = 'flex';
        }
        function cerrarModal() {
            document.getElementById('modalExtraccion').style.display = 'none';
        }
    </script>
</body>
</html>
