<?php
session_start();
include 'bd.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Obtener datos del usuario
$id_usuario = $_SESSION['id_usuario'];
$stmt = $conexion->prepare("SELECT nombre, username, id_rango, foto_perfil FROM usuarios WHERE id_usuario = :id");
$stmt->bindParam(':id', $id_usuario);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar si el usuario tiene productos para mostrar "Editar productos"
$stmt_contar = $conexion->prepare("SELECT COUNT(*) FROM productos WHERE id_usuario = :id");
$stmt_contar->execute([':id' => $id_usuario]);
$tiene_productos = $stmt_contar->fetchColumn() > 0;

// Manejo de filtro de categorías y búsqueda
$filtro_categoria = isset($_GET['categoria']) ? $_GET['categoria'] : null;
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : null;

// Obtener categorías de la base de datos y agruparlas
$stmt_cat = $conexion->prepare("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC");
$stmt_cat->execute();
$categorias_raw = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);

$categorias_agrupadas = [
    'Ropa' => [], 'Hogar' => [], 'Tecnica' => [], 'Material' => [], 
    'Diseno' => [], 'Temporada' => [], 'Publico' => [], 'Herramienta' => [], 
    'Color' => [], 'Otros' => []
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
$categorias_agrupadas = array_filter($categorias_agrupadas);

// Obtener productos (con o sin filtro)
$sql_productos = "
    SELECT p.*, u.id_rango, u.es_vip, 
    (SELECT url_imagen FROM imagenes_productos WHERE id_producto = p.id_producto LIMIT 1) as imagen 
    FROM productos p 
    JOIN usuarios u ON p.id_usuario = u.id_usuario ";

if ($filtro_categoria) {
    $sql_productos .= " JOIN categoria_producto cp ON p.id_producto = cp.id_producto ";
}

$condiciones = [];
$parametros = [];

if ($filtro_categoria) {
    $condiciones[] = "cp.id_categoria = :id_cat";
    $parametros[':id_cat'] = $filtro_categoria;
}

if ($busqueda) {
    $condiciones[] = "p.nombre LIKE :busqueda";
    $parametros[':busqueda'] = "%" . $busqueda . "%";
}

if (!empty($condiciones)) {
    $sql_productos .= " WHERE " . implode(" AND ", $condiciones);
}

$sql_productos .= " ORDER BY p.id_producto DESC";

$stmt_prod = $conexion->prepare($sql_productos);
foreach ($parametros as $key => $val) {
    $stmt_prod->bindValue($key, $val);
}
$stmt_prod->execute();
$productos = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

// Función para obtener categorías de un producto específico
function getCategoriasProducto($conexion, $id_producto) {
    $stmt = $conexion->prepare("
        SELECT c.nombre 
        FROM categorias c 
        JOIN categoria_producto cp ON c.id_categoria = cp.id_categoria 
        WHERE cp.id_producto = :id_prod");
    $stmt->execute([':id_prod' => $id_producto]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Limpiar prefijos de categoría para mostrar en la tarjeta
function limpiarNombreCategoria($nombre) {
    $prefijos = ['Ropa_', 'Hogar_', 'Tecnica_', 'Material_', 'Diseno_', 'Temporada_', 'Publico_', 'Herramienta_', 'Color_'];
    foreach ($prefijos as $prefijo) {
        if (stripos($nombre, $prefijo) === 0) {
            return ucfirst(substr($nombre, strlen($prefijo)));
        }
    }
    return ucfirst($nombre);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vexto - Inicio</title>
    <link rel="icon" type="image/png" href="img/vextologoredondo.png">
    <link rel="stylesheet" href="estilos_inicio.css">
    <style>
        .sidebar-grupo {
            padding: 10px 25px 5px 25px;
            font-size: 0.8rem;
            color: #888;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .btn-limpiar {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 15px;
            background-color: #f44336;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .producto-categorias-lista {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 8px;
            list-style: none;
            padding: 0;
        }
        .cat-tag {
            background-color: #E1BEE7;
            color: #43198A;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
        }
    </style>
</head>
<body class="modo-dia">
    <nav class="navbar">
        <div class="nav-izq">
            <img src="img/vextologoredondo.png" alt="Vexto Logo" class="nav-logo">
        </div>
        <div class="nav-der">
            <div class="perfil-columna">
                <div class="usuario-info">
                    <img src="<?php echo $usuario['foto_perfil'] ? htmlspecialchars($usuario['foto_perfil']) : 'img/iconlogo.png'; ?>" alt="User Icon" class="user-icon profile-pic-nav">
                    <span class="username"><?php echo htmlspecialchars($usuario['username']); ?></span>
                    
                    <div class="menu-desplegable">
                        <button class="btn-desplegar" onclick="toggleMenu()">▼</button>
                        <div id="opciones-menu" class="contenido-desplegable">
                            <a href="editar_usuario.php">Editar usuario</a>
                            <?php if ($tiene_productos): ?>
                                <a href="vendidos.php">Vendidos</a>
                                <a href="editar_productos.php" target="_blank">Editar productos</a>
                            <?php endif; ?>
                            <?php if ($usuario['id_rango'] == 2): ?>
                                <a href="modo_admin.php" target="_blank">Modo admin</a>
                            <?php endif; ?>
                            <a href="logout.php" class="logout-btn">Cerrar sesión</a>
                        </div>
                    </div>
                </div>
                <div class="selector-tema">
                    <button id="btn-tema" onclick="toggleTema()">Día</button>
                </div>
            </div>
        </div>
    </nav>

    <?php if ($usuario['id_rango'] != 2): ?>
        <div class="banner-vip">
            <div class="banner-vip-texto">
                <span class="emoji-vip">💎</span> 
                <strong>¡Hazte VIP ahora!</strong> Disfruta de beneficios exclusivos por solo <strong>15€ al mes.</strong>
            </div>
            <button class="btn-comprar-vip" onclick="abrirModalVIP()">Comprar VIP</button>
        </div>
    <?php endif; ?>

    <main class="contenido-principal">
        <div class="main-wrapper">
            <!-- Menú Lateral de Categorías -->
            <div id="sidebar-cats" class="sidebar-categorias">
                <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                <?php foreach ($categorias_agrupadas as $grupo => $items): ?>
                    <div class="sidebar-grupo"><?php echo $grupo; ?></div>
                    <?php foreach ($items as $cat): ?>
                        <a href="inicio.php?categoria=<?php echo $cat['id_categoria']; ?>">
                            <?php echo htmlspecialchars($cat['nombre_limpio']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>

            <div class="top-bar">
                <div class="top-bar-izq">
                    <button class="btn-categorias" onclick="openNav()">☰ Categorías</button>
                </div>
                <div class="top-bar-der">
                    <form action="inicio.php" method="GET" class="search-container">
                        <input type="text" name="buscar" class="search-input" placeholder="Buscar productos..." value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>">
                    </form>
                </div>
            </div>

            <?php if ($filtro_categoria): ?>
                <a href="inicio.php" class="btn-limpiar">✕ Limpiar categorías</a>
            <?php endif; ?>

            <div class="grid-productos">
                <!-- Tarjeta Añadir Producto -->
                <a href="anadir_producto.php" target="_blank" class="card-anadir">
                    <div class="anadir-icono">+</div>
                    <div class="anadir-texto" style="padding: 0 15px;">Añadir un producto</div>
                </a>
                
                <!-- Listado de Productos -->
                <?php foreach ($productos as $p): 
                    $cats_prod = getCategoriasProducto($conexion, $p['id_producto']);
                    $es_propio = ($p['id_usuario'] == $id_usuario);
                ?>
                    <a href="<?php echo $es_propio ? 'javascript:void(0)' : 'producto.php?id=' . $p['id_producto']; ?>" 
                       class="card-producto <?php echo $es_propio ? 'propio' : ''; ?>"
                       <?php if($es_propio) echo 'onclick="alert(\'No puedes comprar tu propio producto\'); return false;"'; ?>>
                        <div class="producto-img-contenedor">
                            <?php if ($p['imagen']): ?>
                                <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                            <?php else: ?>
                                <div class="no-imagen">Sin imagen</div>
                            <?php endif; ?>
                        </div>
                        <div class="producto-info">
                            <div class="user-badges">
                                <?php if ($p['id_rango'] == 2): ?>
                                    <span class="badge-estrella" title="Vendedor Destacado">⭐</span>
                                <?php endif; ?>
                                <?php if ($p['es_vip'] == 1): ?>
                                    <span class="badge-vip" title="Usuario VIP">💎</span>
                                <?php endif; ?>
                            </div>
                            <div class="producto-detalles">
                                <h3 class="producto-nombre"><?php echo htmlspecialchars($p['nombre']); ?></h3>
                                <p class="producto-precio"><?php echo number_format($p['precio'], 2); ?> €</p>
                                
                                <ul class="producto-categorias-lista">
                                    <?php foreach ($cats_prod as $cp_nombre): ?>
                                        <li class="cat-tag"><?php echo htmlspecialchars(limpiarNombreCategoria($cp_nombre)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-seccion">
            <h3>Contactos</h3>
            <p>vexto@vexto.com | 666777888</p>
        </div>
        <div class="footer-seccion">
            <h3>Política de seguridad</h3>
            <p>Términos de seguridad: En Vexto protegemos tus datos personales con los más altos estándares. No compartimos tu información con terceros sin tu consentimiento expreso.</p>
            <p>Nuestra plataforma utiliza encriptación de extremo a extremo para garantizar que tus transacciones y comunicaciones sean siempre privadas y seguras.</p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById("opciones-menu").classList.toggle("show");
        }

        function toggleTema() {
            const body = document.body;
            const btn = document.getElementById("btn-tema");
            
            if (body.classList.contains("modo-dia")) {
                body.classList.remove("modo-dia");
                body.classList.add("modo-noche");
                btn.innerText = "Noche";
            } else {
                body.classList.remove("modo-noche");
                body.classList.add("modo-dia");
                btn.innerText = "Día";
            }
        }

        function openNav() {
            document.getElementById("sidebar-cats").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("sidebar-cats").style.width = "0";
        }

        // Cerrar el menú si se hace clic fuera de él
        window.onclick = function(event) {
            if (!event.target.matches('.btn-desplegar')) {
                var dropdowns = document.getElementsByClassName("contenido-desplegable");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        function abrirModalVIP() {
            document.getElementById('modalBeneficiosVIP').style.display = 'flex';
        }

        function cerrarModalBeneficios() {
            document.getElementById('modalBeneficiosVIP').style.display = 'none';
        }

        function continuarAPagoVIP() {
            document.getElementById('modalBeneficiosVIP').style.display = 'none';
            document.getElementById('modalPagoVIP').style.display = 'flex';
        }

        function cancelarCompraVIP() {
            if (confirm('¿Estás seguro de que quieres cancelar el proceso de VIP?')) {
                document.getElementById('modalPagoVIP').style.display = 'none';
            }
        }

        function procesarPagoVIP(e) {
            e.preventDefault();
            // Aquí iría la lógica AJAX para actualizar el usuario a VIP en la BD
            fetch('procesar_vip.php', {
                method: 'POST'
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    alert('¡Felicidades! Ahora eres usuario VIP 💎');
                    window.location.reload();
                } else {
                    alert('Error al procesar el pago VIP.');
                }
            });
        }
    </script>

    <!-- Modal Beneficios VIP -->
    <div id="modalBeneficiosVIP" class="modal-pago" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); justify-content: center; align-items: center;">
        <div class="modal-contenido" style="background-color: white; padding: 35px; border-radius: 20px; width: 90%; max-width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <h2 style="color: #43198A; margin-bottom: 20px; text-align: center; font-size: 2rem;">Adquirir VIP</h2>
            <div style="margin-bottom: 25px;">
                <p style="font-weight: bold; color: #43198A; margin-bottom: 10px;">Beneficios exclusivos:</p>
                <ul style="list-style: none; padding-left: 0;">
                    <li style="margin-bottom: 8px;">🚀 <strong>Transporte Prioritario:</strong> Recibe tus productos mucho más rápido.</li>
                    <li style="margin-bottom: 8px;">📦 <strong>Envíos Gratis:</strong> Olvídate de pagar gastos de envío en todas tus compras.</li>
                    <li style="margin-bottom: 8px;">💎 <strong>Insignia VIP:</strong> Luce el diamante en tu perfil y en todos tus productos.</li>
                    <li style="margin-bottom: 8px;">🎧 <strong>Soporte 24/7:</strong> Atención personalizada en cualquier momento.</li>
                    <li style="margin-bottom: 8px;">🎟️ <strong>Ofertas Exclusivas:</strong> Acceso anticipado a rebajas y cupones especiales.</li>
                </ul>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="cerrarModalBeneficios()" style="flex: 1; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; background: #f44336; color: white;">Cancelar</button>
                <button type="button" onclick="continuarAPagoVIP()" style="flex: 1; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; background: #43198A; color: white;">Comprar</button>
            </div>
        </div>
    </div>

    <!-- Modal de Pago VIP -->
    <div id="modalPagoVIP" class="modal-pago" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); justify-content: center; align-items: center;">
        <div class="modal-contenido" style="background-color: white; padding: 35px; border-radius: 20px; width: 90%; max-width: 450px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
            <h2 style="color: #0288D1; margin-bottom: 25px;">Suscripción VIP</h2>
            <p style="margin-bottom: 20px; color: #666;">Introduce tus datos para activar los beneficios VIP (15€/mes).</p>
            <form onsubmit="procesarPagoVIP(event)">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Número de la tarjeta</label>
                <input type="text" maxlength="16" required placeholder="XXXX XXXX XXXX XXXX" style="width: 100%; padding: 12px; margin-bottom: 20px; border: 2px solid #B3E5FC; border-radius: 10px;">
                
                <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Caducidad</label>
                        <input type="text" maxlength="4" required placeholder="MMYY" style="width: 100%; padding: 12px; border: 2px solid #B3E5FC; border-radius: 10px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">CVV</label>
                        <input type="text" maxlength="4" required placeholder="XXX" style="width: 100%; padding: 12px; border: 2px solid #B3E5FC; border-radius: 10px;">
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="cancelarCompraVIP()" style="flex: 1; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; background: #f44336; color: white;">Cancelar</button>
                    <button type="submit" style="flex: 1; padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; background: #0288D1; color: white;">Comprar VIP</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

