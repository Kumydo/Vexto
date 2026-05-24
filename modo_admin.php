<?php
session_start();
include 'bd.php';

// 1. Verificar si el usuario es Admin (Rango 2)
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$stmt_check = $conexion->prepare("SELECT id_rango FROM usuarios WHERE id_usuario = :id");
$stmt_check->execute([':id' => $_SESSION['id_usuario']]);
$user_admin = $stmt_check->fetch(PDO::FETCH_ASSOC);

if (!$user_admin || $user_admin['id_rango'] != 2) {
    die("Acceso denegado. No tienes permisos de administrador.");
}

$mensaje = "";
$error = "";

// 2. Procesar Acciones (Borrar, Rango, VIP, Añadir)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- BORRAR USUARIO ---
    if (isset($_POST['accion']) && $_POST['accion'] == 'borrar') {
        $id_borrar = $_POST['id_usuario'];
        if ($id_borrar != $_SESSION['id_usuario']) { // Evitar borrarse a uno mismo
            try {
                $conexion->beginTransaction();
                // Borrar datos relacionados primero
                $conexion->prepare("DELETE FROM compras WHERE id_comprador = :id OR id_vendedor = :id")->execute([':id' => $id_borrar]);
                // (Nota: se asume que productos y otras tablas tienen borrado en cascada o se manejan igual)
                $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = :id")->execute([':id' => $id_borrar]);
                $conexion->commit();
                $mensaje = "Usuario borrado con éxito.";
            } catch (PDOException $e) {
                $conexion->rollBack();
                $error = "Error al borrar: " . $e->getMessage();
            }
        }
    }

    // --- DAR RANGO ADMIN ---
    if (isset($_POST['accion']) && $_POST['accion'] == 'dar_admin') {
        $id_admin = $_POST['id_usuario'];
        $stmt = $conexion->prepare("UPDATE usuarios SET id_rango = 2 WHERE id_usuario = :id");
        if ($stmt->execute([':id' => $id_admin])) $mensaje = "Rango Admin concedido.";
    }

    // --- DAR VIP ---
    if (isset($_POST['accion']) && $_POST['accion'] == 'dar_vip') {
        $id_vip = $_POST['id_usuario'];
        $stmt = $conexion->prepare("UPDATE usuarios SET es_vip = 1 WHERE id_usuario = :id");
        if ($stmt->execute([':id' => $id_vip])) $mensaje = "Estatus VIP concedido.";
    }

    // --- AÑADIR USUARIO ---
    if (isset($_POST['accion']) && $_POST['accion'] == 'anadir') {
        $nombre = $_POST['nombre'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        try {
            $conexion->beginTransaction();
            
            // 1. Insertar en usuarios (mínimo de datos requeridos)
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, username, id_rango, es_vip) VALUES (:nom, :user, 1, 0)");
            $stmt->execute([':nom' => $nombre, ':user' => $username]);
            $id_nuevo = $conexion->lastInsertId();

            // 2. Insertar en cuentas
            $stmt_c = $conexion->prepare("INSERT INTO cuentas (id_usuario, correo_electronico, password_hash) VALUES (:id, :email, :pass)");
            $stmt_c->execute([':id' => $id_nuevo, ':email' => $email, ':pass' => $password]);

            $conexion->commit();
            $mensaje = "Nuevo usuario añadido correctamente.";
        } catch (PDOException $e) {
            $conexion->rollBack();
            $error = "Error al añadir usuario: " . $e->getMessage();
        }
    }
}

// 3. Obtener lista de usuarios
$usuarios = $conexion->query("SELECT u.id_usuario, u.nombre, u.username, c.correo_electronico, u.id_rango, u.es_vip FROM usuarios u JOIN cuentas c ON u.id_usuario = c.id_usuario ORDER BY u.id_usuario DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo Admin - Vexto</title>
    <link rel="icon" type="image/png" href="img/vextologoredondo.png">
    <link rel="stylesheet" href="estilos_inicio.css">
    <style>
        .admin-container { max-width: 1100px; margin: 40px auto; padding: 20px; }
        .admin-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h1, h2 { color: #43198A; margin-bottom: 20px; }
        
        /* Tabla Estilizada */
        .tabla-usuarios { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .tabla-usuarios th, .tabla-usuarios td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .tabla-usuarios th { color: #43198A; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; }
        
        /* Botones Admin */
        .btn-adm { padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 600; transition: 0.2s; margin-right: 5px; }
        .btn-del { background: #ffebee; color: #c62828; }
        .btn-del:hover { background: #ef9a9a; }
        .btn-rank { background: #e8eaf6; color: #3f51b5; }
        .btn-rank:hover { background: #c5cae9; }
        .btn-vip { background: #e0f2f1; color: #00897b; }
        .btn-vip:hover { background: #b2dfdb; }

        /* Formulario Añadir */
        .form-anadir { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-anadir input { padding: 12px; border: 2px solid #E1BEE7; border-radius: 10px; outline: none; }
        .btn-crear-adm { background: #43198A; color: white; border: none; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: bold; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; }
        .badge-admin { background: #43198A; color: white; }
        .badge-vip-tag { background: #00ffff; color: #333; }
        
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-error { background: #ffebee; color: #c62828; }
    </style>
</head>
<body class="modo-dia">
    <div class="admin-container">
        <h1>🛠️ Panel de Administración</h1>

        <?php if($mensaje): ?> <div class="alert alert-success"><?php echo $mensaje; ?></div> <?php endif; ?>
        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

        <!-- Sección Añadir Usuario -->
        <div class="admin-card">
            <h2>Añadir Nuevo Usuario</h2>
            <form method="POST" class="form-anadir">
                <input type="hidden" name="accion" value="anadir">
                <input type="text" name="nombre" placeholder="Nombre completo" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit" class="btn-crear-adm">Crear Usuario</button>
            </form>
        </div>

        <!-- Lista de Usuarios -->
        <div class="admin-card">
            <h2>Usuarios Registrados</h2>
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['correo_electronico']); ?></td>
                        <td>
                            <?php if($u['id_rango'] == 2): ?> <span class="badge badge-admin">ADMIN</span> <?php endif; ?>
                            <?php if($u['es_vip']): ?> <span class="badge badge-vip-tag">💎 VIP</span> <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                                
                                <?php if($u['id_rango'] != 2): ?>
                                    <button type="submit" name="accion" value="dar_admin" class="btn-adm btn-rank">Dar rango admin</button>
                                <?php endif; ?>

                                <?php if(!$u['es_vip']): ?>
                                    <button type="submit" name="accion" value="dar_vip" class="btn-adm btn-vip">Dar VIP</button>
                                <?php endif; ?>

                                <button type="submit" name="accion" value="borrar" class="btn-adm btn-del" onclick="return confirm('¿Borrar usuario permanentemente?')">Borrar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <a href="inicio.php" style="color: #43198A; font-weight: bold; text-decoration: none;">← Volver al Inicio</a>
    </div>
</body>
</html>
