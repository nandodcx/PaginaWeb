<?php
// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root"; // Cambia si es necesario
$password = ""; // Cambia si es necesario
$dbname = "turismo";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
die("Conexión fallida: " . $conn->connect_error);
}

// Obtener los datos enviados por el formulario
$id_lugar = $_POST['id_lugar'];
$id_municipio = $_POST['id_municipio'];
$nombre_lugar = $_POST['nombre_lugar'];
$descripcion_lugar = $_POST['descripcion_lugar'];
$direccion = $_POST['direccion'];
$horarios = $_POST['horarios'];
$costo_entrada = $_POST['costo_entrada'];
$id_usuario = $_POST['id_usuario']; // ID del usuario que realiza la operación

// Llamar al procedimiento almacenado
$stmt = $conn->prepare("CALL actualizar_lugar_turistico(?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisssdsi", $id_lugar, $id_municipio, $nombre_lugar, $descripcion_lugar, $direccion, $horarios, $costo_entrada, $id_usuario);

// Ejecutar y validar
if ($stmt->execute()) {
echo "Lugar turístico actualizado correctamente.";
} else {
    echo "Error al actualizar: " . $stmt->error;
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>