-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 11:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `edufun_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `content` text DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `category`, `summary`, `content`, `author_id`, `date`, `created_at`, `updated_at`) VALUES
(1, 'Hic et quam in rerum esse.', 'Network Security', 'Ut tenetur reiciendis quam non et. Enim eos ut vitae et.', 'Expedita labore facere voluptas accusantium eum odio temporibus libero. Quibusdam natus ea ea et voluptates laborum. Officiis qui dolores consequuntur beatae et illum et. Dolore consectetur et quibusdam fuga est quam.', 1, '1978-01-21', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(2, 'Et facilis ratione.', 'Data Science', 'Provident ipsum rerum natus et qui. In in libero eos. Fuga quas facere id quis et.', 'Non quasi nihil veritatis magni. Eum odio est qui expedita deleniti qui magni. Est quibusdam ea et explicabo omnis quia. Explicabo exercitationem non vero omnis enim rerum.', 1, '1983-05-01', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(3, 'Repellendus maiores voluptas et quo voluptatem.', 'Network Security', 'Consectetur nesciunt totam necessitatibus laborum. Vel corrupti laboriosam occaecati iure architecto quisquam.', 'Optio esse qui ducimus quaerat tempore blanditiis. Consequatur tenetur et aliquam cupiditate. Ut cumque non esse. Qui nemo sunt laborum accusamus tempora vel quisquam. Odit ducimus magnam aspernatur voluptas. Iste praesentium quo harum cupiditate dolores dolores. Similique velit odit et mollitia nihil.', 1, '2016-04-03', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(4, 'Repudiandae rerum quia.', 'Data Science', 'Et eos ex perspiciatis. Corrupti amet saepe et tempora culpa. Et ullam voluptas vero voluptas error repellat.', 'Quasi nisi quia dolorem optio. Soluta id quas repellendus qui maiores enim. Ut repellat sunt ducimus consequatur. Fugit deserunt sit id nulla. Hic in eum nihil consequatur possimus ea est.', 2, '1996-03-28', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(5, 'Aut ut eaque et laudantium.', 'Data Science', 'Libero suscipit aut ipsam. Optio rem molestiae dignissimos cum assumenda. Voluptas optio ipsum corrupti deleniti itaque quo ea.', 'Labore quo exercitationem animi est rerum odit porro. Cupiditate placeat fuga debitis soluta. Aperiam dolorum magni molestias impedit deserunt velit. Totam sint ducimus eum a deleniti sit ut. Et officiis quod dignissimos quia ducimus. Veritatis sit et dicta deserunt praesentium quasi nemo iste. Ea a reiciendis qui ut aut ut.', 1, '1990-02-08', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(6, 'Ea voluptatem sapiente voluptates.', 'Network Security', 'Adipisci reprehenderit et et qui odit eos. Expedita in eveniet fugit est.', 'Blanditiis qui ut rerum est quo iure. Temporibus quia in in ad est porro aut. Id eaque corporis dolorum non adipisci voluptas ratione. Quos dolores est enim ipsa facilis. Accusamus quos enim itaque enim quo. Optio suscipit ea voluptatum architecto non sed neque.', 1, '1980-06-07', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(7, 'Voluptate in fugiat et nihil.', 'Network Security', 'Voluptas omnis qui aliquid consequuntur. Aut voluptatem qui facilis non velit qui explicabo. Nihil aut atque sit praesentium qui modi.', 'Vel possimus eius voluptas quo. Voluptatum unde a non animi velit. Voluptates cum et aut odit rem maiores et. Eos praesentium quia deserunt ut dicta. Quo quia blanditiis veritatis et.', 2, '2002-12-23', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(8, 'Est dolorem eos et omnis consectetur.', 'Network Security', 'Voluptatem totam voluptates ipsum voluptatem quam eos. Labore error omnis qui at est adipisci.', 'Consectetur tenetur similique quae perspiciatis excepturi placeat dolores. Voluptatum est sed itaque est exercitationem. Dignissimos itaque in magnam quis minima. Sequi sunt error iure deserunt dolorum harum sit sapiente. Neque inventore tenetur cumque velit et odio sit.', 1, '1980-12-21', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(9, 'Neque voluptatum sit necessitatibus.', 'Network Security', 'Qui minima veniam voluptatem molestiae. Animi dolor quos debitis. Qui veniam voluptas consequatur cum sed placeat commodi.', 'Aliquid velit omnis excepturi similique totam itaque velit. Ipsa non dolores hic quae quasi harum. Velit aut deserunt dicta. Atque corrupti assumenda dicta maxime officiis nobis rerum fugiat.', 2, '1983-08-11', '2025-11-08 10:28:15', '2025-11-08 10:28:15'),
(10, 'Dolor labore voluptas eius.', 'Data Science', 'Eveniet perferendis explicabo est ab. Velit quaerat neque nam aut rerum quidem quia.', 'Voluptatem dolores sunt esse esse. Explicabo odio aut quo quam autem. Dolor excepturi et voluptatem ratione asperiores. Nobis sed quas dolor et et iste. Nostrum distinctio cum eum suscipit.', 1, '1991-02-23', '2025-11-08 10:28:15', '2025-11-08 10:28:15');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `bio`, `created_at`, `updated_at`) VALUES
(1, 'Stevanny Pricilla', 'Mahasiswa Software Engineering yang suka belajar Data Science dan menulis artikel edukatif.', NULL, NULL),
(2, 'Jayden L.', 'Network Security enthusiast yang fokus pada enkripsi dan keamanan sistem informasi.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_07_141419_create_authors_table', 1),
(5, '2025_11_07_141420_create_articles_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('jAenHoioh7J8hxKX3034kWU2BkgbxMr1a7Y3FuLq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUNRWlFTT0RvNlFPRmtQbVg0cENJWWVBRkk2VDViTjBvTXFjT1NkbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1762684640);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articles_author_id_foreign` (`author_id`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
