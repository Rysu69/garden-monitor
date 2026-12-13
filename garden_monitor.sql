-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 13, 2026 at 07:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `garden_monitor`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('monitor-kebun-cache-livewire-rate-limiter:b7b91835d4dafc0051094c0282254faf568b424c', 'i:1;', 1796908616),
('monitor-kebun-cache-livewire-rate-limiter:b7b91835d4dafc0051094c0282254faf568b424c:timer', 'i:1796908616;', 1796908616);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `humidity_logs`
--

CREATE TABLE `humidity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `valve_number` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `humidity_score` decimal(5,2) NOT NULL,
  `pump_active` tinyint(1) NOT NULL DEFAULT '0',
  `flow_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `trigger_source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `recorded_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_23_142106_create_watering_settings_table', 1),
(5, '2026_11_23_142115_create_humidity_logs_table', 1),
(6, '2026_12_04_120954_add_flow_rate_to_humidity_logs_table', 2),
(7, '2026_12_04_122113_add_valve_and_flow_to_humidity_logs_table', 3),
(8, '2026_12_04_124950_add_max_humidity_to_watering_settings_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5xI1uAsjeyh6qScw28YeBX0nUOqLVYPRC26Uy7s8', NULL, '114.10.150.10', 'SuperhumanDesktop/1.0', 'eyJfdG9rZW4iOiJoNms5V1huUHhGR3dEV0o5ekpKSHpWUW1CTm9INURwNWJTSDBVeERtIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiOWFhNTExYjEzY2UxZmI1YjBkZWNhNDdhYzc3NDk5Y2YxZTlhN2ZlMjJkNDFjMjI4ZmU5NWVmYTdmYjRmZDU3NSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93aHZtay0xMDMtOTUtNy03MC5mcmVlLnBpbmdneS5uZXQiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796907947),
('73AqXY3t0pCcbmuY3uiADnDeZNbMBWSFNtFflnhg', 1, '114.10.150.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI0N3hOa0dWZEp2S3pKMnFUZGZZa2RtYWJLUlhYY1RQSUd4NlhGcU9nIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoieUxLMVZzaDVYb293V3hYM2tHcUxwODBVTGJONGlZRW42S3Y0TFh0RyJ9fSwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93aHZtay0xMDMtOTUtNy03MC5mcmVlLnBpbmdneS5uZXRcL2FkbWluIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5wYWdlcy5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIyYTEyNzZkNzc2NTdkMTNlOTA2MjZjZGQ1YTliZDI2MjliZDYzNTRkYjgyYmNmNjQxY2FmMmFkYjNlNDQxMWIzIn0=', 1796908371),
('7ao5tvjQeSRqGXhOz42nPICZyqnSX79f1GermL7q', 1, '114.10.150.10', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJOZVhiYk1Fck41dWRNUXRpekRYVVlFeHF5dDdQelZ6WXh5akVFQUw2IiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiZTZNeHI5S3c5SExUQUkwUloyeDZQNElXN1NoNURrcVh1OTFpM3I3TiJ9fSwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93aHZtay0xMDMtOTUtNy03MC5mcmVlLnBpbmdneS5uZXRcL2FkbWluXC93YXRlcmluZy1jb250cm9sIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5wYWdlcy53YXRlcmluZy1jb250cm9sIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMmExMjc2ZDc3NjU3ZDEzZTkwNjI2Y2RkNWE5YmQyNjI5YmQ2MzU0ZGI4MmJjZjY0MWNhZjJhZGIzZTQ0MTFiMyJ9', 1796908269),
('8FcPIpOm04c5fUdMSekTSeu9tpxIgmld1C5otbV0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKQkNTM1NoNWZ0Y0hmWHFzcmtIQVR5aWlCQmNoWmpoNmxYakZnR1dsIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiNmdhRGE4RjhGOEtYS1F0R1dSZEo2RVJzdzEweHRRN3BKa2dpMExORiJ9fSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMmExMjc2ZDc3NjU3ZDEzZTkwNjI2Y2RkNWE5YmQyNjI5YmQ2MzU0ZGI4MmJjZjY0MWNhZjJhZGIzZTQ0MTFiMyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9nYXJkZW4tbW9uaXRvci50ZXN0XC9hZG1pbiIsInJvdXRlIjoiZmlsYW1lbnQuYWRtaW4ucGFnZXMuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796903328),
('CK6AxvmRJ3aO0U6BeFe9P13ncxly3RKA5vRtxiky', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJhSE1iWGhSWGJzMFNGZHMycjQyR2c2MWNRUkFsZG1QcVREcmRzQ3BxIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiOWE4MGZlODQyNzk2YjFiNzhlNjVjZDExNDg5NWI4NTg2OWE0MTEzZTgyZWNmNzYzMTE5ZDE5ZjJmOGQwM2EwYSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2QwYzBhNWFiOWRjNzg0LmFwcC5saHIubGlmZVwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5hdXRoLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvZDBjMGE1YWI5ZGM3ODQuYXBwLmxoci5saWZlXC9hZG1pbiJ9fQ==', 1796905982),
('fTvp5DE2R5mvmY9XdkdaEbQEHtpCiTg1mNsRxVCZ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJLZ1l6V1Z5UmhlRVlvOHNuZmFiVU1RbzJIWU5HNXlPbEJKR2lqRXpUIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiNjBlYzdmM2M5YWI3Mjg4NTNmOTgxNjUyNTcxNWFlM2ZmZmFjM2RlMzBmZjQwNmVmNzQ2YzE5ZmE4ZWZmMTA5ZCJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2dhcmRlbi1tb25pdG9yLnRlc3QiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796903315),
('Lg17C6c2pZzbVTj2ex58rGDWyHq6oTJmAs59LQrS', 1, '103.95.7.70', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiI0Vkg3UENRRHVKazFmdUtIWXdhTVA3QzdocExKYkszYzVFSHNCdUMzIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiRk91NjAxZnVEaDZZZlRDYmRvWlFIbVpHaWM3NUI3Tk9DMzlic2VFWCJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9lbmRzeS0xMDMtOTUtNy03MC5ydW4ucGluZ2d5LWZyZWUubGlua1wvYWRtaW4iLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnBhZ2VzLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjJhMTI3NmQ3NzY1N2QxM2U5MDYyNmNkZDVhOWJkMjYyOWJkNjM1NGRiODJiY2Y2NDFjYWYyYWRiM2U0NDExYjMifQ==', 1796908780),
('OTThnvkzSqq8e7r6LR0bQLbHPRthYPFqzPUP5sBi', NULL, '2404:a640:60:452:45c3:7f45:64e5:5c00', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJUSEh4WDlWdG9iV0dSeU1YMEtnaHp2eU1wS0FVUzQ5N24yZW9iV2VmIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiYjU0ZjhhNTQyOWRlYWJkNDQ4MWU5MTQ1NjZjZTYwNzQzNjBlOWU2ZTI4MWQxOWM1MzE0NTIwZDlkODY0ZWFkMSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93aHZtay0xMDMtOTUtNy03MC5mcmVlLnBpbmdneS5uZXQiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796908165),
('pwgqwpNcUVX0BMe5V8IDLChEbn7n0wpeSu6C3x8u', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJsOWxQdmxVVFBIaDJBa2wySnM3U1k5R0daY1NFZWdtVEtjUUpNalJqIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiYjNjNGNhODNmNzAyNTg4ZDQxZGE4YWM4OTc3NDc0N2MyNjFjZDkzMzE5MGIzMTdjNDNjN2UyYzQyNDVjN2YyOSJ9fSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvODUwMGE0NmYxNTAxYzUuYXBwLmxoci5saWZlXC9hZG1pbiJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvODUwMGE0NmYxNTAxYzUuYXBwLmxoci5saWZlXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLmF1dGgubG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796905155),
('QRn9hEIQyeg8inB59DhtgyxQUIXuMS9IaxM5KwtH', NULL, '103.95.7.70', 'WhatsApp/2.2647.101 W', 'eyJfdG9rZW4iOiI0Sm45a1V6ak5tNkNFUXh3TlBGOXBwem1VTmgwRmFCOWZKUWVTZ0tqIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiM2YzMzE1NjdiNzczNTkzNjgyOTliYmY5NTBiNWNlN2RmZWM1NjBjYzZjNDFlMmM3YWQ3MGI0YTNmNTdlYzlmYSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC93aHZtay0xMDMtOTUtNy03MC5mcmVlLnBpbmdneS5uZXQiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796908156),
('qtOXF0r8oCkLdDTbHSyUk0Hjs5ZUt74wwg0Sces1', NULL, '114.10.150.10', 'SuperhumanDesktop/1.0', 'eyJfdG9rZW4iOiJWOXNGZ21SQ2ZLZXU3eHlzendldE1rWEVhMXNKTlFaUW9jTEJPamVkIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiYjlkMTliZDQ0YzdhOTRiMmExYTYxMzdiNzJkNDY2YzlkNGJlM2M5ZWFjODM2Yjk1ZjA1ODRhNDUzNWRlZjk0MSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC90Y3lscC0xMTQtMTAtMTUwLTEwLmZyZWUucGluZ2d5Lm5ldCIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796906229),
('tqCb5mnuWWR7YN7ZuFhft82qygPmMJfaHso2h5e4', 1, '114.10.150.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJkVDQ5OUFpRklXNUZRaWRrVE82N1AzN2NLRFpVUW5KRU9kQjEyeXhZIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiWjdPSXBKeUNwOUE5UDdYRGwxT3JsOVNYZUV0VU41N2dTMVFQWGxKNyJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC90Y3lscC0xMTQtMTAtMTUwLTEwLmZyZWUucGluZ2d5Lm5ldFwvYWRtaW4iLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnBhZ2VzLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjJhMTI3NmQ3NzY1N2QxM2U5MDYyNmNkZDVhOWJkMjYyOWJkNjM1NGRiODJiY2Y2NDFjYWYyYWRiM2U0NDExYjMifQ==', 1796906488),
('uXVe5hEptfNJ1R72mGDwiVYCEZlQe4bM4wMAYySS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJGQVpzMmFpN01QSk91ekxPRmc5Rlp2MWpWYlpOV3poQndQeEhtR2o3IiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiNzYyZmM0YjIyYjdhYmE2MmExZmY1OTQzYWE3YTVkMWI0MWM0MzlmYmEzMTAxNzRjZDhhODM2MTVkNjRmMTRhNiJ9fSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvZ2FyZGVuLW1vbml0b3IudGVzdFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5hdXRoLmxvZ2luIn19', 1796905218),
('WhjRFQM44Um7avNT8OlqQOLZ1atEokt65YXHpsgE', NULL, '103.95.7.70', 'WhatsApp/2.2647.101 W', 'eyJfdG9rZW4iOiI5SWFDMzZKNDJjcDdGV2RZMDJlYkxmakxsNWJqNkZSSmh4SjJ4NWU4IiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiM2Q1MDhlYjA3MDQyZTgwNDI3NTU2ZTZjYzRlMTM3YTlhOWJlMDM3ZjMyYzRmMjI0YzZhNDNiNjgwNmQxMjdmMyJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9lbmRzeS0xMDMtOTUtNy03MC5ydW4ucGluZ2d5LWZyZWUubGluayIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796908498);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$NbBW7JYx1lY1l9bgFSVU7Oa6YwR9CkYMJYKmRe1wKY7k7lynhaPYm', 'I1Jv23Sxk5tiqqiCh0dvCS3CPtryAkk4jKp7lscMyzVnx2ANKTOi0TyrfFIO', '2026-11-23 07:30:10', '2026-11-23 07:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `watering_settings`
--

CREATE TABLE `watering_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `crop_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chili / Houseplants',
  `watering_interval_hours` int UNSIGNED NOT NULL DEFAULT '12',
  `min_humidity_threshold` tinyint UNSIGNED NOT NULL DEFAULT '45',
  `max_humidity_threshold` tinyint UNSIGNED NOT NULL DEFAULT '70',
  `pump_duration_seconds` int UNSIGNED NOT NULL DEFAULT '15',
  `auto_mode` tinyint(1) NOT NULL DEFAULT '1',
  `last_watered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `watering_settings`
--

INSERT INTO `watering_settings` (`id`, `crop_name`, `watering_interval_hours`, `min_humidity_threshold`, `max_humidity_threshold`, `pump_duration_seconds`, `auto_mode`, `last_watered_at`, `created_at`, `updated_at`) VALUES
(1, 'kebun mas zhufar', 12, 45, 70, 15, 0, '2026-12-04 05:03:55', '2026-11-23 07:29:49', '2026-12-04 06:22:47'),
(2, 'kebun bang roy', 12, 45, 70, 15, 1, '2026-12-04 05:44:00', '2026-12-04 05:35:08', '2026-12-04 05:54:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `humidity_logs`
--
ALTER TABLE `humidity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `watering_settings`
--
ALTER TABLE `watering_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `humidity_logs`
--
ALTER TABLE `humidity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `watering_settings`
--
ALTER TABLE `watering_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
