--- Trigger para insertar recomendaciones basadas en el municipio
DELIMITER //

CREATE TRIGGER insert_lugar
AFTER INSERT ON lugar_turistico
FOR EACH ROW
BEGIN
    INSERT INTO recomendaciones_paquetes (id_lugar, lugar_recomendado)
    SELECT NEW.id_lugar, lt.id_lugar
    FROM lugar_turistico lt
    WHERE lt.id_municipio = NEW.id_municipio
      AND lt.id_lugar != NEW.id_lugar
      AND NOT EXISTS (
          SELECT 1 
          FROM recomendaciones_paquetes rp
          WHERE rp.id_lugar = NEW.id_lugar AND rp.lugar_recomendado = lt.id_lugar
      );
END //

DELIMITER ;


--- Trigger para historial de reseñas
DELIMITER //

CREATE TRIGGER after_update_reseña
AFTER UPDATE ON reseña
FOR EACH ROW
BEGIN
    IF OLD.comentario != NEW.comentario THEN
        INSERT INTO historial_reseñas (id_resena, comentario_anterior, comentario_nuevo)
        VALUES (OLD.id_resena, OLD.comentario, NEW.comentario);
    END IF;
END //

DELIMITER ;

--- Trigger para auditoría después de agregar actividades
DELIMITER $$

CREATE TRIGGER after_insert_actividad
AFTER INSERT ON actividad
FOR EACH ROW
BEGIN
    DECLARE nombreMunicipio VARCHAR(100);

    SELECT m.nombre_municipio
    INTO nombreMunicipio
    FROM lugar_turistico lt
    JOIN municipio m ON lt.id_municipio = m.id_municipio
    WHERE lt.id_lugar = NEW.id_lugar
    LIMIT 1;

    IF nombreMunicipio IS NOT NULL THEN
        INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario)
        VALUES (
            'INSERT ACTIVIDAD', 
            CONCAT('Actividad agregada en ', nombreMunicipio, ' para ', NEW.nombre_actividad),
            NULL
        );
    ELSE
        INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario)
        VALUES (
            'INSERT ACTIVIDAD',
            CONCAT('Actividad agregada para ', NEW.nombre_actividad, ' sin municipio asociado'),
            NULL
        );
    END IF;
END $$

DELIMITER ;

