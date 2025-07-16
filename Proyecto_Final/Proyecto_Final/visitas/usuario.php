<?php
session_start(); // Iniciar la sesión

// Verificar si el usuario tiene sesión activa y rol adecuado
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    echo "<tr><td colspan='8'>No autorizado</td></tr>";
    exit();
}

// Conexión y credenciales a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "turismo";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    echo "<tr><td colspan='8'>Error de conexión</td></tr>";
    exit();
}

// Consultar datos de la tabla 'usuarios'
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);

// Generar las filas de la tabla
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
            <tr>
                <td>{$row['id_usuario']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['apellido']}</td>
                <td>{$row['nombre_usuario']}</td>
                <td>{$row['numero_de_telefono']}</td>
                <td>{$row['email']}</td>
                <td>{$row['contrasena']}</td>
                <td>{$row['rol_usuario']}</td>
                <td>
                    <button onclick=\"mostrarEliminarUsuario({$row['id_usuario']})\">Eliminar</button>
                </td>
            </tr>
        ";
    }
} else {
    echo "<tr><td colspan='8'>No hay usuarios</td></tr>";
}

$conn->close();
?>
