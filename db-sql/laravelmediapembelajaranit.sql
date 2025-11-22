-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 26, 2025 at 11:57 AM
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
-- Database: `laravelmediapembelajaranit`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', '$2y$10$4JlojNdO2eNNyaw/WzOtpemeH/G9n/ZdEjKTXoDS07UpPpSgzZ5Ou', '2025-05-15 23:55:35', '2025-05-15 23:55:35');

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` text NOT NULL,
  `pembahasan` text DEFAULT NULL,
  `option` varchar(1) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `question_id`, `answer_text`, `pembahasan`, `option`, `is_correct`, `created_at`, `updated_at`) VALUES
(89, 24, 'Menghubungkan jaringan ke internet', NULL, 'A', 0, '2025-07-25 19:50:39', '2025-07-25 19:50:39'),
(90, 24, 'Mengelola alamat IP', NULL, 'B', 0, '2025-07-25 19:50:39', '2025-07-25 19:50:39'),
(91, 24, 'Menghubungkan perangkat dalam jaringan lokal', NULL, 'C', 1, '2025-07-25 19:50:39', '2025-07-25 19:50:39'),
(92, 24, 'Mengubah sinyal digital menjadi analog', NULL, 'D', 0, '2025-07-25 19:50:39', '2025-07-25 19:50:39'),
(93, 25, 'Star', NULL, 'A', 0, '2025-07-25 19:51:45', '2025-07-25 19:51:45'),
(94, 25, 'Ring', NULL, 'B', 0, '2025-07-25 19:51:45', '2025-07-25 19:51:45'),
(95, 25, 'Mesh', NULL, 'C', 0, '2025-07-25 19:51:45', '2025-07-25 19:51:45'),
(96, 25, 'Bus', NULL, 'D', 1, '2025-07-25 19:51:45', '2025-07-25 19:51:45'),
(97, 26, 'HTTP', NULL, 'A', 0, '2025-07-25 19:52:25', '2025-07-25 19:52:25'),
(98, 26, 'FTP', NULL, 'B', 1, '2025-07-25 19:52:25', '2025-07-25 19:52:25'),
(99, 26, 'SMTP', NULL, 'C', 0, '2025-07-25 19:52:25', '2025-07-25 19:52:25'),
(100, 26, 'DHCP', NULL, 'D', 0, '2025-07-25 19:52:25', '2025-07-25 19:52:25'),
(101, 27, 'Integer', NULL, 'A', 0, '2025-07-25 19:53:36', '2025-07-25 19:53:36'),
(102, 27, 'Float', NULL, 'B', 0, '2025-07-25 19:53:36', '2025-07-25 19:53:36'),
(103, 27, 'Boolean', NULL, 'C', 1, '2025-07-25 19:53:37', '2025-07-25 19:53:37'),
(104, 27, 'String', NULL, 'D', 0, '2025-07-25 19:53:37', '2025-07-25 19:53:37'),
(105, 28, 'while', NULL, 'A', 0, '2025-07-25 19:54:29', '2025-07-25 19:54:29'),
(106, 28, 'do-while', NULL, 'B', 0, '2025-07-25 19:54:29', '2025-07-25 19:54:29'),
(107, 28, 'for', NULL, 'C', 1, '2025-07-25 19:54:29', '2025-07-25 19:54:29'),
(108, 28, 'if', NULL, 'D', 0, '2025-07-25 19:54:29', '2025-07-25 19:54:29'),
(109, 29, '||', NULL, 'A', 0, '2025-07-25 19:55:04', '2025-07-25 19:55:11'),
(110, 29, '&&', NULL, 'B', 1, '2025-07-25 19:55:05', '2025-07-25 19:55:12'),
(111, 29, '!', NULL, 'C', 0, '2025-07-25 19:55:05', '2025-07-25 19:55:12'),
(112, 29, '==', NULL, 'D', 0, '2025-07-25 19:55:05', '2025-07-25 19:55:12');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `idberita` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` text NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`idberita`, `judul`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(2, 'Info Kepadatan Lalin di Tol Arah Jakarta Pagi Ini', '<p>Kepadatan lalin juga terjadi di titik lainnya di Tol Janger pagi ini, yaitu di Kunciran-Karang Tengah, Kembangan-Kebon Jeruk. Hal itu akibat kepadatan volume lalin.<br />\r\nSelain itu, lalu lintas mengalami kepadatan di Tol Japek pagi ini, tepatnya di Halim arah Cawang. Kemudian kepadatan lalin juga terjadi di Tol JORR E pagi ini, hal itu akibat adanya penanganan kecelakaan truk di Bintara arah TMII.<br />\r\n<br />\r\n&quot;Bintara Km 49 arah TMII padat, ada penanganan kecelakaan kendaraan truk Fuso di lajur 1-bahu luar/kiri,&quot; katanya.<br />\r\nSementara itu, lalu lintas di Tol JORR W2S juga mengalami kepadatan ke arah Jakarta. Salah satunya terjadi di Bintaro arah Ulujami.<br />\r\n<br />\r\n&quot;Bintaro Km 03 - Km 02 arah Ulujami padat, kepadatan volume lalin,&quot; katanya.<br />\r\n&nbsp;</p>', '1752900862_b2.jpg', '2025-07-19 04:04:10', '2025-07-19 04:54:22'),
(3, 'Batas Kecepatan Kendaraan Berdasarkan Jenis Jalan, Cek di Sini!', '<p>Batas Kecepatan Kendaraan<br />\r\nBatas kecepatan adalah aturan maksimal atau minimal kecepatan kendaraan saat melintas di suatu jenis jalan. Berdasarkan data dari NTMC Korlantas Polri, berikut batas kecepatan kendaraan tergantung jenis jalan.<br />\r\n<br />\r\nAturan Kendaraan Prioritas di Jalan Raya<br />\r\nJika suatu waktu di jalan raya terdapat beberapa kendaraan prioritas yang datang bersamaan, maka wajib mendahulukan kendaraan sesuai urutan yang telah disebutkan. Para pengguna jalan raya harus bisa memahami aturan tersebut agar mendahulukan atau memberikan prioritas bagi tujuh jenis kendaraan tersebut.<br />\r\n<br />\r\nAturan Kendaraan Prioritas di Jalan Raya<br />\r\nJika suatu waktu di jalan raya terdapat beberapa kendaraan prioritas yang datang bersamaan, maka wajib mendahulukan kendaraan sesuai urutan yang telah disebutkan. Para pengguna jalan raya harus bisa memahami aturan tersebut agar mendahulukan atau memberikan prioritas bagi tujuh jenis kendaraan tersebut.<br />\r\n&nbsp;</p>', '1752900639_bq.jpeg', '2025-07-19 04:04:15', '2025-07-19 04:50:40'),
(4, 'Info Kepadatan di Tol Arah Jakarta: Exit Tol UKI, Kembangan-Kedoya', '<p>&quot;Tol Jagorawi TMII KM 05 - Kali Cipinang KM 03 padat, kepadatan di akses keluar UKI/KODAM. Cililitan KM 02 - Cawang KM 00 padat, kepadatan volume lalin arah Tebet,&quot; demikian dikutip dari akun X Jasa Marga, @PTJasamarga, Rabu (16/7/2025).<br />\r\n<br />\r\nSelain itu kepadatan lalin juga terjadi di Tol Japek arah Jakarta pagi ini. Kepadatan tersebut akibat adanya penanganan kecelakaan.<br />\r\n<br />\r\nSementara itu lalu lintas ke di Tol Japek arah Cikampek juga mengalami kepadatan, salah satunya di Bekasi Timur KM 15 - KM 17 arah Cikampek. Kepadatan tersebut akibat tingginya volume lalin yang melintas.<br />\r\n&quot;Cibatu KM 34 - KM 35+355 arah Cikampek, ada pekerjaan perbaikan jalan (Rekonstruksi Rigid) di lajur 1-2/kiri-tengah,&quot; katanya.<br />\r\n<br />\r\nLalu lintas di Tol Janger juga mengalami kepadatan pagi ini, salah satunya di Tol Janger. Hal itu akibat tingginya volume lalin yang melintas.<br />\r\n<br />\r\n&quot;Tol Janger Kunciran KM 14 - Karang Tengah KM 10 padat, kepadatan volume lalin. Kembangan KM 07 - Kedoya KM 04 padat, kepadatan volume lalin,&quot; tulis Jasa Marga.<br />\r\n&nbsp;</p>', '1752900932_b3.jpg', '2025-07-19 04:55:34', '2025-07-19 04:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idsubbab` bigint(20) UNSIGNED DEFAULT NULL,
  `iduser` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `idsubbab`, `iduser`, `judul`, `deskripsi`, `thumbnail`, `document`, `created_at`, `updated_at`, `status`) VALUES
