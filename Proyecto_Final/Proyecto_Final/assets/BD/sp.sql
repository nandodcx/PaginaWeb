-- SP DE LAS TABLAS

-- SP para Agregar una Nueva Actividad
DROP PROCEDURE IF EXISTS agregar_actividad;

DELIMITER //

CREATE PROCEDURE agregar_actividad(
    IN p_id_lugar INT,
    IN p_nombre_actividad VARCHAR(100),
    IN p_descripcion_actividad TEXT,
    IN p_duracion VARCHAR(50),
    IN p_costo DECIMAL(10,2),
    IN p_id_usuario INT  -- ID del usuario que realiza la operación
)
BEGIN
    -- Insertar la nueva actividad
    INSERT INTO actividad (id_lugar, nombre_actividad, descripcion_actividad, duracion, costo)
    VALUES (p_id_lugar, p_nombre_actividad, p_descripcion_actividad, p_duracion, p_costo);

    -- Registrar en la auditoría
    INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario)
    VALUES ('Inserción de actividad', 'actividad', p_id_usuario);
END //

DELIMITER ;

-- Call
CALL agregar_actividad(1, 'Observación de Aves', 'Actividad para observar aves en su hábitat natural.', '3 horas', 120.00, 1);


-- SP para Obtener el Promedio de Calificaciones
DROP PROCEDURE IF EXISTS obtener_promedio_calificaciones;

DELIMITER //

CREATE PROCEDURE obtener_promedio_calificaciones(
    IN p_id_lugar INT,
    OUT p_promedio DECIMAL(3,2)
)
BEGIN
    SELECT AVG(calificacion) INTO p_promedio
    FROM reseña
    WHERE id_lugar = p_id_lugar;
END //

DELIMITER ;

-- Call
CALL obtener_promedio_calificaciones(1, @promedio);
SELECT @promedio;


-- SP para Obtener el Promedio de Costos de Actividades
DROP PROCEDURE IF EXISTS obtener_promedio_costos_actividades;

DELIMITER //

CREATE PROCEDURE obtener_promedio_costos_actividades(
    IN p_id_lugar INT,
    OUT p_promedio DECIMAL(10,2)
)
BEGIN
    SELECT AVG(costo) INTO p_promedio
    FROM actividad
    WHERE id_lugar = p_id_lugar;
END //

DELIMITER ;

-- Call
CALL obtener_promedio_costos_actividades(1, @promedio_costos);
SELECT @promedio_costos;


-- SP para Calcular la Suma Total de Costos
DROP PROCEDURE IF EXISTS calcular_suma_total_costos;

DELIMITER //

CREATE PROCEDURE calcular_suma_total_costos(
    IN p_id_lugar INT,
    OUT p_suma_total DECIMAL(10,2)
)
BEGIN
    SELECT SUM(costo) INTO p_suma_total
    FROM actividad
    WHERE id_lugar = p_id_lugar;
END //

DELIMITER ;

-- Call
CALL calcular_suma_total_costos(1, @suma_total);
SELECT @suma_total AS suma_total_costos;


-- SP para Obtener el Porcentaje de Lugares Turísticos con Actividades
DROP PROCEDURE IF EXISTS obtener_porcentaje_lugares_con_actividades;

DELIMITER //

CREATE PROCEDURE obtener_porcentaje_lugares_con_actividades(
    OUT p_porcentaje DECIMAL(5,2)
)
BEGIN
    DECLARE total_lugares INT;
    DECLARE lugares_con_actividades INT;

    SELECT COUNT(*) INTO total_lugares FROM lugar_turistico;
    SELECT COUNT(DISTINCT id_lugar) INTO lugares_con_actividades FROM actividad;

    SET p_porcentaje = (lugares_con_actividades / total_lugares) * 100;
END //

DELIMITER ;

-- Call
CALL obtener_porcentaje_lugares_con_actividades(@porcentaje);
SELECT @porcentaje;


-- SP para Eliminar una Actividad
DROP PROCEDURE IF EXISTS eliminar_actividad;

DELIMITER //

CREATE PROCEDURE eliminar_actividad(
    IN p_id_actividad INT,
    IN p_id_usuario INT  -- ID del usuario que realiza la eliminación
)
BEGIN
    -- Eliminar la actividad
    DELETE FROM actividad WHERE id_actividad = p_id_actividad;

    -- Registrar el evento en la tabla de auditoría
    INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario)
    VALUES ('Eliminación de actividad', 'actividad', p_id_usuario);
END //

DELIMITER ;

-- Call
CALL eliminar_actividad(1, 1);  
SELECT * FROM actividad WHERE id_actividad = 1; -- Verifica la eliminación
SELECT * FROM auditoria_ddl WHERE tabla_afectada = 'actividad'; -- Verifica el registro en auditoría



