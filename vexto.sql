-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-05-2026 a las 19:52:32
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
-- Base de datos: `vexto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(1, 'ropa_chaqueta'),
(2, 'ropa_sueter'),
(3, 'ropa_chaleco'),
(4, 'ropa_top'),
(5, 'ropa_camiseta'),
(6, 'ropa_pantalon'),
(7, 'ropa_pantalon_largo'),
(8, 'ropa_pantalon_corto'),
(9, 'ropa_bermuda'),
(10, 'ropa_falda'),
(11, 'ropa_vestido'),
(12, 'ropa_vestido_corto'),
(13, 'ropa_vestido_largo'),
(14, 'ropa_vestido_midi'),
(15, 'ropa_mono_overol'),
(16, 'ropa_biquini'),
(17, 'ropa_bañador'),
(18, 'ropa_calcetines'),
(19, 'ropa_calcetin_corto'),
(20, 'ropa_calcetin_medio'),
(21, 'ropa_calcetin_largo'),
(22, 'ropa_bufanda'),
(23, 'ropa_gorro'),
(24, 'ropa_pañuelo'),
(25, 'ropa_chal_pañuelo'),
(26, 'ropa_guante'),
(27, 'ropa_mitones'),
(28, 'ropa_bolso'),
(29, 'ropa_mochila'),
(30, 'ropa_monedero'),
(31, 'ropa_estuche'),
(32, 'ropa_neceser'),
(33, 'ropa_coleteros'),
(34, 'ropa_diadema'),
(35, 'ropa_cinta_pelo'),
(36, 'hogar_manta'),
(37, 'hogar_cojin'),
(38, 'hogar_alfombra'),
(39, 'hogar_posavasos'),
(40, 'hogar_mantel'),
(41, 'hogar_camino_mesa'),
(42, 'hogar_cesta_organizadora'),
(43, 'hogar_amigurumis'),
(44, 'hogar_atrapasueños'),
(45, 'hogar_guirnaldas'),
(46, 'hogar_tapiz_pared'),
(47, 'tecnica_crochet'),
(48, 'tecnica_punto'),
(49, 'tecnica_punto_de_cruz'),
(50, 'tecnica_bordado_clasico'),
(51, 'tecnica_macrame'),
(52, 'material_algodon'),
(53, 'material_lino'),
(54, 'material_sisal'),
(55, 'material_yute'),
(56, 'material_lana'),
(57, 'material_alpaca'),
(58, 'material_angora'),
(59, 'material_mohair'),
(60, 'material_mouliné'),
(61, 'material_acrilico'),
(62, 'material_trapillo'),
(63, 'diseno_manga_corta'),
(64, 'diseno_manga_larga'),
(65, 'diseno_manga_tirantes'),
(66, 'diseno_manga_caida'),
(67, 'diseno_manga_tres_cuartos'),
(68, 'diseno_manga_ranglan'),
(69, 'diseno_sin_manga'),
(70, 'diseno_cuello_redondo'),
(71, 'diseno_cuello_en_v'),
(72, 'diseno_cuello_de_botones'),
(73, 'diseno_cuello_alto'),
(74, 'diseno_cuello_barco'),
(75, 'diseno_cuello_polo'),
(76, 'temporada_primavera'),
(77, 'temporada_verano'),
(78, 'temporada_otoño'),
(79, 'temporada_invierno'),
(80, 'temporada_entre_estacion'),
(81, 'publico_mujer'),
(82, 'publico_hombre'),
(83, 'publico_unisex'),
(84, 'publico_bebe'),
(85, 'publico_infantil'),
(86, 'seccion_ropa'),
(87, 'seccion_hogar'),
(88, 'herramienta_agujas_crochet'),
(89, 'herramienta_aguja_coser'),
(90, 'herramienta_maya_plastico_punto_de_cruz'),
(91, 'herramienta_maya_tela_punto_de_cruz'),
(92, 'color_blanco'),
(93, 'color_negro'),
(94, 'color_gris'),
(95, 'color_gris_claro'),
(96, 'color_gris_oscuro'),
(97, 'color_gris_marengo'),
(98, 'color_canela'),
(99, 'color_beige'),
(100, 'color_crema'),
(101, 'color_arena'),
(102, 'color_marron'),
(103, 'color_chocolate'),
(104, 'color_rojo'),
(105, 'color_granate'),
(106, 'color_burdeos'),
(107, 'color_rosa'),
(108, 'color_rosa_pastel'),
(109, 'color_fucsia'),
(110, 'color_naranja'),
(111, 'color_teja'),
(112, 'color_amarillo'),
(113, 'color_mostaza'),
(114, 'color_verde'),
(115, 'color_verde_oliva'),
(116, 'color_verde_militar'),
(117, 'color_verde_menta'),
(118, 'color_turquesa'),
(119, 'color_azul'),
(120, 'color_azul_marino'),
(121, 'color_azul_celeste'),
(122, 'color_azul_indigo'),
(123, 'color_morado'),
(124, 'color_lila'),
(125, 'color_violeta'),
(126, 'color_dorado'),
(127, 'color_plateado'),
(128, 'color_bronce'),
(129, 'color_multicolor'),
(130, 'color_degradado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria_producto`
--

