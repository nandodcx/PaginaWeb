<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    global $conexion;

    // Asegúrate de que todas las funciones (limpiarCadena) estén definidas correctamente
    $nombre = limpiarCadena($_POST['nombre']);
    $apellido = limpiarCadena($_POST['apellido']);
    $nombre_usuario = limpiarCadena($_POST['nombre_usuario']);
    $numero_de_telefono = limpiarCadena($_POST['numero_de_telefono']);
    $email = limpiarCadena($_POST['email']);
    // Cambié limpiesaCadena a limpiarCadena
    $password = limpiarCadena($_POST['contrasena'], PASSWORD_DEFAULT);
    $rol_usuario = limpiarCadena($_POST['rol_usuario']);

    $sql = "INSERT INTO usuarios (nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, rol_usuario)
            VALUES ('$nombre', '$apellido', '$nombre_usuario', '$numero_de_telefono', '$email', '$password', '$rol_usuario')";

    if ($conexion->query($sql)) {
        // Retorna el mensaje de éxito y los usuarios actualizados en formato JSON
        $response = array('status' => 'success', 'message' => 'Usuario agregado exitosamente.');

        // Obtener la lista de usuarios actualizada
        $usuarios_sql = "SELECT * FROM usuarios";
        $usuarios_result = $conexion->query($usuarios_sql);

        $usuarios = array();
        while ($usuario = $usuarios_result->fetch_assoc()) {
            $usuarios[] = $usuario;
        }

        // Añadir los usuarios al mensaje de respuesta
        $response['usuarios'] = $usuarios;

        // Establece el tipo de contenido JSON
        header('Content-Type: application/json');

        // Convertir la respuesta a JSON
        echo json_encode($response);
    } else {
        // Si hay error, enviar un mensaje de error en formato JSON
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Error al agregar usuario: ' . $conexion->error));
    }
}
?>

