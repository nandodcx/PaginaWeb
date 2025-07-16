<?php
//coneccion y credenciales a la base de datos
$servername = "localhost";
$username = "root"; // Cambia esto si tienes un usuario diferente
$password = ""; // Cambia esto si tienes una password$password
$dbname = "turismo";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

//obtener los datos
$id_lugar = $_POST['id_lugar'];

// consulta sql
$sqlDelete = "DELETE FROM `lugar_turistico` WHERE id_lugar = $id_lugar";

//Ej1ecutar la consulta y validar el insert
// $result = $conn -> query($sqlupdate)
if ($conn -> query($sqlDelete)){
    //Redireccion a la pagina principal
    echo "Usuario actualizado correctamente"; 
} else{
    echo "Error al actualizar " . $conn -> error;
}
$conn->close();

?>