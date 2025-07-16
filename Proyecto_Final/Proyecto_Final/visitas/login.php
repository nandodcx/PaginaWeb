<?php
session_start(); // Inicia la sesión

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "turismo";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica la conexión
if ($conn->connect_error) {
    die("La conexión falló: " . $conn->connect_error);
}

// Obtener datos del formulario
$email = $_POST["email"];
$contrasena = $_POST["contrasena"];

// Consulta para verificar usuario, contraseña y rol
$sql = "SELECT id_usuario, nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, rol_usuario 
        FROM usuarios 
        WHERE email = '$email' AND contrasena = '$contrasena'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Usuario encontrado
    $row = $result->fetch_assoc();

    // Asigna valores a la sesión
    $_SESSION['id_usuario'] = $row['id_usuario'];
    $_SESSION['nombre'] = $row['nombre'];
    $_SESSION['apellido'] = $row['apellido'];
    $_SESSION['nombre_usuario'] = $row['nombre_usuario'];
    $_SESSION['numero_de_telefono'] = $row['numero_de_telefono'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['contrasena'] = $row['contrasena']; 
    $_SESSION['rol_usuario'] = $row['rol_usuario'];

    // Redirige según el rol del usuario
    if ($row['rol_usuario'] == 'usuario') {
        header('Location: usuarios.php');
    } elseif ($row['rol_usuario'] == 'admin') {
        header('Location: dashboard.php');
    } else {
        // Si el rol no es reconocido
        header('Location: error.php');
    }
    exit();
} else {
    // Usuario no encontrado
    echo "Inicio de sesión fallido: <a href='index.html'>Intentar de nuevo</a>";
}

// Cierra la conexión
$conn->close();
?>
