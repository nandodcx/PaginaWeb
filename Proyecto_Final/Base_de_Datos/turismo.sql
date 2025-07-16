-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2024 a las 18:45:19
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `turismo`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `actualizar_lugar_turistico` (IN `p_id_lugar` INT, IN `p_id_municipio` INT, IN `p_nombre_lugar` VARCHAR(100), IN `p_descripcion_lugar` TEXT, IN `p_direccion` TEXT, IN `p_horarios` VARCHAR(100), IN `p_costo_entrada` DECIMAL(10,2), IN `p_id_usuario` INT)   BEGIN
    -- Actualizar el lugar turístico
    UPDATE lugar_turistico
    SET 
        id_municipio = p_id_municipio,
        nombre_lugar = p_nombre_lugar,
        descripcion_lugar = p_descripcion_lugar,
        direccion = p_direccion,
        horarios = p_horarios,
        costo_entrada = p_costo_entrada
    WHERE id_lugar = p_id_lugar;

    -- Registrar en la auditoría
    INSERT INTO auditoria_ddl (evento, tabla_afectada, id_usuario)
    VALUES ('Actualización de lugar turístico', 'lugar_turistico', p_id_usuario);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `obtener_promedio_calificaciones` (IN `p_id_lugar` INT, OUT `p_promedio` DECIMAL(3,2))   BEGIN
    SELECT AVG(calificacion) INTO p_promedio
    FROM reseña
    WHERE id_lugar = p_id_lugar;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad`
--

CREATE TABLE `actividad` (
  `id_actividad` int(11) NOT NULL,
  `nombre_actividad` varchar(100) DEFAULT NULL,
  `descripcion_actividad` text DEFAULT NULL,
  `link_ubicacion` varchar(255) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `actividad`
--

INSERT INTO `actividad` (`id_actividad`, `nombre_actividad`, `descripcion_actividad`, `link_ubicacion`, `imagen`) VALUES
(13, 'Parque Nacional Mexiquillo', 'Es un destino ideal para los amantes de la naturaleza, donde se pueden realizar actividades como senderismo, ciclismo de montaña, campismo, escalada, kayak, pesca, y recorridos por cascadas y ríos.', 'https://maps.app.goo.gl/zEzzeCKujsyhyE2D9', 'SenderMexiquillo.jpg'),
(14, 'Zona del Silencio', 'Es un muy buen lugar único para excursiones guiadas, observación de fenómenos naturales y astronómicos, así como la exploración de flora y fauna endémica.', 'https://maps.app.goo.gl/roSrFb5RN9X7XU7P6', 'ZonaSil.jpg'),
(15, 'Puente de Ojuela', 'Es un histórico puente colgante que ofrece vistas espectaculares, además de recorridos guiados por antiguas minas y su interesante historia.', 'https://maps.app.goo.gl/7HJ2uHY6dB38y7Cd6', 'PuenteOjuela.jpg'),
(16, 'Centro Histórico de Durango', 'Es un muy buen espacio cultural con museos, calles coloniales, tours para conocer monumentos como la Catedral, y una oferta gastronómica única.', 'https://maps.app.goo.gl/ZjiGjNEL9aU5BG818', 'CentroHist.jpg'),
(17, 'Paseo al Viejo Oeste', 'Disfruta de espectáculos temáticos, paseos en carreta, simulaciones de tiroteos y recorridos por sets de películas.', 'https://maps.app.goo.gl/9WRAArZAtFX3CSn86', 'PaseoViejo.jpg'),
(18, 'Cascada El Saltito', 'Es un lugar ideal para senderismo, picnics, observación de la cascada y fotografía en un entorno natural.', 'https://maps.app.goo.gl/DqnaUfNKXSBjkUGV9', 'SaltitoDgo.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_ddl`
--

