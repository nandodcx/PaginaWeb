<?php
require "../config/Conexion.php";

class Reseñas {

    // Insertar una nueva reseña
    public function insertar($id_usuario, $id_lugar, $calificacion, $comentario) {
        $sql = "INSERT INTO reseñas (id_usuario, id_lugar, calificación, comentario, fecha_comentario)
                VALUES ('$id_usuario', '$id_lugar', '$calificacion', '$comentario', NOW())";
    
        $result = ejecutarConsulta($sql);
    
        if (!$result) {
            return "Error en la consulta: " . mysqli_error($this->conexion);
        }
    
        return $result;
    }
    
    // Obtener todas las reseñas
    public function obtenerReseñas()
    {
        $sql = "SELECT * FROM reseñas";
        return ejecutarConsulta($sql);
    }

    // Actualizar una reseña existente
    public function actualizarReseña($id_reseña, $nombre_usuario, $calificacion, $comentario, $fecha_comentario)
    {
        $sql = "UPDATE reseñas SET nombre_usuario='$nombre_usuario', calificación='$calificacion', comentario='$comentario', 
                fecha_comentario='$fecha_comentario' WHERE id_reseña=$id_reseña";
        return ejecutarConsulta($sql);
    }

    // Eliminar una reseña por ID
    public function eliminarReseña($id_reseña)
    {
        $sql = "DELETE FROM reseñas WHERE id_reseña=$id_reseña";
        return ejecutarConsulta($sql);
    }

    // Calcular el promedio de las calificaciones
    public function calcularPromedioCalificacion()
    {
        $sql = "SELECT AVG(calificación) AS promedio FROM reseñas";
        $result = ejecutarConsulta($sql);
        $row = $result->fetch_object();
        return $row ? $row->promedio : null;
    }
}
?>


