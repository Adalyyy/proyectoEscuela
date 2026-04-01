-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-05-2025 a las 20:57:05
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_usuario`
--

CREATE TABLE `historial_usuario` (
  `id_historial` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `nombre_anterior` varchar(100) DEFAULT NULL,
  `apellido_anterior` varchar(100) DEFAULT NULL,
  `usuario_anterior` varchar(100) DEFAULT NULL,
  `fecha_modificacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_usuario`
--

INSERT INTO `historial_usuario` (`id_historial`, `id_usuario`, `nombre_anterior`, `apellido_anterior`, `usuario_anterior`, `fecha_modificacion`) VALUES
(1, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-25 19:04:36'),
(2, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 19:04:39'),
(3, 2, 'Adaly', 'Sanchez', 'adaly12', '2025-05-25 19:04:50'),
(4, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 19:10:26'),
(5, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 19:15:27'),
(6, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 19:19:19'),
(7, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:03:52'),
(8, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:04:29'),
(9, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-25 20:04:34'),
(10, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-25 20:04:52'),
(11, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:05:02'),
(12, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:19:39'),
(13, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:25:29'),
(14, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-25 20:26:04'),
(15, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-25 20:26:07'),
(16, 15, 'Pedro', 'Perez', 'Pedro1', '2025-05-26 16:27:12'),
(17, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 07:12:05'),
(18, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 07:12:09'),
(19, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 07:12:14'),
(20, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 07:12:34'),
(21, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 07:25:23'),
(22, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 07:25:33'),
(23, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 07:25:38'),
(24, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 07:25:53'),
(25, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 09:22:00'),
(26, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 09:22:06'),
(27, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:22:10'),
(28, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:22:20'),
(29, 16, 'test', 'test', 'test', '2025-05-27 09:25:56'),
(30, 16, 'test', 'test', 'test', '2025-05-27 09:28:02'),
(31, 16, 'test', 'test', 'test', '2025-05-27 09:28:43'),
(32, 16, 'test', 'test', 'test', '2025-05-27 09:28:52'),
(33, 17, 'test', 'test', 'test2', '2025-05-27 09:28:56'),
(34, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 09:34:37'),
(35, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 09:35:12'),
(36, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:35:20'),
(37, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:36:56'),
(38, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:37:31'),
(39, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 09:54:07'),
(40, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:14:33'),
(41, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:29:43'),
(42, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:29:47'),
(43, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:31:04'),
(44, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:32:15'),
(45, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:33:11'),
(46, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:33:15'),
(47, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:37:33'),
(48, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:37:44'),
(49, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:39:13'),
(50, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:39:18'),
(51, 7, 'ADALY', 'Sanchez', 'ADALYY', '2025-05-27 10:39:45'),
(52, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 10:41:45'),
(53, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:44:46'),
(54, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 10:45:08'),
(55, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 15:21:19'),
(56, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-27 15:23:35'),
(57, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 15:23:41'),
(58, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 18:10:09'),
(59, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-27 23:41:15'),
(60, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 00:07:57'),
(61, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:08:04'),
(62, 7, 'ADALY', 'Sanches', 'ADALYY', '2025-05-28 00:08:20'),
(63, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:14:28'),
(64, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:17:28'),
(65, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:25:05'),
(66, 19, 'Antonio', 'Perales', 'antonio', '2025-05-28 00:31:29'),
(67, 19, 'Antonio', 'Perales', 'antonio', '2025-05-28 00:47:07'),
(68, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:47:14'),
(69, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 00:50:44'),
(70, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 01:08:41'),
(71, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 04:36:58'),
(72, 18, 'andrea', 'benitez', 'fatybp', '2025-05-28 04:43:04'),
(73, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 04:58:06'),
(74, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 04:58:11'),
(75, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 06:57:00'),
(76, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 06:57:04'),
(77, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 06:57:40'),
(78, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 07:14:59'),
(79, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 07:15:27'),
(80, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 07:16:06'),
(81, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 07:26:37'),
(82, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 10:11:17'),
(83, 20, 'test', 'test', 'test2', '2025-05-28 11:19:25'),
(84, 20, 'test', 'test', 'test2', '2025-05-28 11:20:14'),
(85, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 11:20:31'),
(86, 7, 'ADALY', 'Sanchez', 'ADALYY', '2025-05-28 11:20:48'),
(87, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 11:21:35'),
(88, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 12:21:29'),
(89, 11, 'Adaly', 'Sanchez', 'ADALYCAS', '2025-05-28 12:24:27'),
(90, 13, 'Wendy', 'Castro', 'Wen12', '2025-05-28 12:24:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_actividades`
--

