<?php
session_start();
include 'bd.php';

if (!isset($_SESSION['id_usuario'])) {
    echo "error_sesion";
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

try {
    $stmt = $conexion->prepare("UPDATE usuarios SET es_vip = 1 WHERE id_usuario = :id");
    $stmt->execute([':id' => $id_usuario]);
    echo "success";
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>