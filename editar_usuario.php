<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$error = "";
$exito = "";

// Obtener datos actuales
$stmt = $conexion->prepare("SELECT username, foto_perfil FROM usuarios WHERE id_usuario = :id");
$stmt->execute([':id' => $id_usuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo_nombre = trim($_POST['username']);
    
    if (empty($nuevo_nombre)) {
        $error = "El nombre de usuario no puede estar vacío.";
    } else {
        try {
            $conexion->beginTransaction();
            
            // Actualizar nombre
            $stmt_upd = $conexion->prepare("UPDATE usuarios SET username = :nombre WHERE id_usuario = :id");
            $stmt_upd->execute([':nombre' => $nuevo_nombre, ':id' => $id_usuario]);
            
            // Manejar foto de perfil
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $nombre_archivo = $_FILES['foto']['name'];
                $tmp_archivo = $_FILES['foto']['tmp_name'];
                $ext = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
                $nuevo_nombre_foto = "perfil_" . $id_usuario . "_" . time() . "." . $ext;
                $ruta_destino = "img/perfiles/" . $nuevo_nombre_foto;
                
                if (!is_dir('img/perfiles')) {
                    mkdir('img/perfiles', 0777, true);
                }
                
                if (move_uploaded_file($tmp_archivo, $ruta_destino)) {
                    $stmt_img = $conexion->prepare("UPDATE usuarios SET foto_perfil = :foto WHERE id_usuario = :id");
                    $stmt_img->execute([':foto' => $ruta_destino, ':id' => $id_usuario]);
                    $usuario['foto_perfil'] = $ruta_destino;
                }
            }
            
            $conexion->commit();
            $usuario['username'] = $nuevo_nombre;
            $exito = "¡Perfil actualizado con éxito!";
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
    <title>Editar Perfil - Vexto</title>
    <link rel="icon" type="image/png" href="img/vextologoredondo.png">
    <style>
        :root {
            --primario: #43198A;
            --primario-claro: #5D26B5;
            --pastel: #F3E5F5;
            --acento: #E1BEE7;
            --texto: #333;
            --blanco: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--pastel);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--texto);
        }

        .contenedor-edit {
            background-color: var(--blanco);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(67, 25, 138, 0.1);
            position: relative;
        }

        .logo-pequeno {
            display: block;
            width: 60px;
            margin: 0 auto 20px auto;
        }

        h2 {
            color: var(--primario);
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .seccion-foto {
            text-align: center;
            margin-bottom: 30px;
        }

        .foto-preview-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 15px auto;
        }

        .foto-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--acento);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .btn-subir-foto {
            font-size: 0.85rem;
            color: var(--primario);
            cursor: pointer;
            font-weight: 600;
            text-decoration: underline;
        }

        input[type="file"] {
            display: none;
        }

        .grupo-input {
            margin-bottom: 25px;
        }

        .grupo-input label {
            display: block;
            margin-bottom: 8px;
            color: var(--primario);
            font-weight: 600;
            font-size: 0.9rem;
            padding-left: 5px;
        }

        .grupo-input input[type="text"] {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--acento);
            border-radius: 15px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
            background-color: var(--blanco);
        }

        .grupo-input input[type="text"]:focus {
            border-color: var(--primario);
            box-shadow: 0 0 10px rgba(67, 25, 138, 0.05);
        }

        .botones-accion {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 35px;
        }

        .btn-guardar {
            background-color: var(--primario);
            color: var(--blanco);
            border: none;
            padding: 15px;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-guardar:hover {
            background-color: var(--primario-claro);
            transform: translateY(-2px);
        }

        .btn-cancelar {
            text-align: center;
            color: #888;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-cancelar:hover {
            color: var(--primario);
        }

        .alerta {
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .error { background-color: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
        .exito { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
    </style>
</head>
<body>
    <div class="contenedor-edit">
        <img src="img/vextologoredondo.png" alt="Vexto" class="logo-pequeno">
        <h2>Editar Perfil</h2>

        <?php if($error): ?>
            <div class="alerta error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($exito): ?>
            <div class="alerta exito"><?php echo $exito; ?></div>
        <?php endif; ?>

        <form action="editar_usuario.php" method="POST" enctype="multipart/form-data">
            <div class="seccion-foto">
                <div class="foto-preview-wrapper">
                    <img id="img-preview" src="<?php echo $usuario['foto_perfil'] ? $usuario['foto_perfil'] : 'img/iconlogo.png'; ?>" class="foto-preview">
                </div>
                <label for="input-foto" class="btn-subir-foto">Cambiar foto de perfil</label>
                <input type="file" id="input-foto" name="foto" accept="image/*" onchange="previewImagen(this)">
            </div>

            <div class="grupo-input">
                <label for="username">Nombre de Usuario</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($usuario['username']); ?>" required placeholder="Escribe tu nuevo nombre...">
            </div>

            <div class="botones-accion">
                <button type="submit" class="btn-guardar">Guardar Cambios</button>
                <a href="inicio.php" class="btn-cancelar">Volver al Inicio</a>
            </div>
        </form>
    </div>

    <script>
        function previewImagen(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('img-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
