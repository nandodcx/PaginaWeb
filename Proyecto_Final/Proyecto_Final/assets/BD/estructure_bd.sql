-- Tabla municipio
CREATE TABLE municipio (
  id_municipio INT(11) NOT NULL AUTO_INCREMENT,
  nombre_municipio VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (id_municipio)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla lugar_turistico
CREATE TABLE lugar_turistico (
  id_lugar INT(11) NOT NULL AUTO_INCREMENT,
  id_municipio INT(11) DEFAULT NULL,
  nombre_lugar VARCHAR(100) DEFAULT NULL,
  descripcion_lugar TEXT DEFAULT NULL,
  direccion VARCHAR(255) DEFAULT NULL,
  horarios DATETIME DEFAULT NULL,
  costo_entrada DECIMAL(5,2) DEFAULT NULL,
  PRIMARY KEY (id_lugar),
  CONSTRAINT fk_lugar_municipio FOREIGN KEY (id_municipio) REFERENCES municipio(id_municipio)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla usuarios
CREATE TABLE usuarios (
  id_usuario INT(11) NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  nombre_usuario VARCHAR(50) NOT NULL,
  numero_de_telefono VARCHAR(15) NOT NULL,
  email VARCHAR(150) NOT NULL,
  contrasena VARCHAR(255) NOT NULL,
  codigo_postal VARCHAR(10) NOT NULL,
  id_municipio INT(11) NOT NULL,
  PRIMARY KEY (id_usuario),
  CONSTRAINT fk_usuarios_municipio FOREIGN KEY (id_municipio) REFERENCES municipio(id_municipio)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla reseña
CREATE TABLE reseña (
  id_resena INT(11) NOT NULL AUTO_INCREMENT,
  id_lugar INT(11) DEFAULT NULL,
  id_usuario INT(11) DEFAULT NULL,
  calificacion TINYINT(4) DEFAULT NULL CHECK (calificacion BETWEEN 1 AND 5),
  comentario TEXT DEFAULT NULL,
  fecha_resena DATE DEFAULT NULL,
  PRIMARY KEY (id_resena),
  CONSTRAINT fk_resena_lugar FOREIGN KEY (id_lugar) REFERENCES lugar_turistico(id_lugar),
  CONSTRAINT fk_resena_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla actividad
CREATE TABLE actividad (
  id_actividad INT(11) NOT NULL AUTO_INCREMENT,
  id_lugar INT(11) DEFAULT NULL,
  nombre_actividad VARCHAR(100) DEFAULT NULL,
  descripcion_actividad TEXT DEFAULT NULL,
  duracion VARCHAR(50) DEFAULT NULL,
  costo DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (id_actividad),
  CONSTRAINT fk_actividad_lugar FOREIGN KEY (id_lugar) REFERENCES lugar_turistico(id_lugar)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla historial_reseñas
CREATE TABLE historial_reseñas (
  id_historial INT(11) NOT NULL AUTO_INCREMENT,
  id_resena INT(11) DEFAULT NULL,
  comentario_anterior TEXT DEFAULT NULL,
  comentario_nuevo TEXT DEFAULT NULL,
  fecha_cambio TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id_historial),
  CONSTRAINT fk_historial_reseñas FOREIGN KEY (id_resena) REFERENCES reseña(id_resena)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla recomendaciones_paquetes
CREATE TABLE recomendaciones_paquetes (
  id_recomendacion INT(11) NOT NULL AUTO_INCREMENT,
  id_lugar INT(11) DEFAULT NULL,
  lugar_recomendado INT(11) DEFAULT NULL,
  PRIMARY KEY (id_recomendacion),
  CONSTRAINT fk_recomendacion_lugar FOREIGN KEY (id_lugar) REFERENCES lugar_turistico(id_lugar),
  CONSTRAINT fk_recomendacion_lugar_recomendado FOREIGN KEY (lugar_recomendado) REFERENCES lugar_turistico(id_lugar)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla reporte_registros_mensuales
CREATE TABLE reporte_registros_mensuales (
  anio INT(11) DEFAULT NULL,
  mes INT(11) DEFAULT NULL,
  total_registros INT(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla auditoria_ddl
CREATE TABLE auditoria_ddl (
  id_auditoria INT(11) NOT NULL AUTO_INCREMENT,
  evento VARCHAR(255) NOT NULL,
  tabla_afectada VARCHAR(255) NOT NULL,
  fecha_evento TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  id_usuario INT(11) DEFAULT NULL,
  PRIMARY KEY (id_auditoria),
  CONSTRAINT fk_auditoria_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;



-- INSERT DE LAS TABLAS

-- Inserciones para la tabla municipio
INSERT INTO municipio (nombre_municipio) VALUES
('Durango'),
('Gómez Palacio'),
('Lerdo'),
('Pueblo Nuevo'),
('Canatlán');

-- Inserciones para la tabla lugar_turistico
INSERT INTO lugar_turistico (id_municipio, nombre_lugar, descripcion_lugar, direccion, horarios, costo_entrada) VALUES
(1, 1, 'Parque Nacional Mexiquillo', 'El parque tiene una extensión de 13.475 hectáreas, de las cuales 152.75 hectáreas son de bosque virgen como reserva ecológica. A través del parque pueden encontrarse cascadas, un sistema de barrancas, túneles, numerosas formaciones rocosas y un tupido bosque de coníferas con especies endémicas de la región como el Pinus durangensis y el Pinus engelmannii', 'https://maps.app.goo.gl/2mE6Sf9ToqsRFXZo8', NULL, 25.00, 'imagen1.jpg'),
(2, 1, 'Zona del Silencio', 'Densos y oscuros nubarrones de aspecto sobrecogedor cubren el cielo. Llevados por el viento se desgarran dejando pequeños claros por los que se filtra la brillante luz de las estrellas y el fugaz resplandor de un aerolito que cruza la bóveda celeste. Si llega a caer un aguacero, no se podrá salir del desierto en varios días.', 'https://maps.app.goo.gl/4FBDshYhLDvQkz6b7', NULL, 0.00, 'imagen2.jpg'),
(3, 2, 'Puente de Ojuela', 'Entre las maravillas que atesora el Pueblo Mágico de Mapimí, encontramos su pasado minero, el cual se narra a través de vestigios que recrean una atmósfera fantasmagórica. Un espacio suspendido en el tiempo, que da nombre al camino que permite arribar hasta su encuentro: el famoso Puente de Ojuela', 'https://maps.app.goo.gl/xr2TMYwrp3ZZZmqe9', NULL, 120.00, 'imagen3.jpg'),
(4, 2, 'Centro Histórico de Durango', 'En esta área se encuentran edificaciones de estilo colonial, neoclásico, barroco y neogótico abarcando una área de 1.75 kilómetros cuadrados formada por ciento cuarenta y dos manzanas que comprenden alrededor de 747 edificios construidos desde la fundación de la ciudad hasta el siglo XIX convirtiéndose así en el centro histórico más grande del norte de México. Entre los edificios que destacan están la Catedral de la Inmaculada Concepción, los Templos de San Juan Bautista de Analco, Santa Ana o San Juan de los Lagos en el ámbito religioso.', 'https://maps.app.goo.gl/Mnp6Px6gXSRg7rqc6', NULL, 0.00, 'imagen4.jpg'),
(5, 3, 'Museo Francisco Villa', 'También conocido como Palacio de Zambrano, se inició su construcción en 1795 y fue concluido cerca de los años 1800. Dicha edificación también albergó por 194 años el Palacio de Gobierno (1816-2010).', 'https://maps.app.goo.gl/dEevGG5tAQVhUvh79', NULL, 25.00, 'imagen5.jpg'),
(6, 3, 'Paseo al Viejo Oeste', 'Durango tiene en su historia más de 150 largometrajes filmados en territorio estatal, en diversas locaciones entre las que destaca Paseo del Viejo Oeste. Escenario de decenas de películas, se construyó en la década de los sesentas, y fue hasta 1971 cuando se filmó la primera producción grande llamada “Odio en las Praderas” con Sidney Portier y Harry Belafonte.', 'https://maps.app.goo.gl/EUZ1kf9RATtfNHBN9', NULL, 55.00, 'imagen6.jpg'),
(7, 4, 'Cascada el Saltillo', 'Ubicado a 53 km al sureste de la ciudad de Durango, en el municipio de Nombre de Dios, se encuentra El Saltito, un pequeño salto de agua que sorprende a quienes lo visitan. Con una altura de 20 metros, este impresionante salto de agua ofrece un espectáculo visual y sonoro que cautiva los sentidos.', 'https://maps.app.goo.gl/8UnT9MJbPFtPXYAU9', NULL, 15.00, 'imagen7.jpg'),
(8, 4, 'Mirador del Cerro de los Remedios', 'El lugar cuenta con un teleférico que parte desde la estación ubicada en el centro histórico de Victoria de Durango para llegar hasta la cima del cerro donde se encuentra el mirador. Una vez arriba, el visitante podrá admirar el templo dedicado a Nuestra Señora de los Remedios.', 'https://maps.app.goo.gl/HQf4GBhzkBGG1TXc9', NULL, 60.00, 'imagen8.jpg'),
(9, 5, 'Parque Guadiana', 'Es el sitio más entrañable de las familias duranguenses, quienes lo han vuelto el paseo tradicional por excelencia y que muestran con gran orgullo al visitante.', 'https://maps.app.goo.gl/SpuUyfXWEFAeynry5', NULL, 0.00, 'imagen9.jpg'),
(10, 5, 'Presa Garabitos', 'Esta ruta explora la zona entre el pueblo pequeño de General Lázaro Cárdenas y el lago formado por la Presa de Garabitos. Esta área es muy verde y abierta, con pequeños arroyos que alimentan el lago.', 'https://maps.app.goo.gl/z5QPnkZRbkKyoSF46', NULL, 10.00, 'imagen10.jpg'),
(11, 6, 'Parque del Río Nombre de Dios', 'Un lugar donde puedes estar tranquilo tú y tus acompañantes. Puedes hacer un día de campo junto a un río grande con varios árboles y plantas.', 'https://maps.app.goo.gl/LAhm1gWun5Mz57XT6', NULL, 0.00, 'imagen11.jpg'),
(12, 6, 'Hacienda la Ferrería', 'Con la finalidad de explotar el rico yacimiento de hierro del Cerro del Mercado, a mediados del siglo XIX se estableció una fundidora de hierro que aprovechaba el agua del Río Tunal y el carbón vegetal.', 'https://maps.app.goo.gl/PriXxa7CPqGG3t3j6', NULL, 55.00, 'imagen12.jpg');

-- Inserciones para la tabla usuarios
INSERT INTO usuarios (nombre, apellido, nombre_usuario, numero_de_telefono, email, contrasena, codigo_postal, id_municipio) VALUES
('Juan', 'Pérez', 'jperez', '6181234567', 'juan.perez@example.com', 'securepassword123', '34000', 1),
('María', 'García', 'mgarcia', '6189876543', 'maria.garcia@example.com', 'mypassword789', '34050', 2),
('Carlos', 'López', 'clopez', '6181112222', 'carlos.lopez@example.com', 'pass1234', '34200', 3),
('Ana', 'Martínez', 'amartinez', '6183334444', 'ana.martinez@example.com', 'supersecure567', '34500', 4),
('Luis', 'Hernández', 'lhernandez', '6185556666', 'luis.hernandez@example.com', 'anotherpass999', '34100', 5);

-- Inserciones para la tabla reseña
INSERT INTO reseña (id_lugar, id_usuario, calificacion, comentario, fecha_resena) VALUES
(1, 1, 5, 'Excelente museo, muy informativo.', '2024-01-05'),
(1, 2, 4, 'Muy bonito, pero le falta más interacción.', '2024-01-06'),
(2, 3, 5, 'La catedral es impresionante, un must en Durango.', '2024-01-07'),
(3, 4, 3, 'Un parque agradable, pero un poco descuidado.', '2024-01-08'),
(4, 5, 4, 'Plaza bonita, ideal para pasar la tarde.', '2024-01-09');

-- Inserciones para la tabla actividad
INSERT INTO actividad (id_lugar, nombre_actividad, descripcion_actividad, duracion, costo) VALUES
(1, 'Visita Guiada', 'Tour guiado por el museo, con información detallada.', '1 hora', 100.00),
(2, 'Misa', 'Ceremonia religiosa en la catedral.', '1 hora', 0.00),
(3, 'Picnic', 'Disfruta de un picnic en el parque.', '2 horas', 50.00),
(4, 'Conciertos', 'Eventos musicales en la plaza.', '3 horas', 30.00),
(5, 'Senderismo', 'Excursión guiada a la cascada.', '4 horas', 150.00);

-- Inserciones para la tabla historial_reseñas
INSERT INTO historial_reseñas (id_resena, comentario_anterior, comentario_nuevo, fecha_cambio) VALUES
(1, 'Excelente museo, muy informativo.', 'Un museo excepcional con mucha historia.', '2024-01-10 12:00:00'),
(2, 'Muy bonito, pero le falta más interacción.', 'Un lugar bonito, pero se puede mejorar.', '2024-01-11 12:00:00'),
(3, 'La catedral es impresionante, un must en Durango.', 'La catedral es magnífica, no te la puedes perder.', '2024-01-12 12:00:00'),
(4, 'Un parque agradable, pero un poco descuidado.', 'El parque necesita más mantenimiento.', '2024-01-13 12:00:00'),
(5, 'Plaza bonita, ideal para pasar la tarde.', 'Plaza agradable, con buena atmósfera.', '2024-01-14 12:00:00');

-- Inserciones para la tabla recomendaciones_paquetes
INSERT INTO recomendaciones_paquetes (id_lugar, lugar_recomendado) VALUES
(1, 2),
(1, 3),
(2, 4),
(3, 5),
(4, 1);

-- Inserciones para la tabla reporte_registros_mensuales
INSERT INTO reporte_registros_mensuales (anio, mes, total_registros) VALUES
(2024, 1, 100),
(2024, 2, 150),
(2024, 3, 200),
(2024, 4, 250),
(2024, 5, 300);

-- Inserciones para la tabla auditoria_ddl
INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario) VALUES
('Inserción de datos', 'municipio', 1),
('Actualización de datos', 'usuarios', 1),
('Eliminación de datos', 'lugar_turistico', 2),
('Inserción de datos', 'reseña', 3),
('Modificación de datos', 'actividad', 4);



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




-- VISTAS DE LA BASE DE DATOS
-- Vista de lugares por rango de costos
CREATE VIEW LugaresPorRangoCostos AS
SELECT 
    lt.id_lugar, 
    lt.nombre_lugar, 
    MIN(a.costo) AS costo_minimo, 
    MAX(a.costo) AS costo_maximo
FROM 
    lugar_turistico lt
LEFT JOIN 
    actividad a ON lt.id_lugar = a.id_lugar
GROUP BY 
    lt.id_lugar, lt.nombre_lugar;

-- Vista de cantidad de actividades por lugar turístico
CREATE VIEW CantidadActividadesPorLugar AS
SELECT 
    lt.id_lugar, 
    lt.nombre_lugar, 
    COUNT(a.id_actividad) AS cantidad_actividades
FROM 
    lugar_turistico lt
LEFT JOIN 
    actividad a ON lt.id_lugar = a.id_lugar
GROUP BY 
    lt.id_lugar, lt.nombre_lugar;

-- Vista de municipios con mayor cantidad de lugares turísticos
CREATE VIEW MunicipiosConMasLugares AS
SELECT 
    m.id_municipio, 
    m.nombre_municipio, 
    COUNT(lt.id_lugar) AS cantidad_lugares
FROM 
    municipio m
LEFT JOIN 
    lugar_turistico lt ON m.id_municipio = lt.id_municipio
GROUP BY 
    m.id_municipio, m.nombre_municipio
ORDER BY 
    cantidad_lugares DESC;

-- Vista de actividades más económicas por lugar turístico
CREATE VIEW ActividadesMasEconomicasPorLugar AS
SELECT 
    lt.id_lugar, 
    lt.nombre_lugar, 
    a.id_actividad, 
    a.nombre_actividad, 
    MIN(a.costo) AS costo_minimo
FROM 
    lugar_turistico lt
LEFT JOIN 
    actividad a ON lt.id_lugar = a.id_lugar
GROUP BY 
    lt.id_lugar, lt.nombre_lugar, a.id_actividad, a.nombre_actividad;

-- Vista de lugares turísticos con actividades económicas
CREATE VIEW LugaresConActividades AS
SELECT 
    lt.id_lugar, 
    lt.nombre_lugar, 
    a.id_actividad, 
    a.nombre_actividad, 
    a.costo
FROM 
    lugar_turistico lt
JOIN 
    actividad a ON lt.id_lugar = a.id_lugar;

-- Vista de actividades con reseñas y usuarios
CREATE VIEW ActividadesConResenasYUsuarios AS
SELECT 
    a.id_actividad, 
    a.nombre_actividad, 
    lt.nombre_lugar, 
    r.calificacion, 
    r.comentario, 
    u.nombre_usuario, 
    u.email
FROM 
    actividad a
JOIN 
    lugar_turistico lt ON a.id_lugar = lt.id_lugar
LEFT JOIN 
    reseña r ON r.id_lugar = lt.id_lugar
LEFT JOIN 
    usuarios u ON r.id_usuario = u.id_usuario
ORDER BY 
    lt.nombre_lugar, a.nombre_actividad;

-- Vista reporte de actividades y sus historiales de reseñas
CREATE VIEW ReporteActividadesConHistorial AS
SELECT 
    a.id_actividad, 
    a.nombre_actividad, 
    lt.nombre_lugar, 
    hr.comentario_anterior, 
    hr.comentario_nuevo, 
    hr.fecha_cambio
FROM 
    actividad a
JOIN 
    lugar_turistico lt ON a.id_lugar = lt.id_lugar
LEFT JOIN 
    reseña r ON r.id_lugar = lt.id_lugar -- Relación corregida
LEFT JOIN 
    historial_reseñas hr ON hr.id_resena = r.id_resena
ORDER BY 
    lt.nombre_lugar, a.nombre_actividad, hr.fecha_cambio;



-- Trigger para insertar recomendaciones basadas en el municipio
DELIMITER //

CREATE TRIGGER insert_lugar
AFTER INSERT ON lugar_turistico
FOR EACH ROW
BEGIN
    -- Insertar nuevas recomendaciones basadas en el municipio del lugar recién insertado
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

-- Trigger para historial de reseñas
DELIMITER //

CREATE TRIGGER after_update_reseña
AFTER UPDATE ON reseña
FOR EACH ROW
BEGIN
    -- Insertar los cambios en el historial solo si hubo un cambio en el comentario
    IF OLD.comentario != NEW.comentario THEN
        INSERT INTO historial_reseñas (id_resena, comentario_anterior, comentario_nuevo)
        VALUES (OLD.id_resena, OLD.comentario, NEW.comentario);
    END IF;
END //

DELIMITER ;

-- Trigger para insertar auditoría después de agregar actividades
DELIMITER $$

CREATE TRIGGER after_insert_actividad
AFTER INSERT ON actividad
FOR EACH ROW
BEGIN
    DECLARE nombreMunicipio VARCHAR(100);

    -- Obtener el nombre del municipio basado en el lugar turístico
    SELECT m.nombre_municipio
    INTO nombreMunicipio
    FROM lugar_turistico lt
    JOIN municipio m ON lt.id_municipio = m.id_municipio
    WHERE lt.id_lugar = NEW.id_lugar
    LIMIT 1;

    -- Verificar si se encontró un municipio
    IF nombreMunicipio IS NOT NULL THEN
        -- Insertar en la auditoría
        INSERT INTO auditoria_ddl (evento, tabla_afectada)
        VALUES (
            'INSERT ACTIVIDAD', 
            CONCAT('Actividad agregada en ', nombreMunicipio, ' para ', NEW.nombre_actividad)
        );
    ELSE
        -- Manejo opcional si no se encuentra un municipio
        INSERT INTO auditoria_ddl (evento, tabla_afectada)
        VALUES (
            'INSERT ACTIVIDAD',
            CONCAT('Actividad agregada para ', NEW.nombre_actividad, ' sin municipio asociado')
        );
    END IF;
END $$

DELIMITER ;
