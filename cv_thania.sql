-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 20, 2025 at 07:35 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cv_thania`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tentang_saya` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `email`, `telepon`, `alamat`, `tentang_saya`, `foto`, `github`, `linkedin`, `instagram`, `created_at`, `updated_at`) VALUES
(1, 'THANIA RIZKITA', 'thaniarizkita123@gmail.com', '+628989298565', 'JL Pemandian Cigunung, Desa Sukaresmi, Kabupaten Sukabumi', 'Mahasiswa aktif Program Studi Teknik Informatika di Universitas Muhammadiyah Sukabumi, memiliki minat besar dalam pengembangan teknologi informasi, pemrograman, dan sistem jaringan. Berpengalaman dalam organisasi kemahasiswaan dengan kemampuan komunikasi, kepemimpinan, dan manajemen kegiatan yang baik. Terbiasa bekerja dalam tim serta berorientasi pada hasil dan inovasi.', 'tn.jpg', 'https://github.com/thaniarizkita', 'https://linkedin.com/in/thaniarizkita', 'https://instagram.com/thaniaar_', '2025-11-19 18:26:42', '2025-11-19 18:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` bigint UNSIGNED NOT NULL,
  `biodata_id` bigint UNSIGNED NOT NULL,
  `nama_keahlian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` int NOT NULL DEFAULT '50',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `nama_keahlian`, `level`, `created_at`, `updated_at`) VALUES
(8, 1, 'PHP', 90, '2025-11-20 05:06:53', '2025-11-20 05:06:53'),
(9, 1, 'Laravel Framework', 85, '2025-11-20 05:06:53', '2025-11-20 05:06:53'),
(10, 1, 'MySQL Database', 75, '2025-11-20 05:06:53', '2025-11-20 05:06:53'),
(11, 1, 'UI/UX Design Basic', 80, '2025-11-20 05:06:53', '2025-11-20 05:06:53');

-- --------------------------------------------------------

--
-- Table structure for table `kontak_messages`
--

CREATE TABLE `kontak_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sudah_dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_11_19_170220_create_biodata_table', 1),
(3, '2025_11_19_170232_create_pendidikan_table', 1),
(4, '2025_11_19_170241_create_pengalaman_table', 1),
(5, '2025_11_19_170252_create_keahlian_table', 1),
(6, '2025_11_19_170300_create_portofolio_table', 1),
(7, '2025_11_19_170310_create_kontak_messages_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` bigint UNSIGNED NOT NULL,
  `biodata_id` bigint UNSIGNED NOT NULL,
  `institusi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_mulai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_selesai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'SMAN 4 KOTA SUKABUMI', 'Ilmu Pengetahuan alam', '2020', '2023', 'Dasar kuat dalam bidang sains seperti matematika, fisika, kimia, dan biologi.', '2025-11-19 18:27:19', '2025-11-19 18:27:19'),
(2, 1, 'UNIVERSITAS MUHAMMADIYAH SUKABUMI', 'Teknik Informatika', '2024', NULL, 'Fokus pada pengembangan perangkat lunak, analisis sistem, pemrograman, dan pemecahan masalah berbasis teknologi.', '2025-11-19 18:27:19', '2025-11-19 18:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` bigint UNSIGNED NOT NULL,
  `biodata_id` bigint UNSIGNED NOT NULL,
  `posisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `posisi`, `organisasi`, `tahun`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sekretaris Umum', 'Badan Eksekutif Mahasiswa F-Saintek', '2025 - 2026', 'Mengelola seluruh aktivitas administratif organisasi, mulai dari penyusunan surat, pencatatan notulen rapat, hingga pengarsipan dokumen penting.', '2025-11-19 18:27:52', '2025-11-19 18:27:52'),
(2, 1, 'Humas Eksternal', 'Himpunan Mahasiswa Teknik Informatika (HMIF)', '2024 - 2025', 'Membangun, menjaga, dan mengembangkan hubungan baik antara organisasi dan pihak luar.', '2025-11-19 18:27:52', '2025-11-19 18:27:52'),
(3, 1, 'Divisi Tata Tertib', 'Masa Orientasi Teknik Informatika (MOTIF)', '2024', 'Mengatur ketertiban peserta, memastikan seluruh rangkaian kegiatan berjalan sesuai aturan, serta berkoordinasi dengan panitia lain untuk menjaga kelancaran acara orientasi.', '2025-11-19 18:27:52', '2025-11-19 18:27:52'),
(4, 1, 'Sekretaris 1', 'Masfak Saintek', '2025', 'Menyusun, mengelola, dan mendokumentasikan seluruh kebutuhan administrasi kegiatan.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` bigint UNSIGNED NOT NULL,
  `biodata_id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `biodata_id`, `judul`, `deskripsi`, `gambar`, `link`, `created_at`, `updated_at`) VALUES
(1, 1, 'HMYHEALTNOTES', 'Aplikasi pencatatan kesehatan pribadi, dirancang untuk membantu pengguna memonitor kondisi kesehatan sehari-hari secara praktis dan terorganisir.', 'myh.png', 'https://github.com/thaniarizkita/MYHEALTNOTES', '2025-11-19 18:29:02', '2025-11-19 18:29:02'),
(2, 1, 'CV THAN', 'Platform personal saya, yang dirancang untuk menampilkan profil profesional secara modern, interaktif, dan mudah diakses.', 'cv.png', 'https://github.com/thaniarizkita/cv-than', '2025-11-19 18:29:02', '2025-11-19 18:29:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `keahlian_biodata_id_foreign` (`biodata_id`);

--
-- Indexes for table `kontak_messages`
--
ALTER TABLE `kontak_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pendidikan_biodata_id_foreign` (`biodata_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengalaman_biodata_id_foreign` (`biodata_id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `portofolio_biodata_id_foreign` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kontak_messages`
--
ALTER TABLE `kontak_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_biodata_id_foreign` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_biodata_id_foreign` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_biodata_id_foreign` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_biodata_id_foreign` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
