<?php
session_start();
include 'bd.php';

$error_vacio = "";
$error_login = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_input = trim($_POST['usuario']);
    $password_input = $_POST['password'];

    if (empty($usuario_input) || empty($password_input)) {
        $error_vacio = "datos necesarios";
    } else {
        try {
            // Buscamos el usuario por su username en la tabla usuarios y obtenemos su hash de la tabla cuentas
            $stmt = $conexion->prepare("SELECT u.id_usuario, c.password_hash 
                                        FROM usuarios u 
                                        JOIN cuentas c ON u.id_usuario = c.id_usuario 
                                        WHERE u.username = :username");
            $stmt->bindParam(':username', $usuario_input);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password_input, $user['password_hash'])) {
                $_SESSION['id_usuario'] = $user['id_usuario'];
                header("Location: inicio.php");
                exit;
            } else {
                $error_login = "usuario no encontrado, vuelve a intentarlo o registrese";
            }
        } catch (PDOException $e) {
            $error_login = "Error en el sistema. Inténtelo más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vexto - Iniciar Sesión</title>
    <link rel="icon" type="image/png" href="img/vextologo.png">
    <link rel="stylesheet" href="estilos_login.css">
</head>
<body>
    <div class="contenedor-login">
        <div class="caja-login">
            <div class="cabecera-login">
                <div class="cabecera-contenido">
                    <img src="img/vextologoletras.png" alt="Vexto Logo" class="logo-centrado">
                    <h1>INICIAR SESIÓN</h1>
                </div>
            </div>

            <form action="login.php" method="POST" class="formulario-login">
                <div class="campo">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" class="<?php echo ($error_vacio && empty($_POST['usuario'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['usuario'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="<?php echo ($error_vacio && empty($_POST['password'])) ? 'input-error' : ''; ?>">
                    <?php if ($error_vacio && empty($_POST['password'])): ?>
                        <span class="mensaje-error"><?php echo $error_vacio; ?></span>
                    <?php endif; ?>
                </div>

                <?php if ($error_login): ?>
                    <div class="error-general">
                        <span class="mensaje-error"><?php echo $error_login; ?></span>
                    </div>
                <?php endif; ?>

                <div class="botones-login">
                    <button type="button" class="btn-secundario" onclick="location.href='registro.php'">Registrarte</button>
                    <button type="submit" class="btn-primario">Acceder</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