CREATE TABLE `t_actividades` (
  `id_actividad` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `semanas` int(20) NOT NULL,
  `creditos` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_actividades`
--

INSERT INTO `t_actividades` (`id_actividad`, `nombre`, `semanas`, `creditos`) VALUES
(1, 'Fútbol', 5, 250),
(2, 'Básquetbol', 5, 250),
(4, 'Natación', 18, 250),
(5, 'test', 3, 20),
(7, 'Atletismo', 3, 20),
(8, 'Natacion', 12, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_alumno`
--

CREATE TABLE `t_alumno` (
  `id_alumno` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `carrera` varchar(20) NOT NULL,
  `semestre` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_alumno`
--

INSERT INTO `t_alumno` (`id_alumno`, `nombre`, `apellido`, `carrera`, `semestre`) VALUES
(1, 'Balam', 'Perales', 'Sistemas', '8'),
(2, 'Alejandro', 'Mendez', 'Sistemas', '4'),
(3, 'Ramiro', 'Herdandez', 'Sistemas', '4'),
(5, 'Jesus', 'Canales', 'Sistemas', '4'),
(7, 'Axel', 'Jimenez', 'Sistemas', '6'),
(12, 'Jael', 'Leyte', 'Sistemas', '4'),
(13, 'Jael', 'Jimenez', 'Sis', '5'),
(14, 'Fatima', 'Adaly', 'Sistemas', '5'),
(15, 'Fatima', 'Sanchez', 'SIS', '5'),
(16, 'Axel', 'Leyte', 'SIS', '5'),
(17, 'Fatima', 'Sanchez', 'Sistemas', '9'),
(18, 'Fatima', 'Sanchez', 'SIS', '5'),
(19, 'khbhjjk', 'kjbjkb', 'jkbkjb', '2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_materia`
--

CREATE TABLE `t_materia` (
  `id_materia` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `unidades` int(20) NOT NULL,
  `creditos` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_materia`
--

INSERT INTO `t_materia` (`id_materia`, `nombre`, `unidades`, `creditos`) VALUES
(1, 'Fisica', 10, 20),
(2, 'Ecuaciones', 5, 20),
(3, 'Metodos', 6, 20),
(5, 'Español', 4, 21),
(6, 'test', 1, 1232),
(8, 'Vectorial', 5, 10),
(9, 'Vectorial', 5, 10),
(10, 'Vectorial', 9, 10),
(12, 'Integral', 5, 22),
(14, 'Estadisticas', 5, 26);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_usuario`
--

CREATE TABLE `t_usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `password` text NOT NULL,
  `rol` int(2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_usuario`
--

INSERT INTO `t_usuario` (`id_usuario`, `nombre`, `apellido`, `usuario`, `password`, `rol`, `estado`) VALUES
(7, 'ADALY', 'Sanchez', 'ADALYY', '$2y$10$IcS3ltKD7JDDHokJ270bJOm9Qv2dubsgBb9g3jHjxQFakB0ghEbtq', 2, 'inactivo'),
(8, 'ADALYY', 'SANCHEZ', 'SANCHEZ', '$2y$10$sfSoT8jPBtjFpYZ5Jz1dUeJvMKU9CZOuLA5a6lOuAo8YBUN1IS4zy', 2, 'inactivo'),
(11, 'Adaly', 'Sanchez', 'ADALYCAS', '$2y$10$kc8RK3keNjjk4vKyfowt9e3oVf4w.YwSVDL9wRVdVcMrUXvYwRK7W', 1, 'inactivo'),
(13, 'Wendy', 'Castro', 'Wen12', '$2y$10$pUGOY8WGYx3yr.bbfnSjz.EBvgQHNGWjxU9qwMLyFmTsIy.yDs2WK', 2, 'activo'),
(14, 'Test', 'Test', 'testing1', '$2y$10$ouOMqZTWM6ub/8rxfYbjjuaUzrBS7Rw3adv2tIV.LHtEaLAuJ8DuK', 1, 'inactivo'),
(15, 'Pedro', 'Perez', 'Pedro1', '$2y$10$YbpijFh0rGf9OyahuOjo9.ya17b2l7AChH8t9R7PpB5fIEHy3ImGO', 2, 'activo'),
(16, 'test', 'test', 'test', '$2y$10$PHXuC4J5HaEnWdaD.2SaReW5YNQ6KbDmWG6Sp4xEtR/OkW7IPBXrC', 1, 'inactivo'),
(18, 'andrea', 'benitez', 'fatybp', '$2y$10$CF2XEf4juASKP/1j76/lEOFzwuBYEHjJEmolEFfQ4gqxr5kYjlWRW', 1, 'inactivo'),
(19, 'Antonio', 'Perales', 'antonio', '$2y$10$dXK/76hIpFsc66v5br8ytu4G/grb5QpSRr8BXo1sPzBFeH5IYIhSW', 1, 'inactivo'),
(20, 'test', 'test', 'test2', '$2y$10$pS.5ssfiMcxh0NHvkc8BDuFTt7nEvLv34jqvG/rdZP0HWZO1TShEe', 0, 'inactivo');

--
-- Disparadores `t_usuario`
--
DELIMITER $$
CREATE TRIGGER `antes_actualizarUsuarios` BEFORE UPDATE ON `t_usuario` FOR EACH ROW BEGIN
  INSERT INTO historial_usuario (
    id_usuario,
    nombre_anterior,
    apellido_anterior,
    usuario_anterior
  )
  VALUES (
    OLD.id_usuario,
    OLD.nombre,
    OLD.apellido,
    OLD.usuario
  );
END
$$
DELIMITER ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `historial_usuario`
--
ALTER TABLE `historial_usuario`
  ADD PRIMARY KEY (`id_historial`);

--
-- Indices de la tabla `t_actividades`
--
ALTER TABLE `t_actividades`
  ADD PRIMARY KEY (`id_actividad`);

--
-- Indices de la tabla `t_alumno`
--
ALTER TABLE `t_alumno`
  ADD PRIMARY KEY (`id_alumno`);

--
-- Indices de la tabla `t_materia`
--
ALTER TABLE `t_materia`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `t_usuario`
--
ALTER TABLE `t_usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `historial_usuario`
--
ALTER TABLE `historial_usuario`
  MODIFY `id_historial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT de la tabla `t_actividades`
--
ALTER TABLE `t_actividades`
  MODIFY `id_actividad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `t_alumno`
--
ALTER TABLE `t_alumno`
  MODIFY `id_alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `t_materia`
--
ALTER TABLE `t_materia`
  MODIFY `id_materia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `t_usuario`
--
ALTER TABLE `t_usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
