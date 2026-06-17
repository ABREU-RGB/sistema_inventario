-- phpMyAdmin SQL Dump
-- Versión corregida y unificada con módulo de Inventario Centralizado

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- TABLAS ORIGINALES DEL SISTEMA
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `perfil` varchar(255) NOT NULL DEFAULT 'estudiante',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `perfil`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'jorge', 'broforgamesplay808@gmail.com', 'estudiante', NULL, '$2y$12$45dl5r6QdkSh40rmoPiteuMoLWD6zPRN/QkIP5pckquZrn9BoUgRq', NULL, '2026-03-12 13:16:46', '2026-04-25 20:07:46'),
(2, 'jesus adrian', 'jesusadrianmayormontes@gmail.com', 'estudiante', NULL, '$2y$12$eBkOxbHrhKgy.NReanqWcOLMSVUhFLQ4QUKKi5t0tjVf.oR/RvWcG', NULL, '2026-03-26 22:42:43', '2026-03-26 22:42:43'),
(3, 'jose alberto gonzales rivas', 'jose@gmail.com', 'administrador', NULL, '$2y$12$bGYYxt7EzWStmuRQTOf4IOpeDExb8UCQcGuR80PvEM8Ym7BA9pbXO', NULL, '2026-04-27 19:32:20', '2026-04-27 19:32:20'),
(4, 'diego', 'diegoAlberto@gmail.com', 'estudiante', NULL, '$2y$12$4Ym4pc7mrwAVCi.7vdtYQeldZOI5BqCtlTizIsSNZZECZi5oBGmN.', NULL, '2026-04-27 21:19:21', '2026-04-27 21:19:21'),
(5, 'adriana', 'adriana@gmail.com', 'estudiante', NULL, '$2y$12$uk83dbEmq9YjFV3AcC2IbOjb6FMbIiOe.Nx.3TXrSZLyE38Oa14L2', NULL, '2026-04-29 01:46:21', '2026-04-29 01:46:21');

