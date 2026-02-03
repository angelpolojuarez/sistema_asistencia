-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-01-2026 a las 23:15:58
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
-- Base de datos: `sistema_asistencia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` int(11) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `cargo` varchar(50) DEFAULT NULL,
  `horario_entrada` time DEFAULT '08:00:00',
  `estado_logico` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `dni`, `nombre`, `apellido`, `cargo`, `horario_entrada`, `estado_logico`) VALUES
(1, '12345678', 'Juan', 'Pérez', 'Voluntario', '08:00:00', 1),
(2, '62548788', 'Valery', 'Lazaro', NULL, '08:30:00', 1),
(3, '09693230', 'Carmen Rosa', 'Riveros Miranda', NULL, '00:00:00', 1),
(4, '78231939', 'Daniel', 'Mamani', NULL, '00:00:00', 1),
(5, '16515315', 'Jhasmin', 'Carlos', 'profesora', '08:00:00', 1),
(6, '54415343', 'Santiago', 'Quispe', 'Cocinero', '08:00:00', 1),
(8, '91761462', 'Maria', 'Lopez', 'Limpieza', '08:00:00', 1),
(9, '68496310', 'Carlos ', 'Gomez', 'Limpieza', '08:00:00', 1),
(10, '53101595', 'Ana ', 'Torres', 'Limpieza', '08:00:00', 1),
(11, '22040493', 'Luis ', 'Fernandez', 'Cocina', '08:00:00', 1),
(12, '20531654', 'Sofia', 'Ramirez', 'Mantenimiento', '08:00:00', 1),
(13, '14909061', 'Pedro ', 'Castillo', 'Administración', '08:00:00', 1),
(14, '29133877', 'Lucia ', 'Morales', 'Administración', '08:00:00', 1),
(15, '92075108', 'Jorge ', 'Rojas', 'Limpieza', '08:00:00', 1),
(16, '41926262', 'Elena ', 'Vargas', 'Administración', '08:00:00', 1),
(17, '42881302', 'Miguel ', 'Soto', 'Limpieza', '08:00:00', 1),
(18, '95304476', 'Valentina ', 'Cruz', 'Limpieza', '08:00:00', 1),
(19, '84294961', 'Andres', ' Pacheco', 'General', '08:00:00', 1),
(20, '55414987', 'Paula ', 'Herrera', 'General', '08:00:00', 1),
(22, '93853428', 'Camila ', 'Flores', 'Limpieza', '08:00:00', 1),
(23, '11823507', 'Ricardo ', 'Medina', 'Limpieza', '08:00:00', 1),
(24, '16454380', 'Daniela ', 'Silva', 'General', '08:00:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros`
--

CREATE TABLE `registros` (
  `id` int(11) NOT NULL,
  `empleado_id` int(11) DEFAULT NULL,
  `fecha` date DEFAULT curdate(),
  `hora_entrada` time DEFAULT NULL,
  `hora_salida` time DEFAULT NULL,
  `minutos_tardanza` int(11) DEFAULT 0,
  `horas_trabajadas` decimal(5,2) DEFAULT 0.00,
  `estado` varchar(50) DEFAULT 'A tiempo',
  `observacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `registros`
--

INSERT INTO `registros` (`id`, `empleado_id`, `fecha`, `hora_entrada`, `hora_salida`, `minutos_tardanza`, `horas_trabajadas`, `estado`, `observacion`) VALUES
(1, 2, '2026-01-28', '08:00:00', '17:00:00', 630, 9.00, 'A tiempo', ''),
(3, 1, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(6, 3, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(8, 4, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Injustificada', 'su mama se enfermo'),
(11, 5, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Injustificada', 'de viaje'),
(21, 19, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Injustificada', 'su mama se enfermo'),
(22, 13, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Tardanza', 'su mama se enfermo'),
(23, 18, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Injustificada', 'falto'),
(24, 11, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(25, 22, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', 'de viaje'),
(26, 9, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(27, 20, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(28, 8, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(29, 23, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(30, 14, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(31, 6, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(32, 12, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(33, 15, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Justificada', 'su mama se enfermo'),
(34, 24, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(35, 17, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', ''),
(36, 10, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'Falta Justificada', 'su mama se enfermo'),
(37, 16, '2026-01-28', '08:00:00', '17:00:00', 0, 9.00, 'A tiempo', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `registros`
--
ALTER TABLE `registros`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_empleado_fecha` (`empleado_id`,`fecha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `registros`
--
ALTER TABLE `registros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `registros`
--
ALTER TABLE `registros`
  ADD CONSTRAINT `registros_ibfk_1` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
