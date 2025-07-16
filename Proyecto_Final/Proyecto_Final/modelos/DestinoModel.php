<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    global $conexion;

    // Limpieza de los datos recibidos
    $id_municipio = limpiarCadena($_POST['id_municipio']);
    $nombre_lugar = limpiarCadena($_POST['nombre_lugar']);
    $descripcion_lugar = limpiarCadena($_POST['descripcion_lugar']);
    $direccion = limpiarCadena($_POST['direccion']);
    $horarios = limpiarCadena($_POST['horarios']);
    $costo_entrada = limpiarCadena($_POST['costo_entrada']);

    // Crear la consulta SQL para insertar un nuevo destino
    $sql = "INSERT INTO lugar_turistico (id_municipio, nombre_lugar, descripcion_lugar, direccion, horarios, costo_entrada)
            VALUES ('$id_municipio', '$nombre_lugar', '$descripcion_lugar', '$direccion', '$horarios', '$costo_entrada')";

    if ($conexion->query($sql)) {
        // Si la inserción fue exitosa, devolver mensaje de éxito y la lista actualizada
        $response = array('status' => 'success', 'message' => 'Destino agregado exitosamente.');

        // Obtener la lista de destinos actualizada
        $destinos_sql = "SELECT * FROM lugar_turistico";
        $destinos_result = $conexion->query($destinos_sql);

        $destinos = array();
        while ($destino = $destinos_result->fetch_assoc()) {
            $destinos[] = $destino;
        }

        // Añadir los destinos al mensaje de respuesta
        $response['destinos'] = $destinos;

        // Establece el tipo de contenido JSON
        header('Content-Type: application/json');

        // Convertir la respuesta a JSON
        echo json_encode($response);
    } else {
        // Si ocurre un error, enviar un mensaje de error en formato JSON
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Error al agregar destino: ' . $conexion->error));
    }
}
?>