CREATE TABLE `libros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `autor` varchar(255) NOT NULL,
  `año_publicacion` date DEFAULT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `idioma` varchar(255) DEFAULT NULL,
  `cantidad_stock` int(11) NOT NULL DEFAULT 0,
  `estatus` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `libros` (`id`, `titulo`, `autor`, `año_publicacion`, `genero`, `idioma`, `cantidad_stock`, `estatus`, `created_at`, `updated_at`) VALUES
(1, 'harry potter', 'roland', '2026-04-28', 'suspenso', 'Árabe', 100, 1, '2026-04-28 18:13:18', '2026-04-28 18:13:18'),
(2, 'El pincipito', 'wilmer', '2026-04-28', 'educativo', 'Árabe', 96, 1, '2026-04-28 18:15:06', '2026-04-28 18:15:06'),
(3, 'mi jardin', 'alexis', '2026-04-28', 'fantasia', 'Japonés', 100, 1, '2026-04-28 18:15:32', '2026-04-28 18:15:32');

CREATE TABLE `prestamo_libro` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estatus` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_prestamo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `prestamo_id` bigint(20) UNSIGNED NOT NULL,
  `libro_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `estatus` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `animal` (
  `id_animal` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `especie` varchar(255) NOT NULL,
  `propietario` varchar(255) NOT NULL,
  `color` varchar(255) DEFAULT NULL,
  `peso` int(255) DEFAULT NULL,
  `genero` varchar(255) DEFAULT NULL,
  `estatus` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `empleados` (
  `id_empleado` bigint(20) UNSIGNED NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `salario` decimal(10,2) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `hora_entrada` time DEFAULT NULL,
  `color_uniforme` varchar(50) DEFAULT NULL,
  `departamento` varchar(100) NOT NULL,
  `nivel_experiencia` varchar(50) NOT NULL,
  `es_fijo` tinyint(1) NOT NULL DEFAULT 0,
  `observaciones` text DEFAULT NULL,
  `estatus` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `enfermedades_651` (
  `id_Enfermedades_651` int(11) NOT NULL,
  `nombre_comun_651` varchar(120) NOT NULL,
  `nombre_cientifico_651` varchar(120) NOT NULL,
  `codigo_651` varchar(10) NOT NULL,
  `categoria_651` varchar(100) NOT NULL,
  `metodo_diagnostico_651` varchar(100) NOT NULL,
  `organos_afectados_651` text DEFAULT NULL,
  `recibe_hospitalizacion_651` tinyint(1) UNSIGNED NOT NULL DEFAULT 1,
  `via_transmision_651` text DEFAULT NULL,
  `complicaciones_comunes_651` text DEFAULT NULL,
  `sintomas_651` text DEFAULT NULL,
  `estatus_651` tinyint(1) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `placa` varchar(10) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo_anio` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `combustible` varchar(30) NOT NULL,
  `extras` text DEFAULT NULL,
  `esta_disponible` tinyint(1) UNSIGNED NOT NULL DEFAULT 1,
  `estatus` tinyint(1) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `prestamos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- MÓDULO NUEVO CORRECTO: INVENTARIO, FACTURAS, PRODUCTOS, CLIENTES Y TESORERÍA
-- --------------------------------------------------------

-- 1. Tabla Base de Productos (Catálogo)
DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_barra` varchar(255) NOT NULL UNIQUE,
  `nombre` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `talla` varchar(10) NOT NULL,
  `color` varchar(50) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `estatus` int(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Re-inserción de tus datos de prueba de productos
INSERT INTO `productos` (`id_producto`, `codigo_barra`, `nombre`, `marca`, `categoria`, `talla`, `color`, `precio`, `estatus`, `created_at`, `updated_at`) VALUES
(1, '750100000001', 'zapatillas', 'nike', 'calzado', '40', 'azules', 80.90, 1, '2026-04-01 23:02:05', '2026-04-01 23:02:05');

-- 2. Tabla Central de Clientes
CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `cedula` varchar(255) NOT NULL UNIQUE,
  `telefono` varchar(255) NOT NULL,
  `direccion` text NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `status` varchar(50) NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla Central Maestra: inventario (¡Añadida correctamente!)
CREATE TABLE `inventario` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `stock_actual` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 0,
  `ubicacion` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventario_producto_id_unique` (`producto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla Central Maestra: tesoreria
CREATE TABLE `tesoreria` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `concepto` varchar(255) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla Central Maestra: facturas
CREATE TABLE `facturas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `numero_factura` varchar(255) NOT NULL UNIQUE,
  `tipo` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `impuesto` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla Dependiente: factura_detalles
CREATE TABLE `factura_detalles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `factura_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabla Dependiente: detalle_inventario (Kardex / Historial conectado a la maestra del inventario)
CREATE TABLE `detalle_inventario` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `inventario_id` bigint(20) UNSIGNED NOT NULL,
  `tipo_movimiento` varchar(100) NOT NULL, -- 'entrada', 'salida', 'ajuste'
  `referencia` varchar(255) DEFAULT NULL, -- Ej: Número de factura
  `observacion` text DEFAULT NULL,
  `fecha` date NOT NULL,
  `cantidad_anterior` int(11) NOT NULL,
  `movimiento` int(11) NOT NULL,
  `cantidad_final` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabla Dependiente: detalle_tesoreria
CREATE TABLE `detalle_tesoreria` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tesoreria_id` bigint(20) UNSIGNED NOT NULL,
  `factura_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo_movimiento` varchar(100) NOT NULL,
  `metodo_pago` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha` date NOT NULL,
  `saldo_anterior` decimal(10,2) NOT NULL,
  `movimiento` decimal(10,2) NOT NULL,
  `saldo_final` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- DEFINICIÓN DE ÍNDICES Y LLAVES PRIMARIAS ORIGINALES
-- --------------------------------------------------------

ALTER TABLE `animal` ADD PRIMARY KEY (`id_animal`);
ALTER TABLE `cache` ADD PRIMARY KEY (`key`);
ALTER TABLE `cache_locks` ADD PRIMARY KEY (`key`);
ALTER TABLE `detalle_prestamo` ADD PRIMARY KEY (`id`), ADD KEY `detalle_prestamo_prestamo_id_foreign` (`prestamo_id`), ADD KEY `detalle_prestamo_libro_id_foreign` (`libro_id`);
ALTER TABLE `empleados` ADD PRIMARY KEY (`id_empleado`);
ALTER TABLE `enfermedades_651` ADD PRIMARY KEY (`id_Enfermedades_651`);
ALTER TABLE `failed_jobs` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);
ALTER TABLE `jobs` ADD PRIMARY KEY (`id`), ADD KEY `jobs_queue_index` (`queue`);
ALTER TABLE `job_batches` ADD PRIMARY KEY (`id`);
ALTER TABLE `libros` ADD PRIMARY KEY (`id`);
ALTER TABLE `migrations` ADD PRIMARY KEY (`id`);
ALTER TABLE `password_reset_tokens` ADD PRIMARY KEY (`email`);
ALTER TABLE `prestamos` ADD PRIMARY KEY (`id`);
ALTER TABLE `prestamo_libro` ADD PRIMARY KEY (`id`), ADD KEY `prestamo_libro_usuario_id_foreign` (`usuario_id`);
ALTER TABLE `sessions` ADD PRIMARY KEY (`id`), ADD KEY `sessions_user_id_index` (`user_id`), ADD KEY `sessions_last_activity_index` (`last_activity`);
ALTER TABLE `users` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `users_email_unique` (`email`);
ALTER TABLE `vehiculos` ADD PRIMARY KEY (`id_vehiculo`), ADD UNIQUE KEY `placa` (`placa`);


-- --------------------------------------------------------
-- CONFIGURACIÓN DE AUTO_INCREMENTS
-- --------------------------------------------------------

ALTER TABLE `animal` MODIFY `id_animal` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
ALTER TABLE `detalle_prestamo` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
ALTER TABLE `empleados` MODIFY `id_empleado` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `enfermedades_651` MODIFY `id_Enfermedades_651` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `failed_jobs` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `jobs` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `libros` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `migrations` MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
ALTER TABLE `prestamos` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `prestamo_libro` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
ALTER TABLE `users` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `vehiculos` MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


-- --------------------------------------------------------
-- ÍNDICES Y CLAVES FORÁNEAS DEL NUEVO MÓDULO CORREGIDO
-- --------------------------------------------------------

ALTER TABLE `inventario`
  ADD CONSTRAINT `inventario_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `detalle_inventario`
  ADD KEY `detalle_inventario_inventario_id_foreign` (`inventario_id`),
  ADD CONSTRAINT `detalle_inventario_inventario_id_foreign` FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `facturas`
  ADD KEY `facturas_cliente_id_foreign` (`cliente_id`),
  ADD CONSTRAINT `facturas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE `factura_detalles`
  ADD KEY `factura_detalles_factura_id_foreign` (`factura_id`),
  ADD KEY `factura_detalles_producto_id_foreign` (`producto_id`),
  ADD CONSTRAINT `factura_detalles_factura_id_foreign` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `factura_detalles_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`) ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE `detalle_tesoreria`
  ADD KEY `detalle_tesoreria_tesoreria_id_foreign` (`tesoreria_id`),
  ADD KEY `detalle_tesoreria_factura_id_foreign` (`factura_id`),
  ADD CONSTRAINT `detalle_tesoreria_tesoreria_id_foreign` FOREIGN KEY (`tesoreria_id`) REFERENCES `tesoreria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detalle_tesoreria_factura_id_foreign` FOREIGN KEY (`factura_id`) REFERENCES `facturas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;


-- --------------------------------------------------------
-- RESTRICCIONES ORIGINALES RESTANTES
-- --------------------------------------------------------

ALTER TABLE `detalle_prestamo`
  ADD CONSTRAINT `detalle_prestamo_libro_id_foreign` FOREIGN KEY (`libro_id`) REFERENCES `libros` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_prestamo_prestamo_id_foreign` FOREIGN KEY (`prestamo_id`) REFERENCES `prestamo_libro` (`id`) ON DELETE CASCADE;

ALTER TABLE `prestamo_libro`
  ADD CONSTRAINT `prestamo_libro_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;