-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-12-2026 a las 04:55:31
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
-- Base de datos: `programa_sena`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambiente`
--

CREATE TABLE `ambiente` (
  `id_ambiente` int(11) UNSIGNED NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ambiente`
--

INSERT INTO `ambiente` (`id_ambiente`, `descripcion`) VALUES
(4111, 'Laboratorio Hardware'),
(4112, 'Laboratorio Software'),
(4113, 'Aula de gestión'),
(4114, 'Aula de contabilidad'),
(4115, 'Laboratorio de programación'),
(4116, 'Aula administrativa'),
(4117, 'Laboratorio de redes 1'),
(4118, 'Aula de logística'),
(4119, 'Sala de diseño'),
(4120, 'Laboratorio de redes 2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion`
--

CREATE TABLE `asignacion` (
  `id_asignacion` int(11) NOT NULL,
  `id_postulacion` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `id_estado_asignacion` int(11) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `beneficio`
--

CREATE TABLE `beneficio` (
  `id_benef` int(11) NOT NULL,
  `beneficio` text NOT NULL,
  `estado_benef` int(11) NOT NULL,
  `cupos_benef` int(11) UNSIGNED NOT NULL,
  `valor_benf` decimal(12,2) NOT NULL DEFAULT 0.00,
  `condiciones` varchar(500) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `beneficio`
--

INSERT INTO `beneficio` (`id_benef`, `beneficio`, `estado_benef`, `cupos_benef`, `valor_benf`, `condiciones`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 'auxilio de transporte', 1, 20, 150000.00, 'copia docuemnto de identidad , eps, estrato', '2026-12-03', '2026-12-18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_aprendiz`
--

CREATE TABLE `estado_aprendiz` (
  `id_estado_apre` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_aprendiz`
--

INSERT INTO `estado_aprendiz` (`id_estado_apre`, `nombre`) VALUES
(1, 'En formación'),
(2, 'Retirado'),
(3, 'Graduado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_asignacion`
--

CREATE TABLE `estado_asignacion` (
  `id_estado_asignacion` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_asignacion`
--

INSERT INTO `estado_asignacion` (`id_estado_asignacion`, `nombre`) VALUES
(1, 'Activa'),
(2, 'Finalizada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_beneficio`
--

CREATE TABLE `estado_beneficio` (
  `id_estado_benef` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_beneficio`
--

INSERT INTO `estado_beneficio` (`id_estado_benef`, `nombre`) VALUES
(1, 'Abierto'),
(2, 'Cerrado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_postulacion`
--

CREATE TABLE `estado_postulacion` (
  `id_estado_postulacion` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estado_postulacion`
--

INSERT INTO `estado_postulacion` (`id_estado_postulacion`, `nombre`) VALUES
(1, 'Pendiente'),
(2, 'Aprobada'),
(3, 'Rechazada'),
(4, 'Anulada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formacion`
--

CREATE TABLE `formacion` (
  `ficha_forma` int(10) UNSIGNED NOT NULL,
  `nom_forma` text NOT NULL,
  `id_nivel_forma` int(11) NOT NULL,
  `jornada_forma` text NOT NULL,
  `id_ambiente` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `formacion`
--

INSERT INTO `formacion` (`ficha_forma`, `nom_forma`, `id_nivel_forma`, `jornada_forma`, `id_ambiente`) VALUES
(2560012, 'Análisis y Desarrollo de Software', 2, 'Mañana', 4111),
(2560013, 'Análisis y Desarrollo de Software', 2, 'Tarde', 4112),
(2560014, 'Gestión Administrativa', 2, 'Mañana', 4113),
(2560015, 'Contabilidad y Finanzas', 2, 'Noche', 4114),
(2560016, 'Programación de Software', 1, 'Tarde', 4115),
(2560017, 'Asistencia Administrativa', 1, 'Mañana', 4116),
(2560018, 'Sistemas Teleinformáticos', 1, 'Noche', 4117),
(2560019, 'Logística Empresarial', 2, 'Mixta', 4118),
(2560020, 'Diseño Gráfico', 1, 'Tarde', 4119),
(2560021, 'Gestión de Redes de Datos', 2, 'Mañana', 4120);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nivel_formacion`
--

CREATE TABLE `nivel_formacion` (
  `id_nivel_forma` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `nivel_formacion`
--

INSERT INTO `nivel_formacion` (`id_nivel_forma`, `nombre`) VALUES
(1, 'Técnico'),
(2, 'Tecnólogo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulacion`
--

CREATE TABLE `postulacion` (
  `id_postulacion` int(11) NOT NULL,
  `documento` int(11) UNSIGNED NOT NULL,
  `id_benef` int(11) NOT NULL,
  `fecha_postulacion` datetime NOT NULL DEFAULT current_timestamp(),
  `archivo` varchar(255) NOT NULL,
  `id_estado_postulacion` int(11) NOT NULL,
  `fecha_respuesta` datetime DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `nombre`) VALUES
(1, 'Coordinador'),
(2, 'Aprendiz');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_documento`
--

CREATE TABLE `tipo_documento` (
  `id_tipo_documento` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_documento`
--

INSERT INTO `tipo_documento` (`id_tipo_documento`, `nombre`) VALUES
(1, 'Cédula de ciudadanía'),
(2, 'Tarjeta de identidad'),
(3, 'Cédula de extranjería'),
(4, 'Permiso por protección temporal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `documento` int(11) UNSIGNED NOT NULL,
  `id_tipo_documento` int(11) NOT NULL,
  `nombres_aprendiz` text NOT NULL,
  `correo_apre` varchar(100) DEFAULT NULL,
  `tel_apre` int(11) DEFAULT NULL,
  `id_rol` int(11) NOT NULL,
  `estado_apre` int(11) DEFAULT NULL,
  `ficha` int(10) UNSIGNED DEFAULT NULL,
  `contrasena` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`documento`, `id_tipo_documento`, `nombres_aprendiz`, `correo_apre`, `tel_apre`, `id_rol`, `estado_apre`, `ficha`, `contrasena`) VALUES
(1234567890, 1, 'María Ramírez', 'maria@sena.edu.co', 2147483647, 1, NULL, NULL, '$2y$10$GpSg08Fxa05Sk7/d/FZgCOnu3FxhsBh2chTyaXDL7HATN65qj6hAC');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ambiente`
--
ALTER TABLE `ambiente`
  ADD PRIMARY KEY (`id_ambiente`);

--
-- Indices de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD UNIQUE KEY `uq_asignacion_postulacion` (`id_postulacion`),
  ADD KEY `fk_asignacion_estado` (`id_estado_asignacion`);

--
-- Indices de la tabla `beneficio`
--
ALTER TABLE `beneficio`
  ADD PRIMARY KEY (`id_benef`),
  ADD KEY `fk_beneficio_estado` (`estado_benef`);

--
-- Indices de la tabla `estado_aprendiz`
--
ALTER TABLE `estado_aprendiz`
  ADD PRIMARY KEY (`id_estado_apre`);

--
-- Indices de la tabla `estado_asignacion`
--
ALTER TABLE `estado_asignacion`
  ADD PRIMARY KEY (`id_estado_asignacion`);

--
-- Indices de la tabla `estado_beneficio`
--
ALTER TABLE `estado_beneficio`
  ADD PRIMARY KEY (`id_estado_benef`);

--
-- Indices de la tabla `estado_postulacion`
--
ALTER TABLE `estado_postulacion`
  ADD PRIMARY KEY (`id_estado_postulacion`);

--
-- Indices de la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD PRIMARY KEY (`ficha_forma`),
  ADD KEY `fk_formacion_nivel` (`id_nivel_forma`),
  ADD KEY `fk_formacion_ambiente` (`id_ambiente`);

--
-- Indices de la tabla `nivel_formacion`
--
ALTER TABLE `nivel_formacion`
  ADD PRIMARY KEY (`id_nivel_forma`);

--
-- Indices de la tabla `postulacion`
--
ALTER TABLE `postulacion`
  ADD PRIMARY KEY (`id_postulacion`),
  ADD KEY `fk_postulacion_usuario` (`documento`),
  ADD KEY `fk_postulacion_beneficio` (`id_benef`),
  ADD KEY `fk_postulacion_estado` (`id_estado_postulacion`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  ADD PRIMARY KEY (`id_tipo_documento`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`documento`),
  ADD KEY `fk_usuario_tipo_documento` (`id_tipo_documento`),
  ADD KEY `fk_usuario_rol` (`id_rol`),
  ADD KEY `fk_usuario_estado` (`estado_apre`),
  ADD KEY `fk_usuario_formacion` (`ficha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `beneficio`
--
ALTER TABLE `beneficio`
  MODIFY `id_benef` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `estado_aprendiz`
--
ALTER TABLE `estado_aprendiz`
  MODIFY `id_estado_apre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `estado_asignacion`
--
ALTER TABLE `estado_asignacion`
  MODIFY `id_estado_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estado_beneficio`
--
ALTER TABLE `estado_beneficio`
  MODIFY `id_estado_benef` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estado_postulacion`
--
ALTER TABLE `estado_postulacion`
  MODIFY `id_estado_postulacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `nivel_formacion`
--
ALTER TABLE `nivel_formacion`
  MODIFY `id_nivel_forma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `postulacion`
--
ALTER TABLE `postulacion`
  MODIFY `id_postulacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  MODIFY `id_tipo_documento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD CONSTRAINT `fk_asignacion_estado` FOREIGN KEY (`id_estado_asignacion`) REFERENCES `estado_asignacion` (`id_estado_asignacion`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asignacion_postulacion` FOREIGN KEY (`id_postulacion`) REFERENCES `postulacion` (`id_postulacion`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `beneficio`
--
ALTER TABLE `beneficio`
  ADD CONSTRAINT `fk_beneficio_estado` FOREIGN KEY (`estado_benef`) REFERENCES `estado_beneficio` (`id_estado_benef`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `formacion`
--
ALTER TABLE `formacion`
  ADD CONSTRAINT `fk_formacion_ambiente` FOREIGN KEY (`id_ambiente`) REFERENCES `ambiente` (`id_ambiente`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_formacion_nivel` FOREIGN KEY (`id_nivel_forma`) REFERENCES `nivel_formacion` (`id_nivel_forma`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `postulacion`
--
ALTER TABLE `postulacion`
  ADD CONSTRAINT `fk_postulacion_beneficio` FOREIGN KEY (`id_benef`) REFERENCES `beneficio` (`id_benef`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_postulacion_estado` FOREIGN KEY (`id_estado_postulacion`) REFERENCES `estado_postulacion` (`id_estado_postulacion`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_postulacion_usuario` FOREIGN KEY (`documento`) REFERENCES `usuario` (`documento`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_estado` FOREIGN KEY (`estado_apre`) REFERENCES `estado_aprendiz` (`id_estado_apre`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario_formacion` FOREIGN KEY (`ficha`) REFERENCES `formacion` (`ficha_forma`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario_tipo_documento` FOREIGN KEY (`id_tipo_documento`) REFERENCES `tipo_documento` (`id_tipo_documento`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
