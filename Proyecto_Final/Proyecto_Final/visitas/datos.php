<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nueva";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener la cantidad de visitas por lugar utilizando las tablas lugar_turistico y reseña
$sql = "SELECT lt.nombre_lugar, COUNT(r.id_resena) AS cantidad_visitas 
        FROM lugar_turistico lt
        LEFT JOIN reseña r ON lt.id_lugar = r.id_lugar
        GROUP BY lt.nombre_lugar";

// Ejecutar la consulta
$result = $conn->query($sql);

// Verificar si la consulta fue exitosa
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}

$datos = [];
if ($result->num_rows > 0) {
  // Obtener los datos de cada fila
  while($row = $result->fetch_assoc()) {
    $datos[] = $row;
  }
}
$conn->close();

// Convertir los datos a formato JSON para usarlos en JavaScript
header('Content-Type: application/json');
echo json_encode($datos);
?>
