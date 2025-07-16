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
    reseña r ON r.id_lugar = lt.id_lugar
LEFT JOIN 
    historial_reseñas hr ON hr.id_resena = r.id_resena
ORDER BY 
    lt.nombre_lugar, a.nombre_actividad, hr.fecha_cambio;
