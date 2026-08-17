-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-12-2025 a las 16:04:04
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
-- Base de datos: `online_store`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `estrellas` int(11) DEFAULT NULL CHECK (`estrellas` between 1 and 5),
  `comentario` varchar(255) DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`id`, `usuario_id`, `producto_id`, `estrellas`, `comentario`, `creado`) VALUES
(1, 4, 4, 5, NULL, '2025-12-16 09:14:26'),
(4, 4, 5, 2, NULL, '2025-12-16 09:37:37'),
(5, 4, 3, 3, NULL, '2025-12-16 09:40:44'),
(7, 5, 3, 4, NULL, '2025-12-16 11:43:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito_detalle`
--

CREATE TABLE `carrito_detalle` (
  `id` int(11) NOT NULL,
  `carrito_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `comentario` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `producto_id`, `usuario_id`, `comentario`, `fecha`, `estado`) VALUES
(1, 3, 4, 'Me intriga saber que posibilidades puede tener esta lavadora de ultima generacion.', '2025-12-16 11:38:33', 0),
(2, 3, 4, 'nose, pruebita', '2025-12-16 11:38:53', 0),
(3, 3, 5, 'Interesante producto', '2025-12-16 11:44:01', 1),
(4, 3, 4, 'Que buen producto... 100% recomendado', '2025-12-16 12:33:08', 0),
(5, 3, 4, 'Excelente producto... Me ha encantado', '2025-12-16 12:33:26', 1),
(6, 3, 4, 'dasdasdas', '2025-12-16 12:37:15', 0),
(7, 3, 4, 'Buen producto', '2025-12-16 12:45:34', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `id` int(11) NOT NULL,
  `codigo` bigint(10) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` float NOT NULL,
  `estado` enum('pendiente','cancelada','confirmada') DEFAULT 'pendiente',
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`id`, `codigo`, `usuario_id`, `total`, `estado`, `creado`) VALUES
(1, 1765790342, 4, 4287900, 'pendiente', '2025-12-15 09:19:02'),
(2, 1765791690, 4, 1858900, 'pendiente', '2025-12-15 09:41:30'),
(3, 1765795566, 4, 1202900, 'cancelada', '2025-12-15 10:46:06'),
(4, 1765799991, 4, 4287900, 'confirmada', '2025-12-10 14:00:00'),
(5, 1765799992, 4, 1858900, 'confirmada', '2025-12-11 15:30:00'),
(6, 1765799993, 4, 3200000, 'confirmada', '2025-12-12 16:45:00'),
(7, 1765799994, 4, 2500000, 'confirmada', '2025-12-13 19:20:00'),
(8, 1765799995, 4, 1500000, 'confirmada', '2025-12-14 21:00:00'),
(9, 1765805458, 2, 4627800, 'confirmada', '2025-12-15 13:30:58'),
(10, 1765835739, 5, 5628800, 'confirmada', '2025-12-15 21:55:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura_detalle`
--

CREATE TABLE `factura_detalle` (
  `id` int(11) NOT NULL,
  `factura_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre_producto` varchar(150) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `factura_detalle`
--

INSERT INTO `factura_detalle` (`id`, `factura_id`, `producto_id`, `nombre_producto`, `cantidad`, `precio`) VALUES
(1, 1, 17, 'Cámara de Seguridad WiFi', 1, 189900),
(2, 1, 8, 'Bicicleta MTB 29', 1, 2199000),
(3, 1, 1, 'Smart TV 50 pulgadas', 1, 1899000),
(4, 2, 19, 'Organizador Multiusos Hogar', 1, 59900),
(5, 2, 3, 'Lavadora Automática 18Kg', 1, 1799000),
(7, 3, 15, 'Aspiradora Inalámbrica', 1, 699900),
(8, 3, 16, 'Smartwatch Deportivo', 1, 399900),
(9, 3, 20, 'Lámpara LED Escritorio', 1, 99900),
(10, 4, 1, 'Smart TV 50 pulgadas', 1, 1899000),
(11, 4, 2, 'Nevera No Frost 300L', 1, 2399000),
(12, 5, 3, 'Lavadora Automática 18Kg', 1, 1799000),
(13, 5, 4, 'Portátil Gamer Ryzen 7', 1, 5299000),
(14, 6, 5, 'Mouse Gamer RGB', 2, 129900),
(15, 6, 6, 'Teclado Mecánico RGB', 1, 249900),
(16, 7, 7, 'Audífonos Inalámbricos', 1, 299900),
(17, 7, 8, 'Bicicleta MTB 29', 1, 2199000),
(18, 8, 9, 'Casco de Ciclismo', 1, 159900),
(19, 8, 10, 'Rodillo Entrenamiento Ciclista', 1, 489900),
(20, 9, 2, 'Nevera No Frost 300L', 1, 2399000),
(21, 9, 3, 'Lavadora Automática 18Kg', 1, 1799000),
(22, 9, 7, 'Audífonos Inalámbricos', 1, 299900),
(23, 9, 5, 'Mouse Gamer RGB', 1, 129900),
(24, 10, 18, 'Enchufe Inteligente WiFi', 1, 79900),
(25, 10, 4, 'Portátil Gamer Ryzen 7', 1, 5299000),
(26, 10, 6, 'Teclado Mecánico RGB', 1, 249900);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expiracion` datetime NOT NULL,
  `usado` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `usuario_id`, `token`, `expiracion`, `usado`) VALUES
(1, 1, '9a5cb2f130104e58226bc7ab547af5c4243f84cfb9a5e02e53dd4d0f68a4ea64', '2025-12-15 04:12:58', 1),
(2, 1, '0edf79c11f8f72754b68be403d4460711325a484100b3f1c2e93d3b22f7394ab', '2025-12-15 04:20:40', 1),
(3, 2, '4a9864afcf364b83889ef953f7dc11b72982a0342398c5b5eda909afab4117a1', '2025-12-15 15:10:47', 1),
(4, 5, '85c6990b8fb058fc0a994bb0a32d5badd861dbbfebc0155e74dda69cd3366f23', '2025-12-15 19:38:54', 1),
(5, 7, '31f8e0e607cdfa8fa51e620a029624a6cfa704c6e7f810d1d61a8d5c1c57f8ce', '2025-12-16 08:14:30', 0),
(6, 7, '3d046cb28521779bed246f5d1ccb2690649a04c8e661cdcb53acf87032dcfa30', '2025-12-16 08:14:52', 1),
(7, 7, '7d99af654f6033cb95c29db0900b336994111bdb79ba720f5b583313c5805426', '2025-12-16 08:17:27', 1),
(8, 7, '5bd067e108b4fa0d586cca630a108d41ff444d2b6d2b5d33cfd04bf47955ec67', '2025-12-16 08:19:54', 0),
(9, 7, '777387f64e7e0cfa7a208fc605593491ce0158513c54f06d8d0118e9a6a7faf3', '2025-12-16 09:35:25', 0),
(10, 7, '203319e43cb675c2a4b4b68f7c163894364c72c5f798a87f009ed3031dcd09bb', '2025-12-16 09:35:34', 1),
(11, 7, '35e005f58db9a6d275f8ebf78af22ece1686a849cf39b213cac81dc0dbbb088b', '2025-12-16 09:37:09', 0),
(12, 7, '7049762411d829a8a3b81a9fe5e2491ce3a686caac302ca6627e97bccef0bab8', '2025-12-16 09:38:37', 1),
(13, 7, '03b7c960929624ae3e0b82902d995454b5d87557619f311775129f2de06e74e0', '2025-12-16 09:39:46', 1),
(14, 4, '4473533a963ad5ec9d1b66aa735effaf71f0be071eb33af6c1264a8b74c5e777', '2025-12-16 16:34:06', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `codigo` int(10) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio` float NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT 'default_product.png',
  `calificacion` float DEFAULT 0,
  `vendidos` int(11) DEFAULT 0,
  `creado` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `calificacion`, `vendidos`, `creado`, `activo`) VALUES
(1, 1000000001, 'Smart TV 50 pulgadas', 'Televisor inteligente 4K UHD con HDR', 1899000, 14, '1765897121_smart_tv_50p.png', 0, 0, '2025-12-15 02:30:10', 1),
(2, 1000000002, 'Nevera No Frost 300L', 'Nevera con sistema No Frost y bajo consumo', 2399000, 7, '1765897107_nevera_no_frost.png', 0, 0, '2025-12-15 02:30:10', 1),
(3, 1000000003, 'Lavadora Automática 18Kg', 'Lavadora de carga superior con múltiples programas', 1799000, 4, '1765897092_lavadora_automática.png', 0, 0, '2025-12-15 02:30:10', 1),
(4, 1000000004, 'Portátil Gamer Ryzen 7', 'Laptop gamer Ryzen 7, 16GB RAM, RTX 3060', 5299000, 4, 'portatil_raizen_7.png', 0, 0, '2025-12-15 02:30:10', 1),
(5, 1000000005, 'Mouse Gamer RGB', 'Mouse óptico gamer con iluminación RGB', 129900, 39, 'mouse_gamer_rgb.png', 0, 0, '2025-12-15 02:30:10', 1),
(6, 1000000006, 'Teclado Mecánico RGB', 'Teclado mecánico switches azules RGB', 249900, 29, 'teclado_mecanico_rgb.png', 0, 0, '2025-12-15 02:30:10', 1),
(7, 1000000007, 'Audífonos Inalámbricos', 'Audífonos Bluetooth con cancelación de ruido', 299900, 24, 'audifonos_inalambricos.png', 0, 0, '2025-12-15 02:30:10', 1),
(8, 1000000008, 'Bicicleta MTB 29', 'Bicicleta de montaña rin 29 aluminio', 2199000, 9, 'bicicleta_mtb_29.png', 0, 0, '2025-12-15 02:30:10', 1),
(9, 1000000009, 'Casco de Ciclismo', 'Casco liviano con sistema de ventilación', 159900, 20, 'casco_ciclismo.png', 0, 0, '2025-12-15 02:30:10', 1),
(10, 1000000010, 'Rodillo Entrenamiento Ciclista', 'Rodillo para entrenamiento indoor', 489900, 10, 'rodillo_entrenamiento_ciclista.png', 0, 0, '2025-12-15 02:30:10', 1),
(11, 1000000011, 'Caminadora Eléctrica', 'Caminadora plegable con pantalla LCD', 2999000, 4, 'caminadora_electrica.png', 0, 0, '2025-12-15 02:30:10', 1),
(13, 1000000013, 'Freidora de Aire 5L', 'Air fryer digital de 5 litros', 499900, 22, 'freidora_aire.png', 0, 0, '2025-12-15 02:30:10', 1),
(15, 1000000015, 'Aspiradora Inalámbrica', 'Aspiradora recargable sin bolsa', 699900, 8, 'aspiradora_inalambrica.png', 0, 0, '2025-12-15 02:30:10', 1),
(16, 1000000016, 'Smartwatch Deportivo', 'Reloj inteligente con monitoreo deportivo', 399900, 27, 'smartwatch_deportivo.png', 0, 0, '2025-12-15 02:30:10', 1),
(17, 1000000017, 'Cámara de Seguridad WiFi', 'Cámara inteligente con visión nocturna', 189900, 34, 'camara_seguridad_wifi.png', 0, 0, '2025-12-15 02:30:10', 1),
(18, 1000000018, 'Enchufe Inteligente WiFi', 'Smart plug compatible con Alexa y Google', 79900, 49, 'enchufe_inteligente_wifi.png', 0, 0, '2025-12-15 02:30:10', 1),
(19, 1000000019, 'Organizador Multiusos Hogar', 'Organizador plástico para cocina u oficina', 59900, 59, '1765849551_organizador_multiusos_hogar.jpg', 0, 0, '2025-12-15 02:30:10', 1),
(20, 1000000020, 'Lámpara LED Escritorio', 'Lámpara LED regulable con puerto USB', 87900, 44, 'lampara_led_escritorio.png', 0, 0, '2025-12-15 02:30:10', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `mensaje` text DEFAULT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_errores`
--

CREATE TABLE `reportes_errores` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Empleado'),
(3, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `sexo` enum('Masculino','Femenino','Otro') NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` varchar(10) NOT NULL,
  `direccion` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT 'default_user.png',
  `rol_id` int(11) NOT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `email`, `sexo`, `fecha_nacimiento`, `telefono`, `direccion`, `password`, `imagen`, `rol_id`, `creado`) VALUES
(0, 'admin', 'administrador', 'admin@mail.com', 'Otro', '2025-12-07', '1111111111', 'Ninguna', '$2y$10$QMq4eqCi063r/XvFX31DwutTxJl.q.VGeIxLOyYufX1CjnjMpQ3Iy', 'CorruptedMaximumGasterBlasterByDrGaster.png', 1, '2025-12-15 03:38:32'),
(1, 'edgar', 'carrascal', 'edgar@gmail.com', 'Masculino', '2025-12-14', '3228267709', 'guaimaral', '$2y$10$E/VyG0mdqMdNxvNNPXJ6L.f7TnkRs17kSVsLt2tc1eEiUkRrnVkLi', 'CuteDemencia.jpg', 1, '2025-12-15 01:28:27'),
(2, 'Leonardo', 'Sequeda Quiroga', 'leo@mail.com', '', '1998-11-11', '3204465849', 'Santa Lucia', '$2y$10$mS.flOwT2YczvglDUriJo.KZAoaaYl784uJ5oYkg53ZFpYKEK47Zy', 'CB3NST_COV.jpg', 3, '2025-12-15 01:51:28'),
(4, 'Julian', 'Sequeda', 'js@mail.com', 'Otro', '1996-10-17', '3143261047', 'js@mail.com', '$2y$10$OoQZKddTCEZkRldRE/hjd.Z7NdAyDUn7tzpVPWl69LFq3Uu5hhpEG', 'EK_PapuGanchosLocos-Logo.png', 1, '2025-12-15 04:02:37'),
(5, 'Juliano', 'Ramirez', 'juliano@mail.com', '', '1996-05-21', '321437503', 'San Eduardo', '$2y$10$fqVCgWHsNJQxT8vK01WgAef2AHZWF3MZZ2q35vsHT1vbMCLG8KOPu', '1765809779_HN.png', 2, '2025-12-15 14:42:59'),
(7, 'prueba', 'test', 'prueba@mail.com', 'Otro', '2010-06-15', '654363534', 'Ninguna', '$2y$10$cprE8vV6NPnDdKjgHkEyiewBP0lS3ZO5V207xsvn66C8jjA.39ssW', 'default_user.png', 3, '2025-12-15 20:19:47');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`,`producto_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `carrito_detalle`
--
ALTER TABLE `carrito_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carrito_id` (`carrito_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `factura_detalle`
--
ALTER TABLE `factura_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `factura_id` (`factura_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `reportes_errores`
--
ALTER TABLE `reportes_errores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carrito_detalle`
--
ALTER TABLE `carrito_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `factura_detalle`
--
ALTER TABLE `factura_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reportes_errores`
--
ALTER TABLE `reportes_errores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD CONSTRAINT `carritos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `carrito_detalle`
--
ALTER TABLE `carrito_detalle`
  ADD CONSTRAINT `carrito_detalle_ibfk_1` FOREIGN KEY (`carrito_id`) REFERENCES `carritos` (`id`),
  ADD CONSTRAINT `carrito_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD CONSTRAINT `facturas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `factura_detalle`
--
ALTER TABLE `factura_detalle`
  ADD CONSTRAINT `factura_detalle_ibfk_1` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`),
  ADD CONSTRAINT `factura_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD CONSTRAINT `reportes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `reportes_errores`
--
ALTER TABLE `reportes_errores`
  ADD CONSTRAINT `reportes_errores_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