CREATE TABLE `auditoria_ddl` (
  `id_auditoria` int(11) NOT NULL,
  `evento` varchar(255) NOT NULL,
  `tabla_afectada` varchar(255) NOT NULL,
  `fecha_evento` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `auditoria_ddl`
--

INSERT INTO `auditoria_ddl` (`id_auditoria`, `evento`, `tabla_afectada`, `fecha_evento`, `id_usuario`) VALUES
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:06:46', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:07:01', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:07:33', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:12:51', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:13:06', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:19:24', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:25:46', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:34:57', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:44:09', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 01:44:23', NULL),
(0, 'Actualización de lugar turístico', 'lugar_turistico', '2024-11-29 14:02:43', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comida`
--

CREATE TABLE `comida` (
  `id_lugar_comida` int(11) NOT NULL,
  `nombre_lugar` varchar(100) NOT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `link_lugar` varchar(255) DEFAULT NULL,
  `imagenes` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `comida`
--

INSERT INTO `comida` (`id_lugar_comida`, `nombre_lugar`, `descripcion_lugar`, `link_lugar`, `imagenes`) VALUES
(1, 'Restaurante La Costa, Parque Nacional Mexiquillo', 'El restaurante La Costa, ubicado cerca del Parque Nacional Mexiquillo, es parte del Hostal Mexiquillo y se especializa en ofrecer platillos tradicionales de la región duranguense. Sus recetas destacan por ser preparadas en estufas de leña y cazuelas de barro, lo que da un sabor auténtico a su comida. Entre sus especialidades están el caldillo durangueño, la discada, el asado de bodas y los tacos de carne asada. También cuentan con opciones como gorditas rellenas, mole rojo, y bebidas como café de olla y aguas frescas de temporada.', 'https://g.co/kgs/CNQhM7i', 'Lacosta_mexiquillo.png'),
(2, 'Restaurante Casa Raquel, Parque Nacional Mexiquillo', 'El restaurante La Casa Raquel, ubicado en las cercanías de Mexiquillo, Durango, ofrece una experiencia acogedora para los visitantes del parque. Este establecimiento es conocido por su atención cálida y ambiente familiar, además de destacar en la preparación de platillos mexicanos tradicionales. Su cercanía al parque lo convierte en una opción ideal para quienes buscan complementar su visita con una buena comida. Algunos visitantes elogian la frescura de los ingredientes y la presentación de los platos, lo que resalta el toque auténtico y hogareño del lugar.', 'https://g.co/kgs/dFJvsqG', 'casaraquel_mexiquillo.png'),
(3, 'Restaurante El Lejano Oriente, Puente de Ojuela', 'Cerca del Puente de Ojuela, en Mapimí, una opción popular es el restaurante El Lejano Oriente, que ofrece platillos típicos de la región, como caldos de res y enchiladas, preparados con un toque casero y tradicional. Este lugar tiene más de 50 años de experiencia y está ubicado a unas pocas cuadras de la Plaza de Armas de Mapimí, lo que lo convierte en un excelente punto para disfrutar de la gastronomía local antes o después de visitar el puente.', 'https://g.co/kgs/aRrvLnT', 'ElLejanoOrientePuenteOjuela.png'),
(4, 'Restaurante Costa Nova, Centro Histórico de Durango', 'Este restaurante ofrece una experiencia gastronómica basada en mariscos frescos. Su menú incluye ceviches, tacos de camarón, tostadas de atún y pescados al gusto, todo en un entorno inspirado en la costa. Es perfecto para quienes buscan sabores frescos en un ambiente relajado y decorado con estilo náutico.', 'https://g.co/kgs/wDiB59N', 'CasaNovaCentrohisDur.png'),
(5, 'Restaurante Bar Q4tro, Centro Histórico de Durango', 'Situado en una zona exclusiva de Durango, este restaurante combina un ambiente elegante y moderno con una experiencia gastronómica de alto nivel. Su menú ofrece una fusión de sabores internacionales, con platillos como rib-eye al grill, risotto de mariscos y pizzas artesanales. Es perfecto para una cena elegante o una ocasión especial, y su carta de cocteles sofisticados complementa la experiencia.', 'https://g.co/kgs/1o1sdXk', 'Q4troCentroHistorico.png'),
(6, 'Restaurante Mendoza, Museo Francisco Villa', 'Este restaurante es un establecimiento conocido por su fusión de cocina tradicional duranguense con opciones creativas. Ofrecen platillos como el asado duranguense, cazuela de borrego, y sopes de asado, en un ambiente artístico que también funciona como una galería. Es un lugar ideal para disfrutar de la gastronomía local con un toque innovador.', 'https://g.co/kgs/Mb2E6Y8', 'MendozaFranciscoVillaMuseo.png'),
(7, 'Restaurante Esquilón, Museo Francisco Villa', 'Esquilón es un restaurante en Durango que ofrece un menú variado que combina la cocina local con toques internacionales. Su ambiente relajado lo hace perfecto para disfrutar de platillos como omelettes rancheros, enchiladas, tiraditos y mariscos frescos. El restaurante destaca por su versatilidad, ya que tiene opciones para todos los gustos, desde desayunos hasta cenas ligeras. Es un lugar ideal para quienes buscan una experiencia gastronómica casual y sabrosa.', 'https://g.co/kgs/r3Ze2qR', 'EsquilonMuseoVilla.png'),
(8, 'Restaurante Gorditas Gabino, Mirador del Cerro de los Remedios', 'Este restaurante es conocido por su comida tradicional mexicana, destacando sus gorditas rellenas de varios guisos, desde chicharrón prensado hasta carnitas. El ambiente es informal y acogedor, ideal para disfrutar de comida casera en un entorno sencillo pero agradable.', 'https://g.co/kgs/AykUw9N', 'GorditasGabinoCerroRemedios.png'),
(9, 'Restaurante Santa Fortuna Panaderia y Café, Parque Guadiana', 'Es un restaurante acogedor en Durango, especializado en café de alta calidad y desayunos frescos. Es ideal para aquellos que disfrutan de un ambiente relajado y familiar, donde pueden disfrutar de una variedad de platillos ligeros, como panecillos, pasteles y opciones de desayuno mexicanas. Es el lugar perfecto para comenzar el día con un buen café y algo delicioso para acompañar.', 'https://g.co/kgs/4sAifS3', 'SantaFortunaParqueGuadiana.png'),
(10, 'Restaurante Hacienda de los Morales, Presa Garabitos', 'Aunque más alejado, este lugar es ideal para disfrutar de la comida tradicional mexicana con un toque sofisticado. Conocido por sus mariscos frescos y su ambiente acogedor, es un lugar que muchos prefieren cuando buscan una comida auténtica en la región.', 'https://g.co/kgs/7ybqbjE', 'HaciendaMoralesPresaGara.png'),
(11, 'Restaurante Gorditas Doña Aleja, Parque del Rio Nombre de Dios', 'Es un restaurante tradicional que ha sido popular durante más de 60 años en Durango. Este establecimiento se destaca por sus deliciosas gorditas de maíz y harina, con una variedad de rellenos que incluyen chicharrón, rajas con queso, carne deshebrada, moronga y frijoles. Además, ofrecen quesadillas y burritos a precios muy accesibles. Es un lugar familiar, muy frecuentado tanto por locales como por turistas, y es reconocido por la sazón casera que ha cautivado a varias generaciones.', 'https://g.co/kgs/sTpLnsF', 'GorditasDoñaRioPark.png'),
(12, 'Restaurante Burros El Nacho, Hacienda la Ferrería', 'Es un restaurante informal, famoso por sus tacos, filete guisado y carne asada. La comida es tradicional y casera, con un enfoque en platillos sencillos pero sabrosos. Es un buen lugar para disfrutar de una comida en un ambiente relajado.', 'https://g.co/kgs/WVCzu3H', 'BurroselNachoHciendaFerr.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_reseñas`
--

CREATE TABLE `historial_reseñas` (
  `id_historial` int(11) NOT NULL,
  `id_resena` int(11) DEFAULT NULL,
  `comentario_anterior` text DEFAULT NULL,
  `comentario_nuevo` text DEFAULT NULL,
  `fecha_cambio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hospedaje`
--

CREATE TABLE `hospedaje` (
  `id_hotel` int(11) NOT NULL,
  `nombre_hotel` varchar(100) NOT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `link_ubicacion` varchar(255) DEFAULT NULL,
  `imagenes` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `hospedaje`
--

INSERT INTO `hospedaje` (`id_hotel`, `nombre_hotel`, `descripcion_lugar`, `link_ubicacion`, `imagenes`) VALUES
(1, 'Hotel y Cabañas Jardín de Piedra, Parque Nacional Mexiquillo', 'Este sitio destaca por sus impresionantes paisajes, con formaciones rocosas únicas que se asemejan a un \"jardín de piedras\" debido a su origen volcánico. Además, cuenta con bosques vírgenes, cascadas espectaculares como la de Mexiquillo de 20 metros de altura, y diversos ríos y lagos donde se pueden practicar actividades como kayak, pesca y paseos en lancha.', 'https://maps.app.goo.gl/CE6diLN7SrjQnJZ96', 'cabañasjardinMexiquillo.jpg'),
(2, 'Hotel Pueblo de Madera, Parque Nacional Mexiquillo', 'Es un espacio turístico diseñado para ofrecer una experiencia cálida y rústica en un entorno rodeado de naturaleza. Su arquitectura suele estar inspirada en las cabañas tradicionales, utilizando madera como material predominante para crear una atmósfera acogedora y auténtica. El hotel está pensado para aquellos que buscan desconectarse del estrés urbano y disfrutar de un ambiente tranquilo, ya sea en familia, pareja o con amigos.', 'https://maps.app.goo.gl/nE923ahxHnGLxrZe7', 'PuebloMaderaMwxiquillo.jpg'),
(3, 'Hotel Boutique Casona Los Pavorreales, Puente de Ojuela', 'Este alojamiento se caracteriza por su diseño que mezcla elementos modernos y antiguos, ofreciendo un ambiente cálido y atractivo. Las habitaciones destacan por su limpieza, comodidad y decoración con atención al detalle. El hotel cuenta con servicios como WiFi gratuito, habitaciones familiares, y admite mascotas sin costo adicional.', 'https://maps.app.goo.gl/z5eKsuC9z7fggd5cA', 'CasonaLosPavoPuenteOjuela.jpg'),
(4, 'Hotel Casa Ma Elena, Puente de Ojuela', 'Ofrece una opción de hospedaje sencilla y cómoda para quienes visitan la región. Este hotel es conocido por su ubicación estratégica, cerca de atracciones turísticas como el Puente de Ojuela, un histórico puente colgante, y otros sitios de interés como la antigua ciudad minera. El hotel brinda un ambiente acogedor con los servicios básicos, siendo una opción popular para quienes desean explorar la historia y la cultura local, como el pueblo fantasma de Ojuela o las antiguas minas.', 'https://maps.app.goo.gl/AnNhUSrr2S43aMKdA', 'CasaMaElenaPuenteOjuela.jpg'),
(5, 'Hotel Roma, Centro Histórico de Durango', 'Este hotel se destaca por su arquitectura tradicional y su ambiente acogedor, ofreciendo una estancia cómoda para los visitantes que desean explorar la ciudad. A menudo, se destaca por su proximidad a varios puntos turísticos importantes de la ciudad, como la Plaza de Armas, la Catedral Basílica Menor, y otros lugares históricos y culturales que dan una rica experiencia de la ciudad.', 'https://maps.app.goo.gl/1tyrYxnAC6Q1Uek96', 'HotelRomaCentroHistorico.jpg'),
(6, 'Hotel Posada San Agustin, Centro Histórico de Durango', 'Este hotel combina la arquitectura colonial con comodidades modernas, ofreciendo a los visitantes una experiencia auténtica en un entorno pintoresco. Sus instalaciones están rodeadas de edificios históricos, lo que lo convierte en un punto de partida ideal para explorar la ciudad. Además, el hotel cuenta con habitaciones confortables y un servicio amable, lo que lo convierte en una excelente opción para quienes desean disfrutar de la belleza y el ambiente del Centro Histórico de Durango, cerca de plazas, museos y sitios de interés turístico.', 'https://maps.app.goo.gl/2xFsvXKJxTkqGRrJA', 'PosadaSanAgustinCentroHistorico.jpg'),
(7, 'Mision Express Durango, Museo Francisco Villa', 'Ofrece una estancia cómoda y conveniente tanto para viajeros de negocios como para turistas. Entre los servicios que ofrece se incluyen WiFi gratuito, habitaciones con aire acondicionado, estacionamiento sin costo adicional, y un gimnasio. Además, dispone de un centro de negocios, salones de reuniones y áreas verdes para el descanso de los huéspedes. El hotel cuenta con varias opciones de habitaciones, desde estándar hasta suites de lujo, que incluyen comodidades como microondas y refrigeradores.', 'https://maps.app.goo.gl/PWjBwW4DHL5byibFA', 'ExxpreerssFDurango.jpg'),
(8, 'Hotel Victoria Express, Museo Francisco Villa', 'Este hotel ofrece una variedad de servicios como habitaciones modernas, equipadas con comodidades para asegurar una estancia placentera, como Wi-Fi, aire acondicionado y televisión por cable. Además, cuenta con un restaurante y diversas áreas comunes para los huéspedes. La cercanía al Museo Francisco Villa es una de las grandes ventajas para quienes desean explorar este importante sitio histórico.', 'https://maps.app.goo.gl/soRxKETZF9RdFA85A', 'VictotiaExpressMuseoFranc.jpg'),
(9, 'Fiesta Inn Durango, Paseo al Viejo Oeste', 'Este hotel se destaca por ofrecer servicios cómodos y modernos, ideales tanto para viajeros de negocios como para aquellos que visitan la ciudad por placer. Cuenta con una amplia gama de instalaciones, incluyendo habitaciones bien equipadas con aire acondicionado, Wi-Fi gratuito, televisión de pantalla plana y escritorios de trabajo. Además, tiene un restaurante que ofrece opciones de comida internacional y mexicana, una piscina al aire libre, gimnasio y un centro de negocios.', 'https://maps.app.goo.gl/9YBZWH7EZhDrBoug6', 'FiestaInnPaseoOeste.jpg'),
(10, 'Uraján de Luna Hotel Boutique & SPA, Parque del Rio Nombre de Dios', 'El Hotel Urajan de Luna se encuentra en Nombre de Dios, Durango, México. Este hotel destaca por su ambiente acogedor y cómodo, ofreciendo una variedad de servicios para satisfacer a los huéspedes. Su ubicación es estratégica, ya que se sitúa cerca de atracciones turísticas importantes de la región, lo que permite a los visitantes explorar fácilmente los sitios de interés.', 'https://maps.app.goo.gl/4K6FgLqxDdCAgh6K6', 'UrajandeLuinaParqueRio.png'),
(11, 'Hotel \"El Rincón de Jesusita\", Parque Guadiana', 'El Hotel El Rincón de Jesusita se encuentra en el centro de Durango, cerca de la Catedral y el Museo Pancho Villa. Ofrece un ambiente acogedor con habitaciones familiares, Wi-Fi gratuito y recepción 24 horas, siendo ideal para quienes desean explorar la ciudad.', 'https://www.google.com/travel/search?ts=CAESCAoCCAMKAggDGhwSGhIUCgcI6A8QCxgbEgcI6A8QCxgcGAEyAhAAKgcKBToDTVhO&qs=CAEyE0Nnb0lwTTNfbXNyb3Q2QmlFQUU4CkIJEew3c-P-ucl2QgkRzCHrLSk1tltCCRG8XvmdBhPFW1pUCAEyUKoBTRABKgsiB2hvdGVsZXMoDjIfEAEiG9lV96Yf_8G6ktjiCppJ2LgNcJ6', 'RinconJesusitaParqueGuadiana.png'),
(12, 'Hotel Gobernador, Mirador del Cerro de los Remedios', 'El Hotel Gobernador en Durango es un establecimiento de estilo colonial, ideal tanto para viajeros de negocios como para turistas. Se encuentra a solo unos minutos a pie de la Plaza de Armas y del Parque Jardín Morelos, lo que lo convierte en una opción céntrica y cómoda. El hotel ofrece habitaciones con aire acondicionado, televisión de pantalla plana, y vistas al jardín. Además, cuenta con Wi-Fi gratuito, estacionamiento privado, y varios restaurantes, incluyendo uno especializado en comida internacional.', 'https://maps.app.goo.gl/Wp7BPhh6TTV8M3KTA', 'HotelGobernadorCerroMirador.jpg'),
(13, 'Hotel Restaurant Posada De María, Presa Garabitos', 'El Hotel Restaurant Posada de María es un hotel boutique y spa ubicado en el Centro Histórico de Durango. Ofrece habitaciones elegantes con aire acondicionado, baños privados y comodidades como televisión de pantalla plana y armarios. Entre sus servicios destacan una piscina al aire libre, sauna, gimnasio y jardín, además de un restaurante que sirve desayuno americano diariamente. Es ideal para parejas por su ambiente romántico y ubicación cercana a la Catedral de Durango y el Museo Pancho Villa.', 'https://maps.app.goo.gl/oa6JL36XLdam5w8Y7', 'PosadaMariaPresaGarabitos.png'),
(14, 'Hotel Boutique Montesión, Hacienda la Ferreria', 'Ofrece una experiencia eco-turística única. Este hotel ha sido construido con materiales tradicionales como madera, piedra y adobe, lo que le da un ambiente rústico pero moderno, en plena armonía con la naturaleza de la Sierra de Durango. Cuenta con 26 habitaciones confortables, cada una equipada con calefacción de leña y baños con tina, ideales para descansar. Además, el hotel ofrece diversas actividades recreativas para toda la familia, como talleres de pan artesanal y un temazcal spa para relajación.', 'https://maps.app.goo.gl/QUNN9auZk1den3vZ9', 'MontensionHciendaFerreria.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lugar_turistico`
--

CREATE TABLE `lugar_turistico` (
  `id_lugar` int(11) NOT NULL,
  `id_municipio` int(11) DEFAULT NULL,
  `nombre_lugar` varchar(100) DEFAULT NULL,
  `descripcion_lugar` text DEFAULT NULL,
  `descripcion_llegada` text DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `horarios` datetime DEFAULT NULL,
  `costo_entrada` decimal(5,2) DEFAULT NULL,
  `imagen` varchar(256) NOT NULL,
  `imagen_fondo` varchar(256) DEFAULT NULL,
  `imagen_lug` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `lugar_turistico`
--

INSERT INTO `lugar_turistico` (`id_lugar`, `id_municipio`, `nombre_lugar`, `descripcion_lugar`, `descripcion_llegada`, `direccion`, `horarios`, `costo_entrada`, `imagen`, `imagen_fondo`, `imagen_lug`) VALUES
(1, 1, 'Parque Nacional Mexiquillo', 'El parque tiene una extensión de 13.475 hectáreas, de las cuales 152.75 hectáreas son de bosque virgen como reserva ecológica. A través del parque pueden encontrarse cascadas, un sistema de barrancas, túneles, numerosas formaciones rocosas y un tupido bosque de coníferas con especies endémicas de la región como el Pinus durangensis y el Pinus engelmannii', 'Se ubica en Pueblo Nuevo, Durango. Para llegar, toma la carretera Durango-Mazatlán y sigue las señales hacia Mexiquillo. Este destino es ideal para quienes disfrutan de la naturaleza y actividades al aire libre como senderismo y ciclismo de montaña.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.7392296868543!2d-105.6788205!3d23.7210046!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869922422ca2aac3%3A0xf79e5263228e7410!2sParque%20Natural%20Mexiquillo!5e0!3m2!1ses-419!2smx!4v1732633349631!5m2!1ses-419!2smx', NULL, 25.00, 'mexiquillo_mosaico.jpg', 'parqueNacionalMexiquillo.png', 'mexiquillo.png'),
(2, 2, 'Zona del Silencio', 'Densos y oscuros nubarrones de aspecto sobrecogedor cubren el cielo. Llevados por el viento se desgarran dejando pequeños claros por los que se filtra la brillante luz de las estrellas y el fugaz resplandor de un aerolito que cruza la bóveda celeste. Si llega a caer un aguacero, no se podrá salir del desierto en varios días.', 'Localizada entre Durango, Coahuila y Chihuahua. Desde Durango, dirígete hacia Mapimí y sigue los caminos locales que conducen a este místico lugar famoso por sus fenómenos naturales.', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7450579.155690618!2d-109.6310857!3d24.2425446!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8692100979d193b1%3A0x4cf8cb2c3e585eaf!2s35296%20Zona%20del%20Silencio%2C%20Dgo.!5e0!3m2!1ses-419!2smx!4v1732633469820!5m2!1ses-419!2smx', NULL, 0.00, 'zona_silencio_mosaico.jpg', 'zona_silencio_ficha.jpg', 'zona_silencio_mosaico45342432.png'),
(3, 2, 'Puente de Ojuela', 'Entre las maravillas que atesora el Pueblo Mágico de Mapimí, encontramos su pasado minero, el cual se narra a través de vestigios que recrean una atmósfera fantasmagórica. Un espacio suspendido en el tiempo, que da nombre al camino que permite arribar hasta su encuentro: el famoso Puente de Ojuela', 'En Mapimí, Durango. Sigue la carretera hacia Mapimí y toma el desvío hacia el puente. Una vez en el sitio, explora este puente colgante icónico con vistas impresionantes.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28732.806973134233!2d-103.82435103802341!3d25.816738530821343!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8691cd66414419ed%3A0x82fd5adc538609c7!2sPuente%20de%20Ojuela!5e0!3m2!1ses-419!2smx!4v1732633728557!5m2!1ses-419!2smx', NULL, 120.00, 'puente_mosaico1.jpeg', 'puente_mosaico.jpg', 'puente_ojuela.png'),
(4, 3, 'Centro Histórico de Durango', 'En esta área se encuentran edificaciones de estilo colonial, neoclásico, barroco y neogótico abarcando una área de 1.75 kilómetros cuadrados formada por ciento cuarenta y dos manzanas que comprenden alrededor de 747 edificios construidos desde la fundación de la ciudad hasta el siglo XIX convirtiéndose así en el centro histórico más grande del norte de México. Entre los edificios que destacan están la Catedral de la Inmaculada Concepción, los Templos de San Juan Bautista de Analco, Santa Ana o San Juan de los Lagos en el ámbito religioso.', 'Ubicado en el corazón de la ciudad. Puedes llegar fácilmente a pie, en transporte público o en coche. La zona ofrece una gran variedad de edificios históricos, museos y restaurantes.', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d29155.458856865924!2d-104.5647258!3d24.0158141!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869bc971e40b9c21%3A0x25987606480e50f2!2sCoraz%C3%B3n%20de%20Durango!5e0!3m2!1ses-419!2smx!4v1732633775195!5m2!1ses-419!2smx', NULL, 0.00, 'centro_durango_mosaico1.jpg', 'centro_durango_ficha.jpg', 'centro_Historico.png'),
(5, 3, 'Museo Francisco Villa', 'También conocido como Palacio de Zambrano, se inició su construcción en 1795 y fue concluido cerca de los años 1800. Dicha edificación también albergó por 194 años el Palacio de Gobierno (1816-2010).', 'En el centro de la ciudad de Durango. Llega caminando desde la Plaza de Armas o en transporte público. Este museo está dedicado a la vida del famoso revolucionario.', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3644.210306470373!2d-104.6709143!3d24.0236479!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869bc817e5d113ff%3A0x41d007f83c7f7d43!2sMuseo%20Francisco%20Villa!5e0!3m2!1ses-419!2smx!4v1732633835155!5m2!1ses-419!2smx', NULL, 25.00, 'francisco_villa.jpg', 'museo_fran.png', 'francisco_Villa.png'),
(6, 3, 'Paseo al Viejo Oeste', 'Durango tiene en su historia más de 150 largometrajes filmados en territorio estatal, en diversas locaciones entre las que destaca Paseo del Viejo Oeste. Escenario de decenas de películas, se construyó en la década de los sesentas, y fue hasta 1971 cuando se filmó la primera producción grande llamada “Odio en las Praderas” con Sidney Portier y Harry Belafonte.', 'A las afueras de la ciudad de Durango. Toma la carretera hacia Mazatlán y sigue las indicaciones. Es un set de películas ideal para los amantes del cine y el Viejo Oeste.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3641.7506819919!2d-104.70068402496547!3d24.110261674866543!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869bc96d7a9c5fcf%3A0xe24c5e8385aa91f9!2sPaseo%20del%20Viejo%20Oeste!5e0!3m2!1ses-419!2smx!4v1732634130043!5m2!1ses-419!2smx', NULL, 55.00, 'viejo_oeste_mosaico1.jpg', 'viejo_oeste_mosaico.jpeg', 'viejo_oeste.png'),
(7, 4, 'Cascada el Saltillo', 'Ubicado a 53 km al sureste de la ciudad de Durango, en el municipio de Nombre de Dios, se encuentra El Saltito, un pequeño salto de agua que sorprende a quienes lo visitan. Con una altura de 20 metros, este impresionante salto de agua ofrece un espectáculo visual y sonoro que cautiva los sentidos.', 'A unos 40 kilómetros de Durango, en la carretera a Mazatlán. Toma el desvío señalizado hacia las cascadas, un lugar perfecto para disfrutar del paisaje y relajarse.', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d116689.75625380309!2d-104.4643543!3d23.9408111!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869ba0caddfd8f3b%3A0x4b298f1e7763a388!2sEl%20Saltito!5e0!3m2!1ses-419!2smx!4v1732634169601!5m2!1ses-419!2smx', '0000-00-00 00:00:00', 20.00, 'saltillo_mosaico1.jpg', 'Saltito.png', 'saltito.png'),
(8, 3, 'Mirador del Cerro de los Remedios 2', 'El lugar cuenta con un teleférico que parte desde la estación ubicada en el centro histórico de Victoria de Durango para llegar hasta la cima del cerro donde se encuentra el mirador. Una vez arriba, el visitante podrá admirar el templo dedicado a Nuestra Señora de los Remedios.', 'Ubicado en el centro de la ciudad de Durango. Sube en auto o caminando por los accesos designados para disfrutar de una vista panorámica de la ciudad.', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3644.23573556967!2d-104.6854293!3d24.0227509!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x869bc86ab7938b25%3A0xe8fbc9242cd076f!2sMirador%20de%20Los%20Remedios!5e0!3m2!1ses-419!2smx!4v1732634203093!5m2!1ses-419!2smx', '0000-00-00 00:00:00', 60.00, 'mirador_mosaico1.jpg', 'mirador_ficha.jpg', 'mirador_mosaico.jpg');

--
-- Disparadores `lugar_turistico`
--
DELIMITER $$
CREATE TRIGGER `insert_lugar` AFTER INSERT ON `lugar_turistico` FOR EACH ROW BEGIN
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
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipio`
--

CREATE TABLE `municipio` (
  `id_municipio` int(11) NOT NULL,
  `nombre_municipio` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `municipio`
--

INSERT INTO `municipio` (`id_municipio`, `nombre_municipio`) VALUES
(1, 'El Mezquital'),
(2, 'Mapimí'),
(3, 'Durango'),
(4, 'Nombre de Dios');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `municipiosconmaslugares`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `municipiosconmaslugares` (
`id_municipio` int(11)
,`nombre_municipio` varchar(100)
,`cantidad_lugares` bigint(21)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `municipiosylugares`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `municipiosylugares` (
`nombre_municipio` varchar(100)
,`id_lugar` int(11)
,`id_municipio` int(11)
,`nombre_lugar` varchar(100)
,`descripcion_lugar` text
,`descripcion_llegada` text
,`direccion` text
,`horarios` datetime
,`costo_entrada` decimal(5,2)
,`imagen` varchar(256)
,`imagen_fondo` varchar(256)
,`imagen_lug` varchar(256)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recomendaciones_paquetes`
--

CREATE TABLE `recomendaciones_paquetes` (
  `id_recomendacion` int(11) NOT NULL,
  `id_lugar` int(11) DEFAULT NULL,
  `lugar_recomendado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_registros_mensuales`
--

CREATE TABLE `reporte_registros_mensuales` (
  `anio` int(11) DEFAULT NULL,
  `mes` int(11) DEFAULT NULL,
  `total_registros` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reseña`
--

CREATE TABLE `reseña` (
  `id_resena` int(11) NOT NULL,
  `id_lugar` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `calificacion` tinyint(4) DEFAULT NULL CHECK (`calificacion` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `fecha_resena` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Disparadores `reseña`
--
DELIMITER $$
CREATE TRIGGER `after_update_reseña` AFTER UPDATE ON `reseña` FOR EACH ROW BEGIN
    IF OLD.comentario != NEW.comentario THEN
        INSERT INTO historial_reseñas (id_resena, comentario_anterior, comentario_nuevo)
        VALUES (OLD.id_resena, OLD.comentario, NEW.comentario);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reseñas`
--

CREATE TABLE `reseñas` (
  `id_reseña` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT 0,
  `id_lugar` int(11) NOT NULL,
  `calificación` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `fecha_comentario` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reseñas`
--

INSERT INTO `reseñas` (`id_reseña`, `id_usuario`, `id_lugar`, `calificación`, `comentario`, `fecha_comentario`) VALUES
(1, 1, 2, 5, 'Excelente lugar', '2024-11-29 01:41:11'),
(2, 1, 1, 5, 'Prueba de reseña', '2024-11-29 02:00:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `numero_de_telefono` varchar(15) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol_usuario` enum('usuario','admin') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_bin;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellido`, `nombre_usuario`, `numero_de_telefono`, `email`, `contrasena`, `rol_usuario`) VALUES
(1, 'Marisol ', 'Ayala', 'Maaar', '6751045678', 'admin@co.co', 'hola', 'usuario'),
(2, 'fernanda', 'Flores', 'Nando', '6751063586', 'nandodcx@gmail.com', '12345', 'admin'),
(9, 'jose', 'pacheco', 'pclapida1', '6182077645', 'carlos.hernandez0590@gmail.com', 'Josepapa1', 'usuario'),
(10, 'fernanda', 'Flores', 'Nando', '6751063586', 'nandodcx@gmail.com', '12345', 'admin'),
(17, 'jose', 'pacheco', 'pclapida1', '6182077645', 'carlos.hernandez0590@gmail.com', 'asdasda', 'usuario'),
(19, 'jose', 'pacheco', 'pclapida1', '6182077645', 'carlos.hernandez0590@gmail.com', 'asdasda', 'usuario'),
(22, 'jose', 'pacheco', 'pclapida1', '6182077645', 'primevifox90@hotmail.com', '5651', 'usuario'),
(23, 'Eduardo', 'Arteaga', 'Showdate', '71286347821', 'edu@gmail.com', '1234', 'usuario'),
(24, 'Yuquilima', 'Flores', 'Redflack', '24214', 'rew@gmail.com', '12345', 'usuario'),
(25, 'Arzu', 'Gozales', 'ref', '432432', 'gof@gmail.com', '$2y$10$QC/zX2/HSVj71IBb2KRxIOMKROHkq.AC0FLSnqGykBPCXf7cvBzP6', 'usuario'),
(26, 'Itzel', 'Fert', 'Bustillos', '45462', 'rtyy@gmail.com', '$2y$10$BaPpon3Vo3tqAG8WWbdobePkglpWtM5eAOzDBnXvMSmpzrmXNrHVa', 'usuario');

-- --------------------------------------------------------

--
-- Estructura para la vista `municipiosconmaslugares`
--
DROP TABLE IF EXISTS `municipiosconmaslugares`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `municipiosconmaslugares`  AS SELECT `m`.`id_municipio` AS `id_municipio`, `m`.`nombre_municipio` AS `nombre_municipio`, count(`lt`.`id_lugar`) AS `cantidad_lugares` FROM (`municipio` `m` left join `lugar_turistico` `lt` on(`m`.`id_municipio` = `lt`.`id_municipio`)) GROUP BY `m`.`id_municipio`, `m`.`nombre_municipio` ORDER BY count(`lt`.`id_lugar`) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `municipiosylugares`
--
DROP TABLE IF EXISTS `municipiosylugares`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `municipiosylugares`  AS SELECT `m`.`nombre_municipio` AS `nombre_municipio`, `lt`.`id_lugar` AS `id_lugar`, `lt`.`id_municipio` AS `id_municipio`, `lt`.`nombre_lugar` AS `nombre_lugar`, `lt`.`descripcion_lugar` AS `descripcion_lugar`, `lt`.`descripcion_llegada` AS `descripcion_llegada`, `lt`.`direccion` AS `direccion`, `lt`.`horarios` AS `horarios`, `lt`.`costo_entrada` AS `costo_entrada`, `lt`.`imagen` AS `imagen`, `lt`.`imagen_fondo` AS `imagen_fondo`, `lt`.`imagen_lug` AS `imagen_lug` FROM (`municipio` `m` join `lugar_turistico` `lt` on(`m`.`id_municipio` = `lt`.`id_municipio`)) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividad`
--
ALTER TABLE `actividad`
  ADD PRIMARY KEY (`id_actividad`);

--
-- Indices de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  ADD PRIMARY KEY (`id_reseña`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  MODIFY `id_reseña` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
