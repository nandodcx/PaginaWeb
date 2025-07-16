-- Tabla municipio
CREATE TABLE municipio (
  id_municipio INT(11) NOT NULL AUTO_INCREMENT,
  nombre_municipio VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (id_municipio)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla lugar_turistico
CREATE TABLE `lugar_turistico` (
  `id_lugar` int(11) NOT NULL AUTO_INCREMENT,
  `id_municipio` int(11) DEFAULT NULL,
  `nombre_lugar` varchar(100) DEFAULT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `horarios` datetime DEFAULT NULL,
  `costo_entrada` decimal(5,2) DEFAULT NULL,
  `imagen` varchar(256) NOT NULL,
  PRIMARY KEY (`id_lugar`),
  CONSTRAINT fk_lugar_municipio FOREIGN KEY (`id_municipio`) REFERENCES `municipio`(`id_municipio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla usuarios
CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `numero_de_telefono` varchar(15) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol_usuario` enum('usuario', 'admin') NOT NULL DEFAULT 'usuario',
  PRIMARY KEY (`id_usuario`)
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
  nombre_actividad VARCHAR(100) DEFAULT NULL,
  descripcion_actividad TEXT DEFAULT NULL,
  link_lugar varchar(255) DEFAULT NULL,
  imagen varchar(255) DEFAULT NULL
  PRIMARY KEY (id_actividad),
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla hospedaje
CREATE TABLE `hospedaje` (
  `id_hotel` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_hotel` varchar(100) NOT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `link_ubicacion` varchar(255) DEFAULT NULL,
  `imagenes` varchar(256) NOT NULL,
  PRIMARY KEY (`id_hotel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- Tabla comida
CREATE TABLE `comida` (
  `id_lugar_comida` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_lugar` varchar(100) NOT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `link_lugar` varchar(255) DEFAULT NULL,
  `imagenes` varchar(256) NOT NULL,
  PRIMARY KEY (`id_lugar_comida`)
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


