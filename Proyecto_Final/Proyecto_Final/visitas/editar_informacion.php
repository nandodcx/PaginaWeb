<?php
session_start();

// Verifica si los datos vienen del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $numero_de_telefono = $_POST['numero_de_telefono'];
    $contrasena = $_POST['contrasena'];

    // Conexión a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'turismo');
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Actualiza los datos del usuario
    $id_usuario = $_SESSION['id_usuario'];
    $sql = "UPDATE usuarios 
            SET nombre = ?, apellido = ?, nombre_usuario = ?, email = ?, numero_de_telefono = ?, contrasena = ?
            WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $nombre, $apellido, $nombre_usuario, $email, $numero_de_telefono, $contrasena, $id_usuario);

    if ($stmt->execute()) {
        // Actualiza los datos en la sesión
        $_SESSION['nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
        $_SESSION['nombre_usuario'] = $nombre_usuario;
        $_SESSION['email'] = $email;
        $_SESSION['numero_de_telefono'] = $numero_de_telefono;
        $_SESSION['contrasena'] = $contrasena;

        // Redirige al perfil del usuario
        header("Location: usuarios.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