(7, 1, 0, 'Pengantar Algoritma dan Pemrograman', '<p>Pengantar Algoritma dan Pemrograman</p>', 'thumbnails/3FxKpoLGd3MZuuWTtt1QLwEELPIJJZ2zeC7XifHM.jpg', 'documents/uxxCqNYkAt4w5RStKT6uc0HHZFdFpyVvgzVsnvtQ.pdf', '2025-07-25 19:43:56', '2025-07-25 19:43:56', 'Diterima'),
(8, 1, 0, 'Logika Algoritma', '<p>Logika Algoritma</p>', 'thumbnails/kqKJFUhCtwO1xB1maeu9Hk5A5KYJwcbFLQyBFpVY.jpg', 'documents/kmlyS4Y2c3Z6hMuWqOrMI1ZAtwDkU3behElL4cPT.pdf', '2025-07-25 19:44:48', '2025-07-25 19:44:48', 'Diterima'),
(9, 1, 0, 'Konsep Dasar Algoritma dan Pemrograman', '<p>Konsep Dasar Algoritma dan Pemrograman</p>', 'thumbnails/2PgcxF0IFiEA2eg8Fl6M4hF300KmDXfrI3snMiVU.png', 'documents/W23wBLeoNyhAvkLmf4RnuWV87hx2bvqkNFEmy4k5.pdf', '2025-07-25 19:46:08', '2025-07-25 19:46:08', 'Diterima');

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
-- Table structure for table `forum`
--

