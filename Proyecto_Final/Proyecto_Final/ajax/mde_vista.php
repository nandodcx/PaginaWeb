<?php
require_once "../config/Conexion.php";
require_once "../modelos/modelovista.php";

$municipiosYLugares = new MunicipiosYLugares();

if (isset($_GET["op"])) {
    $op = $_GET["op"];

    switch ($op) {
        case "listar":
            // Obtener todos los registros de la vista MunicipiosYLugares
            $datos = $municipiosYLugares->listar();
            echo json_encode($datos);
            break;

        case "obtener_lugar":
            // Obtener un registro específico por ID de lugar
            if (isset($_GET["id_lugar"])) {
                $id_lugar = $_GET["id_lugar"];
                $lugar = $municipiosYLugares->obtenerPorId($id_lugar);
                echo json_encode(
                    $lugar ?? ["message" => "No se encontró el lugar seleccionado"]
                );
            } else {
                echo json_encode(["message" => "El ID del lugar no fue proporcionado"]);
            }
            break;

        case "buscar":
            // Buscar registros por término en municipio o lugar turístico
            if (isset($_GET["termino"])) {
                $termino = $_GET["termino"];
                $resultados = $municipiosYLugares->buscar($termino);
                echo json_encode($resultados);
            } else {
                echo json_encode(["message" => "No se proporcionó un término de búsqueda"]);
            }
            break;

        default:
            echo json_encode(["message" => "No se seleccionó ninguna opción válida"]);
            break;
    }
} else {
    echo json_encode(["message" => "No se especificó ninguna operación"]);
}
?>
