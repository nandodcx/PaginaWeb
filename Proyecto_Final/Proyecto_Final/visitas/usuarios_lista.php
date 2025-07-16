<?php
require_once '../config/conexion.php'; // Ajusta el path según tu proyecto

$sql = "SELECT id_usuario, nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, rol_usuario FROM usuarios";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id_usuario']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['apellido']}</td>
                <td>{$row['nombre_usuario']}</td>
                <td>{$row['numero_de_telefono']}</td>
                <td>{$row['email']}</td>
                <td>{$row['contrasena']}</td>
                <td>{$row['rol_usuario']}</td>
                <td>
                    <button class='btn btn-danger btn-sm' onclick='eliminarUsuario({$row['id_usuario']})'>Eliminar</button>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No hay usuarios registrados.</td></tr>";
}
?>
