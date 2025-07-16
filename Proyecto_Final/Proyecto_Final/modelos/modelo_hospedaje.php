<?php
// Incluimos inicialmente la conexión a la base de datos
require "../config/conexion.php";

class Hospedaje
{
    // Implementamos el constructor
    public function __construct()
    {
    }

    // Método para registrar un nuevo hospedaje
    public function registrarHospedaje($nombre_hotel, $descripcion_lugar, $link_ubicacion, $imagenes)
    {
        $sql = "INSERT INTO hospedaje (nombre_hotel, descripcion_lugar, link_ubicacion, imagenes) 
                VALUES ('$nombre_hotel', '$descripcion_lugar', '$link_ubicacion', '$imagenes')";
        return ejecutarConsulta($sql);
    }

    // Método para actualizar los detalles de un hospedaje
    public function actualizarHospedaje($id_hotel, $nombre_hotel, $descripcion_lugar, $link_ubicacion, $imagenes)
    {
        $sql = "UPDATE hospedaje SET 
                nombre_hotel = '$nombre_hotel', 
                descripcion_lugar = '$descripcion_lugar', 
                link_ubicacion = '$link_ubicacion', 
                imagen = '$imagenes' 
                WHERE id_hotel = $id_hotel";
        return ejecutarConsulta($sql);
    }

    // Método para listar todos los hospedajes
    public function listarHospedajes()
    {
        $sql = "SELECT * 
                FROM hospedaje";
        return ejecutarConsulta($sql);
    }

    // Método para obtener los detalles de un hospedaje específico
    public function obtenerHospedajePorId($id_hotel)
    {
        $sql = "SELECT id_hotel, nombre_hotel, descripcion_lugar, link_ubicacion, imagenes 
                FROM hospedaje 
                WHERE id_hotel = $id_hotel";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para eliminar un hospedaje
    public function eliminarHospedaje($id_hotel)
    {
        $sql = "DELETE FROM hospedaje WHERE id_hotel = $id_hotel";
        return ejecutarConsulta($sql);
    }
}
?>
