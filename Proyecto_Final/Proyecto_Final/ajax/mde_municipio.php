<?php
require_once "../config/conexion.php";
require_once "../modelos/modelo_municipio.php";

$municipio = new Municipio();

if (isset($_GET["op"])) {
    $op = $_GET["op"];

    switch ($op) {
        case "obtener_municipio":
            if (isset($_GET["id_municipio"])) {
                $id_municipio = $_GET["id_municipio"];
                $municipio = $municipio->obtenerMunicipioPorId($id_municipio);
                echo json_encode(
                    $municipio ?? ["message" => "No se encontro el municipio seleccionado"]
                );
            }

            break;
        default:
            echo json_encode(["message" => "No se selecciono ninguna opción"]);

            break;
    }
}