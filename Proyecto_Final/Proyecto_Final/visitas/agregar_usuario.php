<?php
require_once '../config/conexion.php'; // Ajusta el path según tu proyecto

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $numero_de_telefono = $_POST['numero_de_telefono'];
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];
    $rol_usuario = $_POST['rol_usuario'];

    $sql = "INSERT INTO usuarios (nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, rol_usuario) 
            VALUES ('$nombre', '$apellido', '$nombre_usuario', '$numero_de_telefono', '$email', '$contrasena', '$rol_usuario')";

    if ($conexion->query($sql)) {
        echo "Usuario agregado exitosamente.";
    } else {
        echo "Error al agregar usuario: " . $conexion->error;
    }
}
?>
