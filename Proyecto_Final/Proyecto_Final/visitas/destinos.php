<?php
//coneccion y credenciales a la base de datos
$servername = "localhost";
$username = "root"; // Cambia esto si tienes un usuario diferente
$password = ""; // Cambia esto si tienes una contraseña
$dbname = "turismo";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// ddatos de la base
$sql="SELECT * FROM lugar_turistico";
$result = $conn ->query($sql);

if($result->num_rows > 0){
    while($row =$result->fetch_assoc()){
        echo "
            <tr>
                <td>{$row['id_lugar']}</td>
                <td>{$row['id_municipio']}</td>
                <td>{$row['nombre_lugar']}</td>
                <td>{$row['descripcion_lugar']}</td>                
                <td>{$row['direccion']}</td>
                <td>{$row['horarios']}</td>
                <td>{$row['costo_entrada']}</td>
                <td>
                    <button onclick=\"mostrarEditarDestino({$row['id_lugar']},{$row['id_municipio']},
                    '{$row['nombre_lugar']}', '{$row['descripcion_lugar']}', '{$row['direccion']}', '{$row['horarios']}', '{$row['costo_entrada']}' )\">Editar</button>

                    <button onclick=\"mostrarEliminarDestino({$row['id_lugar']})\">Eliminar</button>

                </td>
            </tr>

        ";
    }
} else {
    echo "<tr><td> no hay destinos </td></tr>";
}

$conn->close();
?>
