<?php
session_start();
include 'bd.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$exito = "";

// Obtener tallas de la BD
$stmt_tallas = $conexion->query("SELECT id_talla, talla FROM tallas");
$tallas = $stmt_tallas->fetchAll(PDO::FETCH_ASSOC);

// Obtener categorías de la BD y agruparlas
$stmt_cats = $conexion->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC");
$categorias_raw = $stmt_cats->fetchAll(PDO::FETCH_ASSOC);

$categorias_agrupadas = [
    'Ropa' => [],
    'Hogar' => [],
    'Tecnica' => [],
    'Material' => [],
    'Diseno' => [],
    'Temporada' => [],
    'Publico' => [],
    'Herramienta' => [],
    'Color' => [],
    'Otros' => []
];

foreach ($categorias_raw as $cat) {
    $nombre = $cat['nombre'];
    $encontrado = false;
    foreach ($categorias_agrupadas as $prefijo => &$lista) {
        if ($prefijo !== 'Otros' && stripos($nombre, $prefijo . "_") === 0) {
            $cat['nombre_limpio'] = ucfirst(substr($nombre, strlen($prefijo) + 1));
            $lista[] = $cat;
            $encontrado = true;
            break;
        }
    }
    if (!$encontrado) {
        $cat['nombre_limpio'] = ucfirst($nombre);
        $categorias_agrupadas['Otros'][] = $cat;
    }
}
// Limpiar grupos vacíos
$categorias_agrupadas = array_filter($categorias_agrupadas);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $id_tallas_seleccionadas = isset($_POST['id_tallas']) ? $_POST['id_tallas'] : [];
    $id_categorias_seleccionadas = isset($_POST['id_categorias']) ? $_POST['id_categorias'] : [];
    $descripcion = $_POST['descripcion'];
    $id_usuario = $_SESSION['id_usuario'];

    if (empty($nombre) || empty($precio)) {
        $error = "Nombre y Precio son obligatorios.";
    } else {
        try {
            $conexion->beginTransaction();

            // 1. Insertar en tabla productos
            $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, id_usuario, descripcion) VALUES (:nombre, :precio, :id_usuario, :descripcion)");
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':precio', $precio);
            $stmt->bindParam(':id_usuario', $id_usuario);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->execute();

            $id_producto = $conexion->lastInsertId();

            // 2. Insertar tallas en talla_producto
            if (!empty($id_tallas_seleccionadas)) {
                $stmt_tp = $conexion->prepare("INSERT INTO talla_producto (id_talla, id_producto) VALUES (:id_talla, :id_prod)");
                foreach ($id_tallas_seleccionadas as $id_talla) {
                    $stmt_tp->execute([':id_talla' => $id_talla, ':id_prod' => $id_producto]);
                }
            }

            // 3. Insertar categorías en categoria_producto
            if (!empty($id_categorias_seleccionadas)) {
                $stmt_cp = $conexion->prepare("INSERT INTO categoria_producto (id_categoria, id_producto) VALUES (:id_cat, :id_prod)");
                foreach ($id_categorias_seleccionadas as $id_cat) {
                    $stmt_cp->execute([':id_cat' => $id_cat, ':id_prod' => $id_producto]);
                }
            }

            // 4. Manejar subida de imágenes
            if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
                $total_archivos = count($_FILES['imagenes']['name']);
                $stmt_img = $conexion->prepare("INSERT INTO imagenes_productos (id_producto, url_imagen) VALUES (:id_prod, :url)");
                
                for ($i = 0; $i < $total_archivos; $i++) {
                    $nombre_img = $_FILES['imagenes']['name'][$i];
                    $tmp_img = $_FILES['imagenes']['tmp_name'][$i];
                    $ext = pathinfo($nombre_img, PATHINFO_EXTENSION);
                    $nuevo_nombre = "prod_" . $id_producto . "_" . $i . "_" . time() . "." . $ext;
                    $ruta_destino = "img/productos/" . $nuevo_nombre;

                    if (move_uploaded_file($tmp_img, $ruta_destino)) {
                        $stmt_img->execute([':id_prod' => $id_producto, ':url' => $ruta_destino]);
                    }
                }
            }

            $conexion->commit();
            header("Location: inicio.php");
            exit;

        } catch (PDOException $e) {
            $conexion->rollBack();
            $error = "Error al guardar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Producto - Vexto</title>
    <link rel="stylesheet" href="estilos_productos.css">
    <style>
        select[multiple] {
            height: 100px;
        }
        .instruccion-select {
            font-size: 0.75rem;
            color: #888;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="contenedor-formulario">
        <h2>Añadir Nuevo Producto</h2>
        
        <?php if($error): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="anadir_producto.php" method="POST" enctype="multipart/form-data">
            <div class="grupo-campo">
                <label for="nombre">Nombre del producto</label>
                <input type="text" id="nombre" name="nombre" required maxlength="20" placeholder="Ej: Camiseta lila" oninput="updateCounter('nombre', 'count-nombre', 20)">
                <div class="max-char"><span id="count-nombre">0</span>/20 caracteres</div>
            </div>

            <div class="grupo-campo">
                <label for="precio">Precio (€)</label>
                <input type="number" id="precio" name="precio" step="0.01" required placeholder="0.00">
            </div>

            <div class="grupo-campo">
                <label for="id_tallas">Tallas <span class="opcional">(Opcional - Ctrl + click para varias)</span></label>
                <select id="id_tallas" name="id_tallas[]" multiple>
                    <?php foreach ($tallas as $t): ?>
                        <option value="<?php echo $t['id_talla']; ?>"><?php echo htmlspecialchars($t['talla']); ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="instruccion-select">Manten presionado Ctrl (o Cmd) para seleccionar varias tallas.</div>
            </div>

            <div class="grupo-campo">
                <label for="id_categorias">Categorías <span class="opcional">(Opcional - Ctrl + click para varias)</span></label>
                <select id="id_categorias" name="id_categorias[]" multiple style="height: 200px;">
                    <?php foreach ($categorias_agrupadas as $grupo => $items): ?>
                        <optgroup label="<?php echo htmlspecialchars($grupo); ?>">
                            <?php foreach ($items as $item): ?>
                                <option value="<?php echo $item['id_categoria']; ?>">
                                    <?php echo htmlspecialchars($item['nombre_limpio']); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
                <div class="instruccion-select">Las categorías ayudan a que los usuarios encuentren tu producto más rápido.</div>
            </div>

            <div class="grupo-campo">
                <label for="imagenes">Imágenes del producto</label>
                <input type="file" id="imagenes" name="imagenes[]" multiple accept="image/*">
            </div>

            <div class="grupo-campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" maxlength="200" placeholder="Describe tu producto..." oninput="updateCounter('descripcion', 'count-desc', 200)"></textarea>
                <div class="max-char"><span id="count-desc">0</span>/200 caracteres</div>
            </div>

            <div class="botones-contenedor">
                <a href="inicio.php" class="btn btn-cancelar">Cancelar</a>
                <button type="submit" class="btn btn-crear">Crear producto</button>
            </div>
        </form>
    </div>

    <script>
        function updateCounter(fieldId, countId, max) {
            const field = document.getElementById(fieldId);
            const count = document.getElementById(countId);
            count.innerText = field.value.length;
        }
        
        // Inicializar contadores
        window.onload = function() {
            updateCounter('nombre', 'count-nombre', 20);
            updateCounter('descripcion', 'count-desc', 200);
        };
    </script>
</body>
</html>
