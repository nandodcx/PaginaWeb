<?php
require_once "../config/conexion.php";

class Municipio {
    function obtenerMunicipioPorId($id) {
        $sql = "SELECT nombre_municipio
        FROM municipio WHERE id_municipio=$id";

        return ejecutarConsultaSimpleFila($sql);
    }
}