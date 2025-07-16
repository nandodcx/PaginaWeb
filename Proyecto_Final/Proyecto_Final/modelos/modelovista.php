<?php
// Incluimos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

class MunicipiosYLugares
{
    // Implementamos el constructor
    public function __construct()
    {
    }

    // Método para listar todos los registros de la vista MunicipiosYLugares
    public function listar()
    {
        $sql = "SELECT * FROM MunicipiosYLugares";
        return ejecutarConsulta($sql);
    }

    // Método para obtener un registro específico por ID de lugar
    public function obtenerPorId($id_lugar)
    {
        $sql = "SELECT * FROM MunicipiosYLugares WHERE id_lugar = $id_lugar";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para buscar registros por nombre de municipio o lugar turístico
    public function buscar($termino)
    {
        $sql = "SELECT * FROM MunicipiosYLugares 
                WHERE nombre_municipio LIKE '%$termino%' 
                OR nombre_lugar LIKE '%$termino%'";
        return ejecutarConsulta($sql);
    }
}
?>
