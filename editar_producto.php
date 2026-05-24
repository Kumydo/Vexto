<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$id_producto = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_producto) {
    header("Location: editar_productos.php");
    exit;
}

// Verificar que el producto pertenece al usuario
$stmt = $conexion->prepare("SELECT * FROM productos WHERE id_producto = :id_prod AND id_usuario = :id_user");
$stmt->execute([':id_prod' => $id_producto, ':id_user' => $id_usuario]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: editar_productos.php");
    exit;
}

// Obtener tallas actuales del producto
$stmt_tallas_p = $conexion->prepare("SELECT id_talla FROM talla_producto WHERE id_producto = :id");
$stmt_tallas_p->execute([':id' => $id_producto]);
$tallas_actuales = $stmt_tallas_p->fetchAll(PDO::FETCH_COLUMN);

// Obtener categorías actuales del producto
$stmt_cats_p = $conexion->prepare("SELECT id_categoria FROM categoria_producto WHERE id_producto = :id");
$stmt_cats_p->execute([':id' => $id_producto]);
$categorias_actuales = $stmt_cats_p->fetchAll(PDO::FETCH_COLUMN);

// Obtener todas las tallas y categorías para los selects
$tallas_todas = $conexion->query("SELECT id_talla, talla FROM tallas")->fetchAll(PDO::FETCH_ASSOC);
$cats_raw = $conexion->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);