CREATE TABLE `categoria_producto` (
  `id_categoria` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria_producto`
--

INSERT INTO `categoria_producto` (`id_categoria`, `id_producto`) VALUES
(1, 4),
(3, 5),
(5, 1),
(6, 3),
(17, 1),
(22, 2),
(47, 2),
(47, 4),
(47, 5),
(50, 1),
(52, 1),
(52, 4),
(52, 5),
(56, 2),
(63, 1),
(64, 4),
(73, 5),
(79, 2),
(80, 1),
(81, 5),
(83, 1),
(83, 2),
(83, 4),
(92, 1),
(121, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(11) NOT NULL,
  `id_comprador` int(11) NOT NULL,
  `id_vendedor` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(255) DEFAULT NULL,
  `precio` int(11) NOT NULL,
  `cobrado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id_compra`, `id_comprador`, `id_vendedor`, `fecha`, `id_producto`, `nombre_producto`, `precio`, `cobrado`) VALUES
(1, 5, 4, '2026-05-21 16:47:34', 1, NULL, 20, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas`
--

CREATE TABLE `cuentas` (
  `id_cuenta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `correo_electronico` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuentas`
--

INSERT INTO `cuentas` (`id_cuenta`, `id_usuario`, `correo_electronico`, `password_hash`) VALUES
(1, 1, 'pepito@gmail.com', '$2y$12$9XugCtg7TKWspZ6CzLIX3eCbqKWPBb.71Y8l2l.QTGrpYUvWCcj6q'),
(3, 3, 'pepito2@gmail.com', '$2y$12$zZ7nNYHyYmJeXtDcnjGPgeqqHGl8eXzF4lycxHiwU.7QoppbgYW1i'),
(4, 4, 'admin@vexto.com', '$2y$12$q3OnsSWdLG4.AVf1e4tBb.4Z5k1Oa7Pz2IJxOmZzuEFx9iDJFOb4C'),
(5, 5, 'administradores@vexto.com', '$2y$12$qCNnRYKFyuTEh6pD8kfh1.gN9UTfvwHIoh6EHZWlYkYsH1nAsGJLu'),
(6, 6, 'lolita@gmail.ocm', '$2y$12$FXRsH.f5VlkFjKV2MoWaiOSSUWujcN42jdKo6ACX8NzOKfVctbjDa'),
(7, 7, 'luna@gmail.com', '$2y$12$brxtl8Zq/DvgG4RN/UziG.Ej6Bj.IhZ2lJV33cf/faZcqHVZ6zWcS'),
(8, 8, 'juana@gmail.com', '$2y$12$.dWyynXQGv1H2G.QQxtMGuwmApfWg6A/gIcffKVobmOPSuqedD89e'),
(9, 9, 'pepa@gmail.com', '$2y$12$Zzv38/GdxhZ5i.8gW4B8lOBG9YkMSjM5XQGzfd4R8QA6b61Ie7r7e'),
(10, 10, 'rupe@gmail.com', '$2y$12$7/tvelQqwl/5SaOfNlWWRuwOcp6qhX9iqSPYHsN2Mfi/yigO3LOtK');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes_productos`
--

CREATE TABLE `imagenes_productos` (
  `id_imagen` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `url_imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `imagenes_productos`
--

INSERT INTO `imagenes_productos` (`id_imagen`, `id_producto`, `url_imagen`) VALUES
(1, 1, 'img/productos/prod_1_0_1779377536.png'),
(2, 2, 'img/productos/prod_2_0_1779380109.png'),
(3, 3, 'img/productos/prod_3_0_1779383435.jpg'),
(4, 4, 'img/productos/prod_4_0_1779434427.jpg'),
(5, 5, 'img/productos/prod_5_0_1779435080.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `precio`, `id_usuario`, `descripcion`) VALUES
(1, 'camiseta de huevo', 20.00, 4, 'camiseta de algodon con un deseño de huevo'),
(2, 'bufanda', 10.00, 5, 'Bufanda artesanal'),
(3, 'pantalon', 50.00, 3, 'pantalon largo'),
(4, 'Chaqueta', 15.00, 7, 'chaqueta de colores'),
(5, 'sueter', 50.00, 9, 'sueter calentito');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rangos`
--

CREATE TABLE `rangos` (
  `id_rango` int(11) NOT NULL,
  `nombre_rango` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rangos`
--

INSERT INTO `rangos` (`id_rango`, `nombre_rango`) VALUES
(1, 'usuario'),
(2, 'administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tallas`
--

CREATE TABLE `tallas` (
  `id_talla` int(11) NOT NULL,
  `talla` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tallas`
--

INSERT INTO `tallas` (`id_talla`, `talla`) VALUES
(1, 'xxs'),
(2, 'xs'),
(3, 's'),
(4, 'm'),
(5, 'l'),
(6, 'xl'),
(7, '2xl'),
(8, '3xl'),
(9, '4xl'),
(10, '5xl'),
(11, '6xl'),
(12, '32'),
(13, '34'),
(14, '36'),
(15, '38'),
(16, '40'),
(17, '42'),
(18, '44'),
(19, '46'),
(20, '48'),
(21, '50'),
(22, '0'),
(23, '2'),
(24, '4'),
(25, '6'),
(26, '8'),
(27, '10'),
(28, '12'),
(29, '14'),
(30, '16'),
(31, '18'),
(32, 'bebe_0_3m'),
(33, 'bebe_3_6m'),
(34, 'bebe_6_12m'),
(35, 'bebe_12_18m'),
(36, 'bebe_18_24m'),
(37, 'infantil_2_3a'),
(38, 'infantil_4_5a'),
(39, 'infantil_6_7a'),
(40, 'infantil_8_9a'),
(41, 'calzado_35'),
(42, 'calzado_36'),
(43, 'calzado_37'),
(44, 'calzado_38'),
(45, 'calzado_39'),
(46, 'calzado_40'),
(47, 'calzado_41'),
(48, 'calzado_42'),
(49, 'calzado_43'),
(50, 'calzado_44'),
(51, 'calzado_45'),
(52, 'calzado_46'),
(53, 'calzado_5'),
(54, 'calzado_6'),
(55, 'calzado_7'),
(56, 'calzado_8'),
(57, 'calzado_9'),
(58, 'calzado_10'),
(59, 'calzado_11'),
(60, 'calzado_12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `talla_producto`
--

CREATE TABLE `talla_producto` (
  `id_talla` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `talla_producto`
--

INSERT INTO `talla_producto` (`id_talla`, `id_producto`) VALUES
(2, 1),
(3, 2),
(3, 4),
(3, 5),
(4, 1),
(7, 5),
(8, 2),
(16, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `direccion` text NOT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_rango` int(11) DEFAULT NULL,
  `es_vip` tinyint(1) DEFAULT 0,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `username`, `fecha_nacimiento`, `telefono`, `direccion`, `fecha_inicio`, `id_rango`, `es_vip`, `foto_perfil`) VALUES
(1, 'Pepito', 'Pepi', '2009-02-28', '111222333', 'casa pepito calle 2', '2026-05-20 20:43:00', 1, 0, NULL),
(2, 'Pepe', 'pepio', '2009-02-28', '111222333', 'casa pepito calle 2', '2026-05-20 20:43:57', 1, 0, NULL),
(3, 'Pepe', 'pepito', '2009-02-28', '111222333', 'casa pepito calle 2', '2026-05-20 20:47:32', 1, 1, 'img/perfiles/perfil_3_1779382704.png'),
(4, 'admin', 'administrador', '2000-01-01', '111111111', 'casa de los administradores', '2026-05-21 14:50:31', 2, 0, NULL),
(5, 'administrador', 'admin', '2000-01-01', '111111111', 'calle administradores', '2026-05-21 16:09:53', 2, 1, NULL),
(6, 'Lola', 'lolita', '2000-01-01', '666777888', 'calle lolita', '2026-05-22 07:12:50', 1, 0, 'img/perfiles/perfil_6_1779434023.webp'),
(7, 'luna', 'lunita', '2000-01-01', '666777888', 'calle lunita', '2026-05-22 07:18:01', 1, 0, 'img/perfiles/perfil_7_1779434324.webp'),
(8, 'juana', 'Juanita', '2001-01-01', '666777888', 'calle juanita', '2026-05-22 07:26:10', 1, 0, NULL),
(9, 'Pepa', 'Pepita', '2001-01-01', '666777888', 'calle pepita', '2026-05-22 07:28:35', 1, 1, 'img/perfiles/perfil_9_1779434959.webp'),
(10, 'ruperta', 'rupertita', '0000-00-00', '', '', '2026-05-22 07:36:54', 1, 0, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `categoria_producto`
--
ALTER TABLE `categoria_producto`
  ADD PRIMARY KEY (`id_categoria`,`id_producto`),
  ADD KEY `fk_producto_categoria_inter` (`id_producto`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compra_comprador` (`id_comprador`),
  ADD KEY `fk_compra_vendedor` (`id_vendedor`),
  ADD KEY `fk_compra_producto` (`id_producto`);

--
-- Indices de la tabla `cuentas`
--
ALTER TABLE `cuentas`
  ADD PRIMARY KEY (`id_cuenta`),
  ADD UNIQUE KEY `correo_electronico` (`correo_electronico`),
  ADD KEY `fk_cuenta_usuario` (`id_usuario`);

--
-- Indices de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD PRIMARY KEY (`id_imagen`),
  ADD KEY `fk_imagen_producto` (`id_producto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_producto_usuario` (`id_usuario`);

--
-- Indices de la tabla `rangos`
--
ALTER TABLE `rangos`
  ADD PRIMARY KEY (`id_rango`);

--
-- Indices de la tabla `tallas`
--
ALTER TABLE `tallas`
  ADD PRIMARY KEY (`id_talla`);

--
-- Indices de la tabla `talla_producto`
--
ALTER TABLE `talla_producto`
  ADD PRIMARY KEY (`id_talla`,`id_producto`),
  ADD KEY `fk_producto_talla_inter` (`id_producto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `fk_usuario_rango` (`id_rango`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cuentas`
--
ALTER TABLE `cuentas`
  MODIFY `id_cuenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  MODIFY `id_imagen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `rangos`
--
ALTER TABLE `rangos`
  MODIFY `id_rango` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tallas`
--
ALTER TABLE `tallas`
  MODIFY `id_talla` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categoria_producto`
--
ALTER TABLE `categoria_producto`
  ADD CONSTRAINT `fk_categoria_inter` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_producto_categoria_inter` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compra_comprador` FOREIGN KEY (`id_comprador`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_compra_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_compra_vendedor` FOREIGN KEY (`id_vendedor`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `cuentas`
--
ALTER TABLE `cuentas`
  ADD CONSTRAINT `fk_cuenta_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD CONSTRAINT `fk_imagen_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `talla_producto`
--
ALTER TABLE `talla_producto`
  ADD CONSTRAINT `fk_producto_talla_inter` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_talla_inter` FOREIGN KEY (`id_talla`) REFERENCES `tallas` (`id_talla`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuario_rango` FOREIGN KEY (`id_rango`) REFERENCES `rangos` (`id_rango`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
