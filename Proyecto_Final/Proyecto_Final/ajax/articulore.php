<?php
// Incluir el modelo de reseñas
require_once "../modelos/consultas_reseña.php";

$articulo = new Reseñas();

// Obtener la operación solicitada
$op = isset($_GET["op"]) ? $_GET["op"] : null;

// Switch para manejar las diferentes operaciones
switch ($op) {
    // Caso para listar reseñas
    case 'listar':
        $rspta = $articulo->obtenerReseñas();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => '<button class="btn btn-warning" onclick="mostrar(' . $reg->id_reseña . ')"><i class="fa fa-pencil"></i></button>' .
                       ' <button class="btn btn-danger" onclick="eliminar(' . $reg->id_reseña . ')"><i class="fa fa-close"></i></button>',
                "1" => $reg->nombre_usuario,
                "2" => $reg->calificación,
                "3" => $reg->comentario,
                "4" => $reg->fecha_comentario,
            );
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    // Caso para agregar una reseña
    require_once "../modelos/consultas_reseña.php";

    $articulo = new Reseñas();
    
    // Obtener la operación solicitada
    $op = isset($_GET["op"]) ? $_GET["op"] : null;
    
    switch ($op) {
        case 'actualizarReseña':
            $id_usuario = $_POST['id_usuario'] ?? 0; // Usa 0 si no hay usuario
            $id_lugar = $_POST['id_lugar'] ?? null;
            $calificacion = $_POST['calificacion'] ?? null;
            $comentario = $_POST['comentario'] ?? null;
    
            // Validar los datos mínimos requeridos
            if (!$id_lugar || !$calificacion || !$comentario) {
                echo "Faltan datos necesarios para agregar la reseña.";
                exit;
            }
    
            // Intentar insertar la reseña
            $resultado = $articulo->insertar($id_usuario, $id_lugar, $calificacion, $comentario);
    
            echo $resultado ? "Reseña agregada con éxito" : "Error al agregar la reseña en la base de datos.";
            break;
    
        default:
            echo json_encode(array("error" => "Operación no especificada o no válida"));
            break;
    }
    
    // Caso para eliminar una reseña
    case 'eliminarReseña':
        if (!empty($id_reseña)) {
            $rspta = $articulo->eliminarReseña($id_reseña);
            echo $rspta ? "Reseña eliminada correctamente." : "Error al eliminar la reseña.";
        } else {
            echo "ID de la reseña no proporcionado.";
        }
        break;

    // Caso para calcular el promedio de calificaciones
    case 'calcularPromedio':
        $promedio = $articulo->calcularPromedioCalificacion();
        if ($promedio !== null) {
            echo json_encode(array("promedio" => number_format($promedio, 1, '.', '')));
        } else {
            echo json_encode(array("promedio" => "No hay calificaciones disponibles"));
        }
        break;

    // Caso por defecto
    default:
        echo json_encode(array("error" => "Operación no especificada o no válida"));
        break;
}
?>