// Agrupar categorías (misma lógica que anadir_producto.php)
$categorias_agrupadas = ['Ropa' => [], 'Hogar' => [], 'Tecnica' => [], 'Material' => [], 'Diseno' => [], 'Temporada' => [], 'Publico' => [], 'Herramienta' => [], 'Color' => [], 'Otros' => []];
foreach ($cats_raw as $cat) {
    $nombre = $cat['nombre'];
    $encontrado = false;
    foreach ($categorias_agrupadas as $prefijo => &$lista) {
        if ($prefijo !== 'Otros' && stripos($nombre, $prefijo . "_") === 0) {
            $cat['nombre_limpio'] = ucfirst(substr($nombre, strlen($prefijo) + 1));
            $lista[] = $cat; $encontrado = true; break;
        }
    }
    if (!$encontrado) { $cat['nombre_limpio'] = ucfirst($nombre); $categorias_agrupadas['Otros'][] = $cat; }
}
$categorias_agrupadas = array_filter($categorias_agrupadas);

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $id_tallas_nuevas = isset($_POST['id_tallas']) ? $_POST['id_tallas'] : [];
    $id_categorias_nuevas = isset($_POST['id_categorias']) ? $_POST['id_categorias'] : [];
    $descripcion = $_POST['descripcion'];

    if (empty($nombre) || empty($precio)) {
        $error = "Nombre y Precio son obligatorios.";
    } else {
        try {
            $conexion->beginTransaction();

            // 1. Actualizar tabla productos
            $stmt_upd = $conexion->prepare("UPDATE productos SET nombre = :nombre, precio = :precio, descripcion = :desc WHERE id_producto = :id");
            $stmt_upd->execute([':nombre' => $nombre, ':precio' => $precio, ':desc' => $descripcion, ':id' => $id_producto]);

            // 2. Actualizar tallas (borrar y reinsertar)
            $conexion->prepare("DELETE FROM talla_producto WHERE id_producto = :id")->execute([':id' => $id_producto]);
            $stmt_tp = $conexion->prepare("INSERT INTO talla_producto (id_talla, id_producto) VALUES (:id_talla, :id_prod)");
            foreach ($id_tallas_nuevas as $id_t) {
                $stmt_tp->execute([':id_talla' => $id_t, ':id_prod' => $id_producto]);
            }

            // 3. Actualizar categorías (borrar y reinsertar)
            $conexion->prepare("DELETE FROM categoria_producto WHERE id_producto = :id")->execute([':id' => $id_producto]);
            $stmt_cp = $conexion->prepare("INSERT INTO categoria_producto (id_categoria, id_producto) VALUES (:id_cat, :id_prod)");
            foreach ($id_categorias_nuevas as $id_c) {
                $stmt_cp->execute([':id_cat' => $id_c, ':id_prod' => $id_producto]);
            }

            // 4. Manejar nuevas imágenes (opcional, se añaden a las existentes)
            if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
                $total_archivos = count($_FILES['imagenes']['name']);
                $stmt_img = $conexion->prepare("INSERT INTO imagenes_productos (id_producto, url_imagen) VALUES (:id_prod, :url)");
                for ($i = 0; $i < $total_archivos; $i++) {
                    $nombre_img = $_FILES['imagenes']['name'][$i];
                    $tmp_img = $_FILES['imagenes']['tmp_name'][$i];
                    $ext = pathinfo($nombre_img, PATHINFO_EXTENSION);
                    $nuevo_nombre = "prod_" . $id_producto . "_upd_" . $i . "_" . time() . "." . $ext;
                    $ruta_destino = "img/productos/" . $nuevo_nombre;
                    if (move_uploaded_file($tmp_img, $ruta_destino)) {
                        $stmt_img->execute([':id_prod' => $id_producto, ':url' => $ruta_destino]);
                    }
                }
            }

            $conexion->commit();
            header("Location: editar_productos.php");
            exit;

        } catch (PDOException $e) {
            $conexion->rollBack();
            $error = "Error al actualizar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Producto - Vexto</title>
    <link rel="stylesheet" href="estilos_productos.css">
    <style>
        select[multiple] { height: 120px; }
        .instruccion-select { font-size: 0.75rem; color: #888; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="contenedor-formulario">
        <h2>Modificar el producto</h2>
        
        <?php if($error): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="editar_producto.php?id=<?php echo $id_producto; ?>" method="POST" enctype="multipart/form-data">
            <div class="grupo-campo">
                <label for="nombre">Nombre del producto</label>
                <input type="text" id="nombre" name="nombre" required maxlength="20" value="<?php echo htmlspecialchars($producto['nombre']); ?>" oninput="updateCounter('nombre', 'count-nombre', 20)">
                <div class="max-char"><span id="count-nombre"><?php echo strlen($producto['nombre']); ?></span>/20 caracteres</div>
            </div>

            <div class="grupo-campo">
                <label for="precio">Precio (€)</label>
                <input type="number" id="precio" name="precio" step="0.01" required value="<?php echo $producto['precio']; ?>">
            </div>

            <div class="grupo-campo">
                <label for="id_tallas">Tallas <span class="opcional">(Ctrl + click para varias)</span></label>
                <select id="id_tallas" name="id_tallas[]" multiple>
                    <?php foreach ($tallas_todas as $t): ?>
                        <option value="<?php echo $t['id_talla']; ?>" <?php echo in_array($t['id_talla'], $tallas_actuales) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($t['talla']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grupo-campo">
                <label for="id_categorias">Categorías <span class="opcional">(Ctrl + click para varias)</span></label>
                <select id="id_categorias" name="id_categorias[]" multiple style="height: 180px;">
                    <?php foreach ($categorias_agrupadas as $grupo => $items): ?>
                        <optgroup label="<?php echo htmlspecialchars($grupo); ?>">
                            <?php foreach ($items as $item): ?>
                                <option value="<?php echo $item['id_categoria']; ?>" <?php echo in_array($item['id_categoria'], $categorias_actuales) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($item['nombre_limpio']); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grupo-campo">
                <label for="imagenes">Añadir más imágenes <span class="opcional">(Opcional)</span></label>
                <input type="file" id="imagenes" name="imagenes[]" multiple accept="image/*">
            </div>

            <div class="grupo-campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" maxlength="200" oninput="updateCounter('descripcion', 'count-desc', 200)"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                <div class="max-char"><span id="count-desc"><?php echo strlen($producto['descripcion']); ?></span>/200 caracteres</div>
            </div>

            <div class="botones-contenedor">
                <a href="editar_productos.php" class="btn btn-cancelar">Cancelar</a>
                <button type="submit" class="btn btn-crear">Actualizar producto</button>
            </div>
        </form>
    </div>

    <script>
        function updateCounter(fieldId, countId, max) {
            const field = document.getElementById(fieldId);
            const count = document.getElementById(countId);
            count.innerText = field.value.length;
        }
    </script>
</body>
</html>
