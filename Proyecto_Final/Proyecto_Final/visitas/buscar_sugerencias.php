<?php
require "../config/conexion.php";

if (isset($_GET['query'])) {
    $query = $conexion->real_escape_string(trim($_GET['query']));

    // Buscar coincidencias parciales
    $sql = "SELECT id_municipio, id_lugar, nombre_lugar 
            FROM lugar_turistico 
            WHERE nombre_lugar LIKE '%$query%'
            LIMIT 10";
    $resultado = mysqli_query($conexion, $sql);

    $sugerencias = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        $sugerencias[] = $row;
    }

    // Devolver resultados en formato JSON
    echo json_encode($sugerencias);
    exit;
}
?>
