<?php
session_start();
include 'bd.php';

$error_vacio = "";
$error_registro = "";

// Cálculo de fechas límites
$fecha_hoy = date('Y-m-d');
$fecha_min = date('Y-m-d', strtotime('-110 years'));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $username = trim($_POST['username']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    if (empty($nombre) || empty($username) || empty($fecha_nacimiento) || empty($telefono) || empty($direccion) || empty($correo) || empty($password)) {
        $error_vacio = "datos necesarios";
    } else {
        try {
            // Validación de contraseña (8-20 carac, 1 número, 1 símbolo especial)
            $tiene_numero = preg_match('/[0-9]/', $password);
            $tiene_simbolo = preg_match('/[^a-zA-Z0-9]/', $password);
            $largo_ok = strlen($password) >= 8 && strlen($password) <= 20;

            if (!$largo_ok || !$tiene_numero || !$tiene_simbolo) {
                $error_registro = "La contraseña no cumple los requisitos";
            } else if (!preg_match('/^[0-9]{1,9}$/', $telefono)) {
                $error_registro = "El teléfono debe ser numérico y máximo 9 dígitos";
            } else {
                // 1. Comprobar si el usuario o el correo ya existen
                $stmt_check = $conexion->prepare("SELECT u.id_usuario FROM usuarios u 
                                                JOIN cuentas c ON u.id_usuario = c.id_usuario 
                                                WHERE u.username = :username OR c.correo_electronico = :correo");
                $stmt_check->bindParam(':username', $username);
                $stmt_check->bindParam(':correo', $correo);
                $stmt_check->execute();

                if ($stmt_check->rowCount() > 0) {
                    $error_registro = "el usuario o el correo ya existen";
                } else {
                    // 2. Insertar en la tabla usuarios
                    $stmt_user = $conexion->prepare("INSERT INTO usuarios (nombre, username, fecha_nacimiento, telefono, direccion, id_rango, es_vip) 
                                                    VALUES (:nombre, :username, :fecha_nacimiento, :telefono, :direccion, 1, 0)");
                    $stmt_user->bindParam(':nombre', $nombre);
                    $stmt_user->bindParam(':username', $username);
                    $stmt_user->bindParam(':fecha_nacimiento', $fecha_nacimiento);
                    $stmt_user->bindParam(':telefono', $telefono);
                    $stmt_user->bindParam(':direccion', $direccion);
                    $stmt_user->execute();

                    $id_usuario = $conexion->lastInsertId();

                    // 3. Insertar en la tabla cuentas
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt_cuenta = $conexion->prepare("INSERT INTO cuentas (id_usuario, correo_electronico, password_hash) 
                                                       VALUES (:id_usuario, :correo, :hash)");
                    $stmt_cuenta->bindParam(':id_usuario', $id_usuario);
                    $stmt_cuenta->bindParam(':correo', $correo);
                    $stmt_cuenta->bindParam(':hash', $hash);
                    $stmt_cuenta->execute();

                    $_SESSION['id_usuario'] = $id_usuario;
                    header("Location: inicio.php");
                    exit;
                }
            }
        } catch (PDOException $e) {
            $error_registro = "Error al registrar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vexto - Registrarse</title>
    <link rel="icon" type="image/png" href="img/vextologo.png">
    <link rel="stylesheet" href="estilos_login.css">
</head>
<body>
    <div class="contenedor-login">
        <div class="caja-login">
            <div class="cabecera-login">
                <div class="cabecera-contenido">
                    <img src="img/vextologoletras.png" alt="Vexto Logo" class="logo-centrado">
                    <h1>REGISTRARSE</h1>
                </div>
            </div>

            <form action="registro.php" method="POST" class="formulario-login">
                <div class="campo">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" class="<?php echo ($error_vacio && empty($_POST['nombre'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['nombre'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" class="<?php echo ($error_vacio && empty($_POST['username'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['username'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>" class="<?php echo ($error_vacio && empty($_POST['correo'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['correo'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" maxlength="32" minlength="8" class="<?php echo ($error_vacio && empty($_POST['password'])) ? 'input-error' : ''; ?>">
                    <div class="info-requisitos">
                        Requerimientos minimos:<br>
                            8 digitos<br>
                            Un número<br>
                            Un simbolo expecial
                    </div>
                    <?php if ($error_vacio && empty($_POST['password'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                           min="<?php echo $fecha_min; ?>" 
                           max="<?php echo $fecha_hoy; ?>"
                           value="<?php echo isset($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : ''; ?>" 
                           class="<?php echo ($error_vacio && empty($_POST['fecha_nacimiento'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['fecha_nacimiento'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="9" 
                           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                           value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>" 
                           class="<?php echo ($error_vacio && empty($_POST['telefono'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['telefono'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo isset($_POST['direccion']) ? htmlspecialchars($_POST['direccion']) : ''; ?>" class="<?php echo ($error_vacio && empty($_POST['direccion'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['direccion'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <?php if ($error_registro): ?>
                    <div class="error-general">
                        <span class="mensaje-error"><?php echo $error_registro; ?></span>
                    </div>
                <?php endif; ?>

                <div class="botones-login registro-botones">
                    <button type="button" class="btn-secundario" onclick="location.href='login.php'">Iniciar Sesión</button>
                    <button type="submit" class="btn-primario">Registrarse</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
