<?php
// Incluimos inicialmente la conexión a la base de datos
require "../config/conexion.php";

class Comida
{
    // Implementamos el constructor
    public function __construct()
    {
    }

    // Método para registrar un nuevo lugar de comida
    public function registrarComida($nombre_comida, $descripcion_lugar, $link_ubicacion, $imagenes)
    {
        $sql = "INSERT INTO comida (nombre_comida, descripcion_lugar, link_ubicacion, imagenes) 
                VALUES ('$nombre_comida', '$descripcion_lugar', '$link_ubicacion', '$imagenes')";
        return ejecutarConsulta($sql);
    }

    // Método para actualizar los detalles de un lugar de comida
    public function actualizarComida($id_comida, $nombre_comida, $descripcion_lugar, $link_ubicacion, $imagenes)
    {
        $sql = "UPDATE comida SET 
                nombre_comida = '$nombre_comida', 
                descripcion_lugar = '$descripcion_lugar', 
                link_ubicacion = '$link_ubicacion', 
                imagenes = '$imagenes' 
                WHERE id_comida = $id_comida";
        return ejecutarConsulta($sql);
    }

    // Método para listar todos los lugares de comida
    public function listarComidas()
    {
        $sql = "SELECT * 
                FROM comida";
        return ejecutarConsulta($sql);
    }

    // Método para obtener los detalles de un lugar de comida específico
    public function obtenerComidaPorId($id_comida)
    {
        $sql = "SELECT id_comida, nombre_comida, descripcion_lugar, link_ubicacion, imagenes 
                FROM comida 
                WHERE id_comida = $id_comida";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para eliminar un lugar de comida
    public function eliminarComida($id_comida)
    {
        $sql = "DELETE FROM comida WHERE id_comida = $id_comida";
        return ejecutarConsulta($sql);
    }
}
?>
