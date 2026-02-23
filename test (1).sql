-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2025 a las 17:01:40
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
-- Base de datos: `test`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `email`, `telefono`, `direccion`, `fecha_registro`, `usuario_id`) VALUES
(1, 'martin', 'martinfernandez@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL),
(2, 'mateo', 'mateo12@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL),
(3, 'guillermo', 'guillermo123@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL),
(4, 'koala', 'koala09@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL),
(5, 'gato', 'gatocapo123@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL),
(6, 'panda12', 'panda12@gmail.com', NULL, NULL, '2025-12-10 15:10:37', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `IDempleado` int(11) NOT NULL,
  `Nombre` varchar(20) NOT NULL,
  `Apellido` varchar(20) NOT NULL,
  `Numero` varchar(12) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`IDempleado`, `Nombre`, `Apellido`, `Numero`, `usuario_id`) VALUES
(1, 'Manuel', 'Fuentes', '1123546745', NULL),
(2, 'Jose', 'Grister', '1145639673', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `producto` varchar(100) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL,
  `cliente` varchar(100) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `empleado_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `producto`, `precio`, `ubicacion`, `estado`, `cliente`, `producto_id`, `cliente_id`, `empleado_id`) VALUES
(1, 'Cepillo Eléctrico', 35000, '', 'entregado', '', NULL, NULL, NULL),
(2, 'Vaporeta', 80000, '', 'entregado', '', NULL, NULL, NULL),
(3, 'Cepillo Eléctrico', 35000, 'Pedernera 2340', 'entregado', '', NULL, NULL, NULL),
(4, 'Aspiradora Robot', 120000, 'Av.varela 1334', 'entregado', '', NULL, NULL, NULL),
(5, 'Aspiradora Robot', 120000, 'Palermo 1245', 'entregado', 'Tomas', NULL, NULL, NULL),
(6, 'Aspiradora Robot', 120000, 'bonavista 1550', 'entregado', 'Chelo', NULL, NULL, NULL),
(7, 'Aspiradora Robot', 120000, 'Av.varela 1334', 'vendido', 'guillermo', NULL, NULL, NULL),
(8, 'Vaporeta', 80000, 'Pedernera 2340', 'vendido', 'martin', NULL, NULL, NULL),
(9, 'Aspiradora Robot', 120000, 'Av.San Martin', 'pendiente', '', NULL, NULL, NULL),
(10, 'Cepillo Eléctrico', 35000, 'Av.San Martin', 'pendiente', '', NULL, NULL, NULL),
(11, 'Cepillo Eléctrico', 35000, 'Av.San Martin', 'vendido', 'mateo', NULL, NULL, NULL),
(12, 'Aspiradora Robot', 120000, 'bonavista 1550', 'vendido', 'guillermo', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL,
  `imagen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `imagen`) VALUES
(1, 'Aspiradora Robot', 120000, 'aspiradora.jfif'),
(2, 'Vaporeta', 80000, 'vaporeta.jfif'),
(3, 'Purificador de Aire', 150000, 'purificador.jfif'),
(4, 'Cepillo Eléctrico', 35000, 'cepillo.jfif'),
(7, 'Limpiador Multiusos', 35000, 'fefe.jfif'),
(9, 'Lavandina', 25000, 'grr.jfif');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `role`) VALUES
(13, 'martin', 'martinfernandez@gmail.com', 'martin123', 'user'),
(14, 'mateo', 'mateo12@gmail.com', 'mateo123', 'user'),
(15, 'Administrador', 'admin@marketplus.com', 'admin123', 'admin'),
(16, 'Repartidor Oficial', 'repartidor@marketplus.com', 'repartidor123', 'repartidor'),
(17, 'guillermo', 'guillermo123@gmail.com', 'guillermo123', 'user'),
(18, 'koala', 'koala09@gmail.com', 'koala123', 'user'),
(19, 'gato', 'gatocapo123@gmail.com', 'gato123', 'user'),
(20, 'panda12', 'panda12@gmail.com', 'panda123', 'user'),
(21, 'empleado', 'empleado@marketplus.com', 'empleado123', 'empleado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `producto_nombre` varchar(150) NOT NULL,
  `precio_unitario` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `empleado_id` int(11) DEFAULT NULL,
  `empleado_nombre` varchar(100) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `pedido_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_cliente_usuario` (`usuario_id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`IDempleado`),
  ADD KEY `fk_empleado_usuario` (`usuario_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pedido_producto` (`producto_id`),
  ADD KEY `fk_pedido_cliente` (`cliente_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_venta_pedido` (`pedido_id`),
  ADD KEY `fk_venta_empleado` (`empleado_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `IDempleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `fk_cliente_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `fk_empleado_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedido_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pedido_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_venta_empleado` FOREIGN KEY (`empleado_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_venta_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
