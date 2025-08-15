-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 09-12-2024 a las 17:17:17
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `glucomed`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicion_glucosa`
--

DROP TABLE IF EXISTS `medicion_glucosa`;
CREATE TABLE IF NOT EXISTS `medicion_glucosa` (
  `id_medicion` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int DEFAULT NULL,
  `id_sensor` int DEFAULT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `med_glucosa` float DEFAULT NULL,
  PRIMARY KEY (`id_medicion`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_sensor` (`id_sensor`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `medicion_glucosa`
--

INSERT INTO `medicion_glucosa` (`id_medicion`, `id_usuario`, `id_sensor`, `fecha_hora`, `med_glucosa`) VALUES
(1, 1, 1, '2024-12-05 08:30:00', 120.5),
(2, 6, 2, '2024-12-05 09:00:00', 135.3),
(3, 5, 3, '2024-12-05 10:30:00', 110),
(4, 6, 1, '2024-12-06 08:00:00', 95),
(5, 6, 1, '2024-12-06 12:00:00', 200),
(6, 6, 1, '2024-12-06 12:00:00', 150),
(7, 6, 1, '2024-12-06 12:00:00', 80),
(8, 6, 1, '2024-12-06 18:00:00', 120),
(10, 6, 1, '2024-12-07 08:00:00', 110.2),
(11, 6, 1, '2024-12-07 12:00:00', 120.5),
(12, 6, 1, '2024-12-08 16:00:00', 115.8),
(13, 6, 1, '2024-12-08 20:00:00', 130.1),
(14, 6, 1, '2024-12-08 22:00:00', 105.4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recomendacion`
--

DROP TABLE IF EXISTS `recomendacion`;
CREATE TABLE IF NOT EXISTS `recomendacion` (
  `id_recomendacion` int NOT NULL AUTO_INCREMENT,
  `id_medicion` int DEFAULT NULL,
  `titulo` varchar(50) NOT NULL,
  `recomendacion` text,
  `fecha_hora_rec` datetime DEFAULT NULL,
  PRIMARY KEY (`id_recomendacion`),
  KEY `id_medicion` (`id_medicion`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `recomendacion`
--

INSERT INTO `recomendacion` (`id_recomendacion`, `id_medicion`, `titulo`, `recomendacion`, `fecha_hora_rec`) VALUES
(1, NULL, 'Monitoreo Regular', 'Controla tus niveles de glucosa en sangre regularmente. Usa un medidor de glucosa para identificar patrones y ajustar tu dieta y actividad física en consecuencia.', '2024-12-08 11:54:44'),
(2, NULL, 'Planificación de comidas', 'Organiza tus comidas y snacks a lo largo del día para evitar picos de glucosa. Incluir horarios regulares para comer ayuda a estabilizar los niveles de azúcar en sangre.', '2024-12-08 11:54:44'),
(3, NULL, 'Consumir más granos integrales', 'Incluye avena, quinoa y arroz integral, que son ricos en fibra y ayudan a controlar los niveles de glucosa.', '2024-12-08 11:54:44'),
(4, NULL, 'Comer más verduras', 'Aumenta el consumo de Espinacas, col rizada y brócoli estas son opciones saludables, bajas en calorías y ricas en nutrientes.', '2024-12-08 11:54:44'),
(5, NULL, 'Evitar los Azúcares Añadidos', 'Limita el consumo de refrescos, dulces y postres que contienen azúcares añadidos, ya que pueden causar picos de glucosa.', '2024-12-08 11:54:44'),
(6, NULL, 'Evita Carbohidratos Refinados', 'Evita el pan blanco, pastas y otros productos elaborados con harina blanca, que pueden elevar rápidamente los niveles de azúcar en sangre.', '2024-12-08 11:54:44'),
(7, NULL, 'Realizar Ejercicios Aeróbicos', 'Realiza actividades como caminar, correr, nadar o andar en bicicleta al menos 150 minutos a la semana. Esto mejora la sensibilidad a la insulina y ayuda a utilizar la glucosa como energía.', '2024-12-08 11:54:44'),
(8, NULL, 'Entrenamiento de fuerza', 'Incorpora ejercicios de resistencia dos o más veces por semana. Levantar pesas o usar bandas elásticas puede ayudar a aumentar la masa muscular, lo que a su vez puede mejorar el control de la glucosa.', '2024-12-08 11:54:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sensor`
--

DROP TABLE IF EXISTS `sensor`;
CREATE TABLE IF NOT EXISTS `sensor` (
  `id_sensor` int NOT NULL AUTO_INCREMENT,
  `tipo_sensor` varchar(100) DEFAULT NULL,
  `descripcion` text,
  PRIMARY KEY (`id_sensor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `apellido_p` varchar(50) DEFAULT NULL,
  `apellido_m` varchar(50) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `clave` varchar(50) NOT NULL,
  `privilegio` int NOT NULL DEFAULT '1' COMMENT '1 - Usuario Normal\r\n2 - Administrador',
  PRIMARY KEY (`id_usuario`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido_p`, `apellido_m`, `fecha_nacimiento`, `correo`, `clave`, `privilegio`) VALUES
(1, 'Ronaldo', 'Aveiro', 'Dos Santos', '1990-01-01', 'RonaldoAveiro@gmail.com', 'rr', 1),
(6, 'Jesus', 'ramirez', 'ceseña', '2024-12-28', 'Luis@hotmail.com', 'aa', 1),
(5, 'Antonio', 'ramirez', 'ceseña', '1990-12-12', 'fernando@gmail.com', 'aa', 0),
(7, 'Diego Rafael', 'Mosso', 'Nava', '2024-02-15', 'diegomossonava248@gmail.com', '1234', 1),
(8, 'Mau', 'mendez', 'Bernal ', '2024-12-25', 'maury-mendez-bernal@hotmail.com', 'rr', 1),
(9, 'Jesus', 'Mosso', 'Bernal ', '2024-12-08', 'Maria@gmail.com', 'aa', 1),
(10, 'Marco', 'ramirez', 'Nava', '2024-12-08', 'Mariano@gmail.com', 'aa', 1),
(11, 'Juan', 'Perez', 'Lopez', '1997-03-13', 'juanpl@gmail.com', 'admin', 2);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_distribucion_sensores`
-- (Véase abajo para la vista actual)
--
DROP VIEW IF EXISTS `vista_distribucion_sensores`;
CREATE TABLE IF NOT EXISTS `vista_distribucion_sensores` (
`tipo_sensor` varchar(100)
,`cantidad_uso` bigint
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_glucosa_por_usuario`
-- (Véase abajo para la vista actual)
--
DROP VIEW IF EXISTS `vista_glucosa_por_usuario`;
CREATE TABLE IF NOT EXISTS `vista_glucosa_por_usuario` (
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_promedio_glucosa_por_sensor`
-- (Véase abajo para la vista actual)
--
DROP VIEW IF EXISTS `vista_promedio_glucosa_por_sensor`;
CREATE TABLE IF NOT EXISTS `vista_promedio_glucosa_por_sensor` (
`tipo_sensor` varchar(100)
,`promedio_glucosa` double
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_recomendaciones_por_usuario`
-- (Véase abajo para la vista actual)
--
DROP VIEW IF EXISTS `vista_recomendaciones_por_usuario`;
CREATE TABLE IF NOT EXISTS `vista_recomendaciones_por_usuario` (
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_distribucion_sensores`
--
DROP TABLE IF EXISTS `vista_distribucion_sensores`;

DROP VIEW IF EXISTS `vista_distribucion_sensores`;
CREATE ALGORITHM=UNDEFINED DEFINER=`marco`@`%` SQL SECURITY DEFINER VIEW `vista_distribucion_sensores`  AS SELECT `s`.`tipo_sensor` AS `tipo_sensor`, count(`mg`.`id_sensor`) AS `cantidad_uso` FROM (`sensor` `s` join `medicion_glucosa` `mg` on((`s`.`id_sensor` = `mg`.`id_sensor`))) GROUP BY `s`.`tipo_sensor` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_glucosa_por_usuario`
--
DROP TABLE IF EXISTS `vista_glucosa_por_usuario`;

DROP VIEW IF EXISTS `vista_glucosa_por_usuario`;
CREATE ALGORITHM=UNDEFINED DEFINER=`marco`@`%` SQL SECURITY DEFINER VIEW `vista_glucosa_por_usuario`  AS SELECT `u`.`nombre` AS `nombre`, `u`.`apellido_p` AS `apellido_p`, `u`.`apellido_m` AS `apellido_m`, `mg`.`fecha_hora` AS `fecha_hora`, `mg`.`med_glucosa` AS `med_glucosa` FROM (`usuario` `u` join `medicion_glucosa` `mg` on((`u`.`id_usuario` = `mg`.`id_usuario`))) ORDER BY `u`.`id_usuario` ASC, `mg`.`fecha_hora` ASC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_promedio_glucosa_por_sensor`
--
DROP TABLE IF EXISTS `vista_promedio_glucosa_por_sensor`;

DROP VIEW IF EXISTS `vista_promedio_glucosa_por_sensor`;
CREATE ALGORITHM=UNDEFINED DEFINER=`marco`@`%` SQL SECURITY DEFINER VIEW `vista_promedio_glucosa_por_sensor`  AS SELECT `s`.`tipo_sensor` AS `tipo_sensor`, avg(`mg`.`med_glucosa`) AS `promedio_glucosa` FROM (`sensor` `s` join `medicion_glucosa` `mg` on((`s`.`id_sensor` = `mg`.`id_sensor`))) GROUP BY `s`.`tipo_sensor` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_recomendaciones_por_usuario`
--
DROP TABLE IF EXISTS `vista_recomendaciones_por_usuario`;

DROP VIEW IF EXISTS `vista_recomendaciones_por_usuario`;
CREATE ALGORITHM=UNDEFINED DEFINER=`marco`@`%` SQL SECURITY DEFINER VIEW `vista_recomendaciones_por_usuario`  AS SELECT `u`.`nombre` AS `nombre`, `u`.`apellido_p` AS `apellido_p`, `u`.`apellido_m` AS `apellido_m`, count(`r`.`id_recomendacion`) AS `total_recomendaciones` FROM ((`usuario` `u` join `medicion_glucosa` `mg` on((`u`.`id_usuario` = `mg`.`id_usuario`))) join `recomendacion` `r` on((`mg`.`id_medicion` = `r`.`id_medicion`))) GROUP BY `u`.`id_usuario` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
