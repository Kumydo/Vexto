<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_producto = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_producto) {
    header("Location: inicio.php");
    exit;
}

// Obtener detalles del producto y del vendedor
$stmt = $conexion->prepare("
    SELECT p.*, u.username as vendedor_nombre, u.id_usuario as id_vendedor
    FROM productos p 
    JOIN usuarios u ON p.id_usuario = u.id_usuario 
    WHERE p.id_producto = :id");
$stmt->execute([':id' => $id_producto]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    header("Location: inicio.php");
    exit;
}

// Obtener la primera imagen del producto
$stmt_img = $conexion->prepare("SELECT url_imagen FROM imagenes_productos WHERE id_producto = :id LIMIT 1");
$stmt_img->execute([':id' => $id_producto]);
$imagen = $stmt_img->fetchColumn();

// Si el usuario intenta acceder a su propio producto, redirigir
if ($p['id_vendedor'] == $_SESSION['id_usuario']) {
    header("Location: inicio.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($p['nombre']); ?> - Vexto</title>
    <link rel="stylesheet" href="estilos_inicio.css">
    <style>
        .detalle-producto {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            display: flex;
            gap: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .detalle-izq { flex: 1; }
        .detalle-der { flex: 1.2; display: flex; flex-direction: column; justify-content: center; }
        .img-grande { width: 100%; border-radius: 15px; object-fit: cover; }
        .nombre-p { font-size: 2.5rem; color: #43198A; margin-bottom: 10px; }
        .precio-p { font-size: 2rem; font-weight: bold; margin-bottom: 15px; }
        .vendedor-p { font-size: 1.1rem; color: #666; margin-bottom: 30px; }
        .btn-compra {
            padding: 15px 30px;
            background: #43198A;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-compra:hover { transform: scale(1.05); }
        .btn-volver {
            margin-top: 15px;
            display: inline-block;
            color: #43198A;
            text-decoration: none;
            font-weight: 600;
        }

        /* Modal de Pago */
        .modal-pago {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }
        .modal-contenido {
            background-color: white;
            padding: 35px;
            border-radius: 20px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .modal-contenido h2 { color: #43198A; margin-bottom: 25px; }
        .input-pago {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #E1BEE7;
            border-radius: 10px;
            font-size: 1rem;
        }
        .botones-modal { display: flex; gap: 10px; }
        .btn-m { flex: 1; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; }
        .btn-m-comprar { background: #43198A; color: white; }
        .btn-m-cancelar { background: #f44336; color: white; }
    </style>
</head>
<body class="modo-dia">
    <div class="detalle-producto">
        <div class="detalle-izq">
            <img src="<?php echo $imagen ? htmlspecialchars($imagen) : 'img/iconlogo.png'; ?>" class="img-grande">
        </div>
        <div class="detalle-der">
            <h1 class="nombre-p"><?php echo htmlspecialchars($p['nombre']); ?></h1>
            <p class="precio-p"><?php echo number_format($p['precio'], 2); ?> €</p>
            <p class="vendedor-p">Vendido por: <strong><?php echo htmlspecialchars($p['vendedor_nombre']); ?></strong></p>
            
            <button class="btn-compra" onclick="abrirModal()">Comprar ahora</button>
            <a href="inicio.php" class="btn-volver">← Volver al inicio</a>
        </div>
    </div>

    <!-- Modal de Pago -->
    <div id="modalPago" class="modal-pago">
        <div class="modal-contenido">
            <h2>Detalles de Pago</h2>
            <form id="formCompra">
                <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
                <input type="hidden" name="id_vendedor" value="<?php echo $p['id_vendedor']; ?>">
                <input type="hidden" name="precio" value="<?php echo $p['precio']; ?>">
                
                <label>Número de la tarjeta</label>
                <input type="text" name="tarjeta" class="input-pago" maxlength="16" required placeholder="XXXX XXXX XXXX XXXX">
                
                <label>Fecha de caducidad</label>
                <input type="text" name="caducidad" class="input-pago" maxlength="4" required placeholder="MMYY">
                
                <label>Código de seguridad (CVV)</label>
                <input type="text" name="cvv" class="input-pago" maxlength="4" required placeholder="XXX">
                
                <div class="botones-modal">
                    <button type="button" class="btn-m btn-m-cancelar" onclick="cancelarCompra()">Cancelar Compra</button>
                    <button type="submit" class="btn-m btn-m-comprar">Comprar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() {
            document.getElementById('modalPago').style.display = 'flex';
        }

        function cancelarCompra() {
            if (confirm('¿Estás seguro de que quieres cancelar la compra?')) {
                document.getElementById('modalPago').style.display = 'none';
            }
        }

        document.getElementById('formCompra').onsubmit = function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('procesar_compra.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    alert('Compra realizada con éxito');
                    window.location.href = 'inicio.php';
                } else {
                    alert('Error al procesar la compra: ' + data);
                }
            });
        };
    </script>
</body>
</html>
