<?php
session_start();

// Verifica si la sesión es válida
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    // Si es una solicitud AJAX, responde con JSON
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    } else {
        // Si no es AJAX, redirige
        header('Location: index.html');
    }
    exit();
}

// Código para eliminar usuario...

// El resto del código para eliminar el usuario...

// Parámetros de conexión
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "turismo";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar si la conexión fue exitosa
if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}

// Verificar si el ID del usuario fue enviado en la solicitud
if (isset($_POST['id_usuario'])) {
    // Obtener el ID del usuario
    $id = $_POST['id_usuario'];

    // Consulta para eliminar el usuario
    $sql = "DELETE FROM usuarios WHERE id_usuario = '$id'";

    // Ejecutar la consulta y verificar si fue exitosa
    if ($conn->query($sql) === TRUE) {
        echo "Usuario eliminado correctamente";
    } else {
        echo "Error al eliminar el usuario: " . $conn->error;
    }
} else {
    echo "No se proporcionó un ID válido.";
}

// Cerrar la conexión
$conn->close();
?>
