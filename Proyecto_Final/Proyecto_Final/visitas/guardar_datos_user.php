<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "turismo";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}

// Capturar datos del formulario
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$nombre_usuario = $_POST["nombre_usuario"];
$numero_de_telefono = $_POST["numero_de_telefono"];
$email = $_POST["email"];
$contrasena = $_POST["contrasena"];
$rol_usuario = "usuario"; // Todos los usuarios registrados serán de tipo 'usuario'

// Hash de la contraseña (opcional pero recomendado para mayor seguridad)
$hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

// Consulta SQL para insertar el usuario
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, rol_usuario) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $nombre, $apellido, $nombre_usuario, $numero_de_telefono, $email, $hashed_password, $rol_usuario);

if ($stmt->execute()) {
    // Obtener el ID del usuario recién insertado
    $id_usuario = $stmt->insert_id;

    // Guardar los datos en la sesión
    $_SESSION['id_usuario'] = $id_usuario;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['apellido'] = $apellido;
    $_SESSION['nombre_usuario'] = $nombre_usuario;
    $_SESSION['numero_de_telefono'] = $numero_de_telefono;
    $_SESSION['email'] = $email;
    $_SESSION['rol_usuario'] = $rol_usuario;

    // Redirigir a usuarios.php
    header("Location: usuarios.php");
    exit();
} else {
    echo "Error al registrarse: " . $stmt->error;
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
