-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         5.7.44-log - MySQL Community Server (GPL)
-- SO del servidor:              Win32
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para marketplace_artesanal
CREATE DATABASE IF NOT EXISTS `marketplace_artesanal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `marketplace_artesanal`;

-- Volcando estructura para tabla marketplace_artesanal.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.cache: ~2 rows (aproximadamente)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1795532607),
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1795532607;', 1795532607);

-- Volcando estructura para tabla marketplace_artesanal.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.cache_locks: ~0 rows (aproximadamente)

-- Volcando estructura para tabla marketplace_artesanal.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.failed_jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla marketplace_artesanal.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla marketplace_artesanal.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.job_batches: ~0 rows (aproximadamente)

-- Volcando estructura para tabla marketplace_artesanal.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.migrations: ~7 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_10_215843_add_rol_to_users_table', 2),
	(5, '2026_11_10_221532_corregir_campo_rol_users', 3),
	(6, '2026_11_17_225355_create_productos_table', 4),
	(7, '2026_11_17_225356_create_solicituds_table', 4);

-- Volcando estructura para tabla marketplace_artesanal.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.password_reset_tokens: ~0 rows (aproximadamente)

-- Volcando estructura para tabla marketplace_artesanal.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT '10',
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `productos_user_id_foreign` (`user_id`),
  CONSTRAINT `productos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.productos: ~1 rows (aproximadamente)
INSERT INTO `productos` (`id`, `nombre`, `categoria`, `precio`, `stock`, `descripcion`, `user_id`, `created_at`, `updated_at`) VALUES
	(1, 'tejido artesanal', 'Joyería', 10.00, 20, 'hilo nylon y huallruro', 12, '2026-11-24 20:04:21', '2026-11-24 20:04:21');

