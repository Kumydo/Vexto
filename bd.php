<?php

    $dsn = 'mysql:dbname=vexto;host=localhost';
    $usuario = 'root';
    $contraseña = '';

    try {
    $conexion = new PDO($dsn, $usuario, $contraseña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Opcional: solo para que confirmes en el navegador que funcionó
    // echo "¡Conectado con éxito!"; 

    } catch (PDOException $e) {
        // Si MySQL está apagado en XAMPP, pasará esto en vez de romper la página
        echo "Error crítico de conexión: " . $e->getMessage();
        exit;
    }

?>