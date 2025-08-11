-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Agu 2025 pada 04.38
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id` bigint(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `authors` varchar(100) NOT NULL,
  `isbn` varchar(13) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id`, `title`, `description`, `authors`, `isbn`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Seporsi Mie Ayam Sebelum Mati', 'Menceritakan kisah Ale, seorang pria berusia 37 tahun yang menderita depresi dan ingin mengakhiri hidupnya. Sebelum melakukan itu, ia ingin makan seporsi mie ayam terakhirnya sebagai keputusan terakhir yang ia ambil atas kehendaknya sendiri. Novel ini tidak hanya menyuguhkan cerita tentang depresi, tetapi juga mengangkat isu kesehatan mental dan perjalanan hidup yang unik, serta pesan tentang makna hidup dari hal-hal sederhana.', 'Brian Khrisna', '9786020531328', '2025-08-09 06:07:18', '2025-08-09 06:07:18', NULL),
(2, 'Sisi Tergelap Surga', 'Menggambarkan sisi kelam kehidupan di kota Jakarta, yang seringkali tersembunyi di balik gemerlapnya. Novel ini bercerita tentang berbagai kisah kehidupan keras dan perjuangan orang-orang yang tinggal di kota tersebut, termasuk pemulung, pengamen, dan mereka yang bergelut di terminal. Novel ini juga menyoroti berbagai masalah sosial seperti kemiskinan, ketidakadilan, dan perjuangan hidup sehari-hari.', 'Brian Khrisna', '9786020674384', '2025-08-09 06:36:35', '2025-08-10 21:16:10', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `book_categories`
--

CREATE TABLE `book_categories` (
  `id` bigint(20) NOT NULL,
  `book_id` bigint(20) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `book_categories`
--

INSERT INTO `book_categories` (`id`, `book_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 5, '2025-08-09 06:07:18', '2025-08-09 06:07:18'),
(2, 1, 7, '2025-08-09 06:07:18', '2025-08-09 06:07:18'),
(3, 2, 5, '2025-08-09 06:36:35', '2025-08-09 06:36:35'),
(4, 2, 7, '2025-08-09 06:36:35', '2025-08-09 06:36:35'),
(5, 2, 8, '2025-08-09 08:33:44', '2025-08-09 08:33:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(4, 'Pendidikan', '2025-08-08 05:06:07', '2025-08-10 21:16:33', NULL),
(5, 'Drama China', '2025-08-08 05:06:43', '2025-08-08 05:07:10', NULL),
(6, 'Teknologi', '2025-08-08 05:11:07', '2025-08-08 05:11:14', '2025-08-08 05:11:14'),
(7, 'Novel', '2025-08-08 07:31:42', '2025-08-08 07:41:00', NULL),
(8, 'Cerita Rakyat', '2025-08-08 07:34:46', '2025-08-08 07:41:12', NULL),
(9, 'Sejarah', '2025-08-09 10:02:40', '2025-08-09 10:02:40', NULL),
(10, 'Biografi', '2025-08-09 10:04:56', '2025-08-09 10:21:44', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) NOT NULL,
  `book_id` bigint(20) NOT NULL,
  `librarian_id` bigint(20) NOT NULL,
  `member_id` bigint(20) NOT NULL,
  `loan_at` datetime NOT NULL,
  `due_date` datetime DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  `note` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `book_id`, `librarian_id`, `member_id`, `loan_at`, `due_date`, `returned_at`, `note`) VALUES
(1, 1, 1, 5, '2025-08-10 00:00:00', '2025-08-15 00:00:00', '2025-08-10 03:39:13', 'Jangan sampai hilang/rusak'),
(2, 2, 3, 6, '2025-08-10 00:00:00', '2025-08-11 00:00:00', '2025-08-10 04:09:07', 'Kerusakan/kehilangan menjadi tanggung jawab peminjam!'),
(3, 1, 1, 7, '2025-08-12 00:00:00', '2025-08-14 00:00:00', '2025-08-13 13:04:49', 'Kerusakan/kehilangan menjadi tanggung jawab peminjam!'),
(4, 2, 2, 5, '2025-08-13 00:00:00', '2025-08-15 00:00:00', NULL, 'Kerusakan/kehilangan menjadi tanggung jawab peminjam!');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `role` enum('librarian','member','admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Marwah Luthfiatun Nisa', 'marwah@gmail.com', '$2y$10$68wnO9lTYeeVz4OeRVrx4ukVze6CapAsxXn/T/ZycJ0G/yygEGHJW', '085758005628', 'Jalan Garuda Blok B8 No.6, Cikarang Barat', 'admin', '2025-08-08 02:45:01', '2025-08-10 06:24:41', NULL),
(2, 'Ika Aulia Putri', 'ika@gmail.com', '$2y$10$NgHPQPvzw12alfBtpxQkoec2mYggmDz9O2YbkRg7vEgznUc4nNJzi', '089526559515', 'Jalan Garuda Blok B8 No.6, Cikarang Barat', 'librarian', '2025-08-08 02:53:08', '2025-08-10 06:24:52', NULL),
(3, 'Shofa Ainurahmah', 'shofaa@gmail.com', '$2y$10$NOX0ydz8ucWH7bXEBNYe9eaeHyny5.et8lH5rleSug8g2I3i/vuTy', '085758005628', 'Jalan Swasembada Timur 24 No.31, Jakarta', 'librarian', '2025-08-08 03:02:39', '2025-08-08 03:02:39', NULL),
(4, 'Priti Ribia', 'priti@gmail.com', '$2y$10$Ps79n9v23Xls0dYB95gKb.6slXSfdZ2O4AUjP3WcvC4JReNz2r4I.', '087654321234', 'Jalan Swasembada Timur 24 No.31, Jakarta', 'admin', '2025-08-08 07:38:13', '2025-08-08 08:52:07', '2025-08-08 08:52:07'),
(5, 'Muhammad Irfan', 'irfn@gmail.com', '$2y$10$61wqCQgmB/G6HeR8aev8..L4Qfh7LQMIMTKntUNSkQ8G31aaN4Vku', '087623459876', 'Jalan Mawar Merah No.31, Jakarta', 'member', '2025-08-09 17:46:54', '2025-08-09 17:46:54', NULL),
(6, 'Rafa Wahida', 'rafa@gmail.com', '$2y$10$ejfDr9c78PhXItJGyZroE.mesfFdglf71LwoMfyieZLemu8kP3Ex2', '089512346789', 'Jalan Melati Putih No.3, Bekasi', 'member', '2025-08-09 20:49:55', '2025-08-09 20:49:55', NULL),
(7, 'Qonitah Fairuz', 'qonitah@gmail.com', '$2y$10$QSAuVaw/fgHAPYnXRUFDS.AeH27vyJo/7R1M0KlIgpK9zcO1h2DPW', '081234567890', 'Jalan Teratai Blok C8 No.1, Cikarang Barat', 'member', '2025-08-09 21:00:33', '2025-08-09 21:00:33', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `book_categories`
--
ALTER TABLE `book_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_book` (`book_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `librarian_id` (`librarian_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `book_categories`
--
ALTER TABLE `book_categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `book_categories`
--
ALTER TABLE `book_categories`
  ADD CONSTRAINT `fk_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ketidakleluasaan untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`librarian_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `loans_ibfk_3` FOREIGN KEY (`member_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