CREATE TABLE `forum` (
  `idforum` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forum`
--

INSERT INTO `forum` (`idforum`, `iduser`, `judul`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(3, 10, 'Belajar ReactJs', 'ini forum khusus untuk membahas tentang react js', '1753523729_download.png', '2025-07-26 09:55:29', '2025-07-26 09:55:29');

-- --------------------------------------------------------

--
-- Table structure for table `forumcomment`
--

CREATE TABLE `forumcomment` (
  `forumcomment` int(11) NOT NULL,
  `idforum` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `comment` text NOT NULL,
  `file` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forumcomment`
--

INSERT INTO `forumcomment` (`forumcomment`, `idforum`, `iduser`, `comment`, `file`, `created_at`, `updated_at`) VALUES
(5, 3, 10, 'gimana ya cara install react router', NULL, '2025-07-26 09:55:55', '2025-07-26 09:55:55');

-- --------------------------------------------------------

--
-- Table structure for table `forumlike`
--

CREATE TABLE `forumlike` (
  `idforumlike` int(11) NOT NULL,
  `idforum` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forumlike`
--

INSERT INTO `forumlike` (`idforumlike`, `idforum`, `iduser`, `created_at`, `updated_at`) VALUES
(4, 3, 10, '2025-07-26 09:55:36', '2025-07-26 09:55:36');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_18_023905_create_frameworks_table', 1),
(6, '2025_04_18_152953_add_role_to_users_table', 1),
(7, '2025_04_25_162002_create_admins_table', 1),
(8, '2025_04_25_165018_create_artikels_table', 1),
(9, '2025_04_25_165202_create_gambars_table', 1),
(10, '2025_04_25_165341_create_courses_table', 1),
(11, '2025_04_25_165359_create_feedback_table', 1),
(12, '2025_04_25_165414_create_postingan_users_table', 1),
(13, '2025_05_01_131650_add_google_id_to_users_table', 1),
(14, '2025_05_02_172427_add_slug_and_gambar_to_artikels_table', 1),
(15, '2025_06_01_000001_create_quizzes_table', 2),
(16, '2025_06_01_000002_create_questions_table', 2),
(17, '2025_06_01_000003_create_answers_table', 2),
(18, '2025_06_01_000004_create_user_answers_table', 2),
(19, '2025_06_01_000005_create_quiz_attempts_table', 2),
(20, '2025_06_01_000006_add_correct_incorrect_counts_to_quiz_attempts', 2),
(21, '2025_06_02_000001_add_date_to_quizzes_table', 3),
(22, '2025_06_02_000002_add_option_to_answers_table', 4),
(23, '2025_06_03_000001_add_pembahasan_to_quizzes_table', 5),
(24, '2025_06_03_000002_add_pembahasan_to_questions_table', 6),
(25, '2025_06_03_000003_add_pembahasan_to_answers_table', 6),
(26, '2025_06_10_000000_create_subbabs_table', 7),
(27, '2025_06_10_000001_add_idsubbab_to_courses_table', 8),
(28, '2025_06_10_000002_add_document_to_courses_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `pembahasan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `pembahasan`, `created_at`, `updated_at`) VALUES
(24, 9, 'Apa fungsi utama dari switch dalam jaringan komputer?', '<p>Switch berfungsi untuk menghubungkan banyak perangkat dalam jaringan lokal (LAN) dan mengirimkan data ke perangkat tujuan dengan efisien.</p>', '2025-07-25 19:50:38', '2025-07-25 19:50:38'),
(25, 9, 'Topologi jaringan yang menggunakan kabel tunggal sebagai media komunikasi disebut:', '<p>Topologi Bus menggunakan satu kabel utama yang menjadi jalur data bagi semua perangkat.</p>', '2025-07-25 19:51:43', '2025-07-25 19:51:43'),
(26, 9, 'Protokol yang digunakan untuk mentransfer file antar komputer melalui jaringan adalah:', '<p>FTP (File Transfer Protocol) digunakan secara khusus untuk mentransfer file antar perangkat dalam jaringan.</p>', '2025-07-25 19:52:25', '2025-07-25 19:52:25'),
(27, 10, 'Apa tipe data yang tepat untuk menyimpan nilai benar atau salah?', '<p>Boolean menyimpan dua nilai logika: <code>true</code> dan <code>false</code>.</p>', '2025-07-25 19:53:36', '2025-07-25 19:53:36'),
(28, 10, 'Perulangan yang digunakan ketika jumlah pengulangan sudah diketahui adalah:', '<p>Perulangan <code>for</code> digunakan ketika jumlah iterasi sudah diketahui di awal.</p>', '2025-07-25 19:54:29', '2025-07-25 19:54:29'),
(29, 10, 'Manakah operator logika yang berarti \"dan\"?', '<p><code>&amp;&amp;</code> adalah operator logika AND yang menghasilkan true jika kedua operand-nya bernilai true.</p>', '2025-07-25 19:55:04', '2025-07-25 19:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `pembahasan` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `pembahasan`, `date`, `created_at`, `updated_at`) VALUES
(9, 'Dasar-Dasar Jaringan Komputer', '<p>Kuis ini menguji pemahaman dasar tentang jaringan komputer, termasuk perangkat, topologi, dan protokol.</p>', NULL, '2025-07-26', '2025-07-25 19:47:14', '2025-07-25 19:49:45'),
(10, 'Pengantar Pemrograman', '<p>Kuis ini menguji pengetahuan dasar tentang logika dan struktur pemrograman.</p>', NULL, '2025-07-26', '2025-07-25 19:52:46', '2025-07-25 19:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `correct_answers_count` int(11) NOT NULL DEFAULT 0,
  `incorrect_answers_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subbabs`
--

CREATE TABLE `subbabs` (
  `idsubbab` bigint(20) UNSIGNED NOT NULL,
  `namasubbab` varchar(255) NOT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subbabs`
--

INSERT INTO `subbabs` (`idsubbab`, `namasubbab`, `course_id`, `created_at`, `updated_at`) VALUES
(1, 'IT', NULL, '2025-05-29 00:51:07', '2025-07-26 02:53:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `google_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(10, 'Fahrul Adib', 'fahruladib9@gmail.com', NULL, NULL, '$2y$10$DfcuL98qJRBDImQ7tkMsJe6grmhprfsiQ/.8//smBozZ.bn1jmD5y', NULL, '2025-07-18 20:31:05', '2025-07-18 21:44:38', 'user'),
(11, 'Sudendev', 'sudendev@gmail.com', NULL, NULL, '$2y$10$DfcuL98qJRBDImQ7tkMsJe6grmhprfsiQ/.8//smBozZ.bn1jmD5y', NULL, '2025-07-18 20:31:05', '2025-07-18 21:44:38', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_answers`
--

CREATE TABLE `user_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_answers`
--

INSERT INTO `user_answers` (`id`, `user_id`, `question_id`, `answer_id`, `created_at`, `updated_at`) VALUES
(9, 10, 27, 101, '2025-07-26 02:54:54', '2025-07-26 02:54:54'),
(10, 10, 28, 106, '2025-07-26 02:54:54', '2025-07-26 02:54:54'),
(11, 10, 29, 109, '2025-07-26 02:54:54', '2025-07-26 02:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `idvideo` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `video` text NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`idvideo`, `judul`, `deskripsi`, `video`, `created_at`, `updated_at`) VALUES
(5, 'Pengenalan IT', '<p>Perngenalan IT</p>', '1753499097_PTI - Pengenalan Dunia IT.mp4', '2025-07-26 03:04:57', '2025-07-26 03:04:57'),
(6, '[Motion Grafis] Teknologi di Era Digital Berkembang Pesat', '<p>Teknologi di era digital</p>', '1753499160_[Motion Grafis] Teknologi di Era Digital Berkembang Pesat.mp4', '2025-07-26 03:06:02', '2025-07-26 03:06:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`idberita`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `courses_idsubbab_foreign` (`idsubbab`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `forum`
--
ALTER TABLE `forum`
  ADD PRIMARY KEY (`idforum`);

--
-- Indexes for table `forumcomment`
--
ALTER TABLE `forumcomment`
  ADD PRIMARY KEY (`forumcomment`);

--
-- Indexes for table `forumlike`
--
ALTER TABLE `forumlike`
  ADD PRIMARY KEY (`idforumlike`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_attempts_user_id_foreign` (`user_id`),
  ADD KEY `quiz_attempts_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `subbabs`
--
ALTER TABLE `subbabs`
  ADD PRIMARY KEY (`idsubbab`),
  ADD KEY `subbabs_course_id_foreign` (`course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_answers`
--
ALTER TABLE `user_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_answers_user_id_foreign` (`user_id`),
  ADD KEY `user_answers_question_id_foreign` (`question_id`),
  ADD KEY `user_answers_answer_id_foreign` (`answer_id`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`idvideo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `idberita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forum`
--
ALTER TABLE `forum`
  MODIFY `idforum` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `forumcomment`
--
ALTER TABLE `forumcomment`
  MODIFY `forumcomment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `forumlike`
--
ALTER TABLE `forumlike`
  MODIFY `idforumlike` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subbabs`
--
ALTER TABLE `subbabs`
  MODIFY `idsubbab` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_answers`
--
ALTER TABLE `user_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `idvideo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_idsubbab_foreign` FOREIGN KEY (`idsubbab`) REFERENCES `subbabs` (`idsubbab`) ON DELETE SET NULL;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `quiz_attempts_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subbabs`
--
ALTER TABLE `subbabs`
  ADD CONSTRAINT `subbabs_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_answers`
--
ALTER TABLE `user_answers`
  ADD CONSTRAINT `user_answers_answer_id_foreign` FOREIGN KEY (`answer_id`) REFERENCES `answers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
