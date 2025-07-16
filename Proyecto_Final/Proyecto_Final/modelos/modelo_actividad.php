<?php
// Incluimos inicialmente la conexión a la base de datos
require "../config/conexion.php";

class Actividad
{
    // Implementamos el constructor
    public function __construct()
    {
    }

    // Método para registrar una nueva actividad
    public function registrarActividad($nombre_actividad, $descripcion_actividad, $link_lugar, $imagen)
    {
        $sql = "INSERT INTO actividad (nombre_actividad, descripcion_actividad, link_lugar, imagen) 
                VALUES ('$nombre_actividad', '$descripcion_actividad', '$link_lugar', '$imagen')";
        return ejecutarConsulta($sql);
    }

    // Método para actualizar los detalles de una actividad
    public function actualizarActividad($id_actividad, $nombre_actividad, $descripcion_actividad, $link_lugar, $imagen)
    {
        $sql = "UPDATE actividad SET 
                nombre_actividad = '$nombre_actividad', 
                descripcion_actividad = '$descripcion_actividad', 
                link_lugar = '$link_lugar', 
                imagen = '$imagen' 
                WHERE id_actividad = $id_actividad";
        return ejecutarConsulta($sql);
    }

    // Método para listar todas las actividades
    public function listarActividades()
    {
        $sql = "SELECT * 
                FROM actividad";
        return ejecutarConsulta($sql);
    }

    // Método para obtener los detalles de una actividad específica
    public function obtenerActividadPorId($id_actividad)
    {
        $sql = "SELECT id_actividad, nombre_actividad, descripcion_actividad, link_ubicacion, imagen 
                FROM actividad 
                WHERE id_actividad = $id_actividad";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para eliminar una actividad
    public function eliminarActividad($id_actividad)
    {
        $sql = "DELETE FROM actividad WHERE id_actividad = $id_actividad";
        return ejecutarConsulta($sql);
    }
}
?>