-- Volcando estructura para tabla marketplace_artesanal.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.sessions: ~3 rows (aproximadamente)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('2LjCTtnEMh4z7qIbJMbSvHOpgFM9GJTm0l8XHWWU', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJOUmtTZ3gwQVZjMkdsS3Z4c2lZWlBOblpaSkt4a1VqZXJybkdIWXBaIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXByYWRvclwvY2F0YWxvZ28iLCJyb3V0ZSI6ImNvbXByYWRvci5jYXRhbG9nbyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6OSwicGFzc3dvcmRfaGFzaF93ZWIiOiIyMTVlNTM1NGQ1ZTIwZWUzMDk3NTc2NDIzNzFjNjAzZjI3YWFjM2U4Zjg4YmQ3NTE1NWZlMGY1YzkxYmM0ZmExIn0=', 1794958154),
	('HetFCcEGWpGv6vBy74gpKT19NL9rNNssc4h9WzJG', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJPbElESUtQUDhBMVUzdXhsUEREUDI5Q1BtMXRjN0l3Y1JTZUU0VHdQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWdpc3RybyIsInJvdXRlIjoicmVnaXN0ZXIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NSwicGFzc3dvcmRfaGFzaF93ZWIiOiJiMDNlYjM1MzViMWJjYTdkYTYwOGRiYjEyOGI3YmQ5ZDA5ZjRjNWQ3ZGFjMzE0YjBmMTVlOWM3YzlhNDA5NDUzIn0=', 1794954372),
	('OGQXiLhAKHt5z8GX5LDJews2RMapD9fpuplqtMnK', 13, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKdjRjRkVtbG5WdjZpRUY2WXQ1ZVo4bHlwUHMzN2tRWDgxdUZ0UEYzIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbXByYWRvclwvY2F0YWxvZ28iLCJyb3V0ZSI6ImNvbXByYWRvci5jYXRhbG9nbyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MTMsInBhc3N3b3JkX2hhc2hfd2ViIjoiOGY5ZGNlOTYzZmM1OGNlZTU0M2U3Yzc3ZDQ0YmZlNjliYWMzMWE0MTdkZDQ0YzY0OTMwNWJhYWY4YjZlZDk2ZiJ9', 1795535154);

-- Volcando estructura para tabla marketplace_artesanal.solicituds
CREATE TABLE IF NOT EXISTS `solicituds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `producto_id` bigint(20) unsigned NOT NULL,
  `cantidad` int(11) NOT NULL,
  `detalle` text COLLATE utf8mb4_unicode_ci,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `solicituds_user_id_foreign` (`user_id`),
  KEY `solicituds_producto_id_foreign` (`producto_id`),
  CONSTRAINT `solicituds_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `solicituds_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.solicituds: ~1 rows (aproximadamente)
INSERT INTO `solicituds` (`id`, `user_id`, `producto_id`, `cantidad`, `detalle`, `estado`, `created_at`, `updated_at`) VALUES
	(1, 13, 1, 2, 'Miraflores la esperanza', 'Pendiente', '2026-11-24 20:45:43', '2026-11-24 20:45:43');

-- Volcando estructura para tabla marketplace_artesanal.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rol` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'comprador',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla marketplace_artesanal.users: ~13 rows (aproximadamente)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `rol`) VALUES
	(1, 'Dyanne Cipriano', 'dyannemcs@gmail.com', NULL, '$2y$12$wvcUwfD4s2LV6hZFCMucnOep/PsK3f4U4rFlFTpUpEglLv6CFf8YG', NULL, '2026-11-11 02:56:53', '2026-11-11 02:56:53', 'comprador'),
	(2, 'Vendedor Prueba', 'vendedor@arteraiz.test', NULL, '$2y$12$34ZCtfZfGNsqjYZWUBpjxOqT4Sp6KBUgd3voFsVJMP9d/8gsUJt8G', NULL, '2026-11-11 03:45:15', '2026-11-11 03:45:15', 'vendedor'),
	(3, 'Comprador Prueba', 'comprador@arteraiz.test', NULL, '$2y$12$F9eWbKpKQ.ws5mZudkio.eRyXr17/9gfcQnXC326ck94me1H1Xshq', NULL, '2026-11-11 04:25:43', '2026-11-11 04:25:43', 'comprador'),
	(4, 'Administrador Prueba', 'admin@arteraiz.test', NULL, '$2y$12$qxxwZWLdjLfujjMi3YdG9uWvYM96R1/MQ20shsh4MbxKH9f4VZmdO', NULL, '2026-11-11 04:25:44', '2026-11-11 04:25:44', 'administrador'),
	(5, 'DYANNE MERRY', '2023110576@udh.edu.pe', NULL, '$2y$12$qMRmlo.eNHnYg5WNOGyFz.gpnfKszMwhJnC3B401KeOfEaK5R.MuG', NULL, '2026-11-18 03:26:12', '2026-11-18 03:26:12', 'comprador'),
	(6, 'fulana', 'artesana@gmail.com', NULL, '$2y$12$ip02Zzg/x9CG36v3BLH6SeqIIeWvPx6wzdVfrPkc3yMNkZXUEPWfy', NULL, '2026-11-18 03:29:32', '2026-11-18 03:29:32', 'comprador'),
	(7, 'Test User', 'test@example.com', '2026-11-18 04:04:49', '$2y$12$yL8/4vkcXtFqxYBXJFgb8elvrKWCzVyBwfA1PFlzBLplFM4mHlpjS', 'AHUmEhWNSa', '2026-11-18 04:04:49', '2026-11-18 04:04:49', 'comprador'),
	(8, 'Vendedor', 'vendedor@gmail.com', NULL, '$2y$12$ZDd19E1jHMtXQPAYF5fKN.HpaV/2tcaaHjOb/o5PBwEysTDbvflmi', NULL, '2026-11-18 04:25:04', '2026-11-18 04:25:04', 'comprador'),
	(9, 'Maribel', 'Maribel@gmail.com', NULL, '$2y$12$WfeMncsR3Ux5jl6z/ke17OeZ1enDz7ysm/NQWPJQrEBZVvpIVcwxm', NULL, '2026-11-18 04:29:03', '2026-11-18 04:29:03', 'comprador'),
	(10, 'Vendedor', 'vendedor123@gmail.com', NULL, '$2y$12$1qxd8QJE3YLof2vMMIjJNOxg8najAElBWMn9zgZQcVbpGqJvsJicC', NULL, '2026-11-24 19:39:18', '2026-11-24 19:39:18', 'comprador'),
	(11, 'comprador', 'comprador123@gmail.com', NULL, '$2y$12$5pw9Ma32.anhb7wiwtz9B.gceeizOGcLzknVZjUFEM.ojyZ6EKFby', NULL, '2026-11-24 19:41:22', '2026-11-24 19:41:22', 'comprador'),
	(12, 'lavendedora2', 'lavendedora2@gmail.com', NULL, '$2y$12$8./eLxs1/d0wFCeWYXFfbeBWatyi/mhgGR5EhBaf9XuFZ5kT3d9GG', NULL, '2026-11-24 19:51:11', '2026-11-24 19:51:11', 'vendedor'),
	(13, 'lacompradora', 'lacompradora2@gmail.com', NULL, '$2y$12$B4YQ0qTMyVaSGB7ETsfkMuj/JBxR78Rf/J6NKFXFILmmaOPMkG1Ta', NULL, '2026-11-24 20:44:03', '2026-11-24 20:44:03', 'comprador');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
