-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 04:02 PM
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
-- Database: `db_si2_tup`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama`, `username`, `password`, `created_at`) VALUES
(1, 'Admin SI Reg 2', 'admin_si2', '$2y$10$96W8E6Na150YmDY3Ws7CCebvDdemLhWT8/FPE7mXAmCVjCEJWVd5m', '2026-12-14 12:43:25');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `keterangan`, `gambar`, `tanggal`) VALUES
(1, 'foto', 'foto studio pdh', '1797257826_DSC04359.jpg', '2026-12-08'),
(2, 'foto', 'foto studio pdh', '1797257844_DSC04360.jpg', '2026-12-08'),
(4, 'foto', 'foto studio pdh', '1797257906_DSC04416.jpg', '2026-12-08'),
(5, 'foto', 'foto studio pdh', '1797257927_DSC04434.jpg', '2026-12-08'),
(6, 'foto', 'foto studio pdh', '1797257954_DSC04467.jpg', '2026-12-08');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `mata_kuliah` varchar(150) NOT NULL,
  `ruangan` varchar(100) NOT NULL,
  `dosen` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `hari`, `jam_mulai`, `jam_selesai`, `mata_kuliah`, `ruangan`, `dosen`) VALUES
(1, 'Senin', '10:30:00', '10:30:00', 'Sistem Enterprise (SAP)', 'LabKom - Gd. DC Lt. 3', 'Pak Yoka'),
(2, 'Senin', '15:30:00', '16:30:00', 'Internalisasi Budaya dan Pembentukan Karakter', 'Ruang 204 - Gd. DC', 'Miss Tika'),
(3, 'Selasa', '09:30:00', '12:00:00', 'Analisis & Perancangan Sistem', 'Ruang R.304', 'Dosen Pengampu 3'),
(4, 'Rabu', '08:00:00', '10:30:00', 'Basis Data Lanjut', 'Lab DB - Gd. IoT Lt. 1', 'Dosen Pengampu 4'),
(5, 'Kamis', '10:30:00', '13:00:00', 'Manajemen Proses Bisnis', 'Ruang R.201', 'Dosen Pengampu 5'),
(6, 'Jumat', '08:00:00', '10:30:00', 'Interaksi Manusia & Komputer', 'Ruang R.105', 'Dosen Pengampu 6');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `isi_komentar` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`) VALUES
(1, 'Info Utama Kelas', 'Jangan lupa persiapkan laporan praktikum dan cek jadwal kuis minggu ini!', '2026-12-14');

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(30) NOT NULL,
  `kategori` enum('wali_dosen','ketua','anggota') NOT NULL DEFAULT 'anggota',
  `keterangan` varchar(100) DEFAULT '',
  `foto` varchar(255) DEFAULT NULL,
  `kata_kata` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`id`, `nama`, `nim`, `kategori`, `keterangan`, `foto`, `kata_kata`) VALUES
(1, 'Nama Wali Dosen, S.Kom., M.Kom.', 'NIP / NIDN Dosen', 'wali_dosen', 'Dosen Wali SI Reg 2', NULL, 'Terus belajar, berkolaborasi, dan jadilah lulusan Sistem Informasi yang berdampak.'),
(2, 'Nama Ketua Kelas', '109062600001', 'ketua', 'Ketua Kelas (Kosma)', NULL, 'Solid terus SI Reg 2! Satu angkatan, satu tujuan.'),
(3, 'Mahasiswa Anggota 01', '109062600002', 'anggota', 'Mahasiswa', NULL, NULL),
(4, 'Mahasiswa Anggota 02', '109062600003', 'anggota', 'Mahasiswa', NULL, NULL),
(5, 'Mahasiswa Anggota 03', '109062600004', 'anggota', 'Mahasiswa', NULL, NULL),
(6, 'Mahasiswa Anggota 04', '109062600005', 'anggota', 'Mahasiswa', NULL, NULL),
(7, 'Mahasiswa Anggota 05', '109062600006', 'anggota', 'Mahasiswa', NULL, NULL),
(8, 'Mahasiswa Anggota 06', '109062600007', 'anggota', 'Mahasiswa', NULL, NULL),
(9, 'Mahasiswa Anggota 07', '109062600008', 'anggota', 'Mahasiswa', NULL, NULL),
(10, 'Mahasiswa Anggota 08', '109062600009', 'anggota', 'Mahasiswa', NULL, NULL),
(11, 'Mahasiswa Anggota 09', '109062600010', 'anggota', 'Mahasiswa', NULL, NULL),
(12, 'Mahasiswa Anggota 10', '109062600011', 'anggota', 'Mahasiswa', NULL, NULL),
(13, 'Mahasiswa Anggota 11', '109062600012', 'anggota', 'Mahasiswa', NULL, NULL),
(14, 'Mahasiswa Anggota 12', '109062600013', 'anggota', 'Mahasiswa', NULL, NULL),
(15, 'Mahasiswa Anggota 13', '109062600014', 'anggota', 'Mahasiswa', NULL, NULL),
(16, 'Mahasiswa Anggota 14', '109062600015', 'anggota', 'Mahasiswa', NULL, NULL),
(17, 'Mahasiswa Anggota 15', '109062600016', 'anggota', 'Mahasiswa', NULL, NULL),
(18, 'Mahasiswa Anggota 16', '109062600017', 'anggota', 'Mahasiswa', NULL, NULL),
(19, 'Mahasiswa Anggota 17', '109062600018', 'anggota', 'Mahasiswa', NULL, NULL),
(20, 'Mahasiswa Anggota 18', '109062600019', 'anggota', 'Mahasiswa', NULL, NULL),
(21, 'Mahasiswa Anggota 19', '109062600020', 'anggota', 'Mahasiswa', NULL, NULL),
(22, 'Mahasiswa Anggota 20', '109062600021', 'anggota', 'Mahasiswa', NULL, NULL),
(23, 'Mahasiswa Anggota 21', '109062600022', 'anggota', 'Mahasiswa', NULL, NULL),
(24, 'Mahasiswa Anggota 22', '109062600023', 'anggota', 'Mahasiswa', NULL, NULL),
(25, 'Mahasiswa Anggota 23', '109062600024', 'anggota', 'Mahasiswa', NULL, NULL),
(26, 'Mahasiswa Anggota 24', '109062600025', 'anggota', 'Mahasiswa', NULL, NULL),
(27, 'Mahasiswa Anggota 25', '109062600026', 'anggota', 'Mahasiswa', NULL, NULL),
(28, 'Mahasiswa Anggota 26', '109062600027', 'anggota', 'Mahasiswa', NULL, NULL),
(29, 'Mahasiswa Anggota 27', '109062600028', 'anggota', 'Mahasiswa', NULL, NULL),
(30, 'Mahasiswa Anggota 28', '109062600029', 'anggota', 'Mahasiswa', NULL, NULL),
(31, 'Mahasiswa Anggota 29', '109062600030', 'anggota', 'Mahasiswa', NULL, NULL),
(32, 'Mahasiswa Anggota 30', '109062600031', 'anggota', 'Mahasiswa', NULL, NULL),
(33, 'Mahasiswa Anggota 31', '109062600032', 'anggota', 'Mahasiswa', NULL, NULL),
(34, 'Mahasiswa Anggota 32', '109062600033', 'anggota', 'Mahasiswa', NULL, NULL),
(35, 'Mahasiswa Anggota 33', '109062600034', 'anggota', 'Mahasiswa', NULL, NULL),
(36, 'Mahasiswa Anggota 34', '109062600035', 'anggota', 'Mahasiswa', NULL, NULL),
(37, 'Mahasiswa Anggota 35', '109062600036', 'anggota', 'Mahasiswa', NULL, NULL),
(39, 'lorem', '001', 'anggota', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `profil_kelas`
--

CREATE TABLE `profil_kelas` (
  `id` int(11) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `kampus` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `pengumuman` text NOT NULL,
  `instagram_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `profil_kelas`
--

INSERT INTO `profil_kelas` (`id`, `nama_kelas`, `kampus`, `deskripsi`, `pengumuman`, `instagram_url`) VALUES
(1, 'Sistem Informasi Reg 2 (SI-26)', 'Telkom University Purwokerto', 'Website resmi kelas Sistem Informasi Reguler 2 angkatan 2026 Telkom University Purwokerto. Ruang kolaborasi, informasi akademik, dan dokumentasi kebersamaan kelas.', 'Jangan lupa persiapkan laporan praktikum dan cek jadwal kuis minggu ini!', 'https://www.instagram.com/__si2_26?cnvx=eW90enRydGZ2OTBm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_kelas`
--
ALTER TABLE `profil_kelas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
