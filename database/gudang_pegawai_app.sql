-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Bulan Mei 2026 pada 13.19
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gudang_pegawai_app`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `pegawai_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status` enum('hadir','izin','sakit','alfa') NOT NULL DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `pegawai_id`, `tanggal`, `jam_masuk`, `jam_pulang`, `status`, `keterangan`, `created_at`) VALUES
(1, 1, '2026-05-16', '07:30:00', '15:21:33', 'hadir', NULL, '2026-05-16 03:58:03'),
(2, 2, '2026-05-16', '07:45:00', '11:17:37', 'hadir', NULL, '2026-05-16 03:58:03'),
(3, 3, '2026-05-16', NULL, NULL, 'izin', NULL, '2026-05-16 03:58:03'),
(4, 4, '2026-05-16', '07:10:00', '04:55:00', 'hadir', '', '2026-05-16 03:58:03'),
(5, 5, '2026-05-16', NULL, NULL, 'alfa', NULL, '2026-05-16 03:58:03'),
(6, 1, '2026-05-17', '07:30:00', '04:30:00', 'hadir', '', '2026-05-16 05:56:11'),
(9, 7, '2026-05-16', '15:17:28', NULL, 'hadir', NULL, '2026-05-16 08:17:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `satuan` varchar(30) NOT NULL DEFAULT 'pcs',
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `harga` decimal(15,2) DEFAULT 0.00,
  `lokasi_rak` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori_id`, `satuan`, `stok`, `stok_minimum`, `harga`, `lokasi_rak`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'BRG-001', 'Oli Mesin SAE 40', 3, 'liter', 150, 20, 45000.00, 'A1', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(2, 'BRG-002', 'Filter Udara Excavator', 2, 'pcs', 8, 10, 320000.00, 'B2', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(3, 'BRG-003', 'Helm Safety Proyek', 4, 'pcs', 25, 10, 85000.00, 'C1', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(4, 'BRG-004', 'Sepatu Safety', 4, 'pasang', 4, 5, 450000.00, 'C2', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(5, 'BRG-005', 'Baut M12x50', 2, 'lusin', 30, 10, 25000.00, 'B1', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(6, 'BRG-006', 'Grease Pelumas', 3, 'kg', 203, 5, 65000.00, 'A2', NULL, '2026-05-16 03:58:03', '2026-05-16 08:28:09'),
(7, 'BRG-007', 'Kunci Pas Set', 5, 'set', 12, 5, 275000.00, 'D1', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(8, 'BRG-008', 'Selang Hidrolik 1 inch', 2, 'meter', 45, 15, 125000.00, 'B3', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(9, 'BRG-009', 'Sarung Tangan Safety', 4, 'pasang', 2, 10, 35000.00, 'C3', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(10, 'BRG-010', 'Kabel Las 50mm', 5, 'meter', 80, 20, 95000.00, 'D2', NULL, '2026-05-16 03:58:03', '2026-05-16 03:58:03'),
(11, 'BRG-021', 'Excavator Komatsu', 1, 'Unit', 250, 5, 1500000000000.00, 'B2', 'Berhasil', '2026-05-16 08:40:19', '2026-05-16 08:40:30'),
(12, 'BRG-018', 'Kertas A4', 6, 'pcs', 145, 50, 150000.00, 'C6', '', '2026-05-25 12:47:42', '2026-05-25 12:49:00'),
(13, 'BRG-017', 'Printer Epson', 6, 'unit', 50, 25, 1500000.00, 'C1', '', '2026-05-25 12:48:37', '2026-05-25 12:48:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori_barang`
--

INSERT INTO `kategori_barang` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Alat Berat', 'Peralatan berat untuk konstruksi', '2026-05-16 03:58:03'),
(2, 'Spare Part', 'Suku cadang alat berat', '2026-05-16 03:58:03'),
(3, 'Consumable', 'Bahan habis pakai', '2026-05-16 03:58:03'),
(4, 'Safety', 'Peralatan keselamatan kerja', '2026-05-16 03:58:03'),
(5, 'Tools', 'Peralatan tangan dan mesin', '2026-05-16 03:58:03'),
(6, 'Barang Kantor', 'Peralatan Kantor', '2026-05-16 03:58:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `aksi` varchar(255) NOT NULL,
  `detail` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aksi`, `detail`, `ip_address`, `created_at`) VALUES
(1, NULL, 'Login Gagal', 'Username: bildan', '192.168.1.6', '2026-05-16 03:59:52'),
(2, NULL, 'Login Gagal', 'Username: bildan', '192.168.1.6', '2026-05-16 04:00:06'),
(3, NULL, 'Login Gagal', 'Username: kelompok2', '192.168.1.6', '2026-05-16 04:00:26'),
(4, NULL, 'Login Gagal', 'Username: admin', '192.168.1.6', '2026-05-16 04:01:16'),
(5, NULL, 'Login Gagal', 'Username: superadmin', '192.168.1.6', '2026-05-16 04:02:05'),
(6, NULL, 'Login Gagal', 'Username: superadmin', '192.168.1.6', '2026-05-16 04:05:33'),
(7, NULL, 'Login Gagal', 'Username: superadmin', '192.168.1.6', '2026-05-16 04:05:43'),
(8, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 04:10:41'),
(9, 1, 'Update Profil', 'Perubahan data profil', '192.168.1.6', '2026-05-16 04:14:09'),
(10, 1, 'Update Profil', 'Perubahan data profil', '192.168.1.6', '2026-05-16 04:14:33'),
(11, 1, 'Update Profil', 'Perubahan data profil', '192.168.1.6', '2026-05-16 04:14:56'),
(12, 1, 'Tambah User', 'kel2', '192.168.1.6', '2026-05-16 04:16:14'),
(13, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 04:16:20'),
(14, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 04:17:27'),
(15, 4, 'Update Profil', 'Perubahan data profil', '192.168.1.6', '2026-05-16 04:18:33'),
(16, 4, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 04:18:39'),
(17, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 04:19:22'),
(18, NULL, 'Login Gagal', 'Username: kelompok2', '192.168.1.6', '2026-05-16 05:36:44'),
(19, NULL, 'Login Gagal', 'Username: kelompok2', '192.168.1.6', '2026-05-16 05:36:53'),
(20, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 05:37:06'),
(21, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 05:54:00'),
(22, 1, 'Input Absensi Manual', 'Pegawai ID: 4, Tgl: 2026-05-16', '192.168.1.6', '2026-05-16 05:55:40'),
(23, 1, 'Input Absensi Manual', 'Pegawai ID: 1, Tgl: 2026-05-17', '192.168.1.6', '2026-05-16 05:56:11'),
(24, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 05:57:58'),
(25, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 05:59:05'),
(26, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 05:59:15'),
(27, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:13:07'),
(28, 4, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:13:41'),
(29, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:13:52'),
(30, 1, 'Tambah Pegawai', 'Udinpetot', '192.168.1.6', '2026-05-16 06:15:01'),
(31, 1, 'Tambah User', 'udin', '192.168.1.6', '2026-05-16 06:15:47'),
(32, 1, 'Tautkan User ke Pegawai', 'Pegawai ID: 6, User ID: 5', '192.168.1.6', '2026-05-16 06:16:00'),
(33, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:16:05'),
(34, 5, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:16:14'),
(35, 5, 'Absen Masuk', 'Jam: 13:16:20', '192.168.1.6', '2026-05-16 06:16:20'),
(36, 5, 'Absen Pulang', 'Jam: 13:16:50', '192.168.1.6', '2026-05-16 06:16:50'),
(37, 5, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:17:24'),
(38, 5, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:17:37'),
(39, 5, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:18:13'),
(40, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:18:24'),
(41, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:20:18'),
(42, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:20:30'),
(43, 1, 'Tambah Pegawai', 'Jarwotzy', '192.168.1.6', '2026-05-16 06:21:24'),
(44, 1, 'Tambah User', 'jarwo', '192.168.1.6', '2026-05-16 06:22:26'),
(45, 1, 'Tautkan User ke Pegawai', 'Pegawai ID: 7, User ID: 6', '192.168.1.6', '2026-05-16 06:26:47'),
(46, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:26:58'),
(47, 6, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:27:08'),
(48, 6, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:28:53'),
(49, 6, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:31:45'),
(50, 6, 'Absen Masuk', 'Jam: 13:33:35', '192.168.1.6', '2026-05-16 06:33:35'),
(51, 6, 'Absen Pulang', 'Jam: 13:33:50', '192.168.1.6', '2026-05-16 06:33:50'),
(52, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:34:56'),
(53, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 06:35:14'),
(54, NULL, 'Login Gagal', 'Username: udin', '192.168.1.6', '2026-05-16 06:35:22'),
(55, 5, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 06:35:33'),
(56, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 07:31:25'),
(57, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 07:33:03'),
(58, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 07:33:34'),
(59, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 07:44:34'),
(60, 6, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:15:51'),
(61, 6, 'Absen Masuk', 'Jam: 15:17:28', '192.168.1.6', '2026-05-16 08:17:28'),
(62, 6, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:18:05'),
(63, 2, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:19:13'),
(64, 2, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:19:57'),
(65, 3, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:21:25'),
(66, 3, 'Absen Pulang', 'Jam: 15:21:33', '192.168.1.6', '2026-05-16 08:21:33'),
(67, 3, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:21:53'),
(68, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:22:07'),
(69, 1, 'Edit User', 'admin', '192.168.1.6', '2026-05-16 08:22:38'),
(70, 1, 'Edit User', 'pegawai1', '192.168.1.6', '2026-05-16 08:22:55'),
(71, 1, 'Edit Pegawai', 'Ahmad Fauzi', '192.168.1.6', '2026-05-16 08:24:19'),
(72, 1, 'Edit Pegawai', 'Budi Santoso', '192.168.1.6', '2026-05-16 08:24:50'),
(73, 1, 'Edit Pegawai', 'Dewi Lestari', '192.168.1.6', '2026-05-16 08:26:05'),
(74, 1, 'Edit Pegawai', 'Jarwotzy', '192.168.1.6', '2026-05-16 08:26:30'),
(75, 1, 'Edit Pegawai', 'Rudi Hermawan', '192.168.1.6', '2026-05-16 08:27:03'),
(76, 1, 'Edit Pegawai', 'Siti Rahayu', '192.168.1.6', '2026-05-16 08:27:31'),
(77, 1, 'Transaksi Masuk', 'Kode: TRX-20260516523, Jumlah: 200', '192.168.1.6', '2026-05-16 08:28:09'),
(78, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:28:18'),
(79, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:34:33'),
(80, 1, 'Backup Database', 'Download backup SQL', '192.168.1.6', '2026-05-16 08:34:37'),
(81, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:35:05'),
(82, 4, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:38:10'),
(83, 4, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:38:27'),
(84, 1, 'Login', 'User berhasil login', '192.168.1.6', '2026-05-16 08:38:40'),
(85, 1, 'Tambah Barang', 'Excavator Komatsu', '192.168.1.6', '2026-05-16 08:40:19'),
(86, 1, 'Edit Barang', 'Excavator Komatsu', '192.168.1.6', '2026-05-16 08:40:30'),
(87, 1, 'Backup Database', 'Download backup SQL', '192.168.1.6', '2026-05-16 08:40:52'),
(88, 1, 'Logout', 'User keluar dari sistem', '192.168.1.6', '2026-05-16 08:40:56'),
(89, 1, 'Login', 'User berhasil login', '192.168.43.132', '2026-05-18 09:15:19'),
(90, 1, 'Update Profil', 'Perubahan data profil', '192.168.43.132', '2026-05-18 09:16:09'),
(91, 1, 'Logout', 'User keluar dari sistem', '192.168.43.132', '2026-05-18 09:16:43'),
(92, NULL, 'Login Gagal', 'Username: admin', '192.168.43.132', '2026-05-18 09:16:53'),
(93, NULL, 'Login Gagal', 'Username: admin', '192.168.43.132', '2026-05-18 09:17:02'),
(94, 1, 'Login', 'User berhasil login', '192.168.43.132', '2026-05-18 09:17:16'),
(95, 1, 'Reset Password', 'User ID: 2', '192.168.43.132', '2026-05-18 09:17:43'),
(96, 1, 'Reset Password', 'User ID: 3', '192.168.43.132', '2026-05-18 09:17:49'),
(97, 1, 'Reset Password', 'User ID: 6', '192.168.43.132', '2026-05-18 09:17:56'),
(98, 1, 'Reset Password', 'User ID: 4', '192.168.43.132', '2026-05-18 09:18:02'),
(99, 1, 'Reset Password', 'User ID: 5', '192.168.43.132', '2026-05-18 09:18:08'),
(100, 1, 'Logout', 'User keluar dari sistem', '192.168.43.132', '2026-05-18 09:18:15'),
(101, 2, 'Login', 'User berhasil login', '192.168.43.132', '2026-05-18 09:18:26'),
(102, 2, 'Logout', 'User keluar dari sistem', '192.168.43.132', '2026-05-18 09:18:59'),
(103, 1, 'Login', 'User berhasil login', '192.168.43.132', '2026-05-18 09:19:11'),
(104, 1, 'Logout', 'User keluar dari sistem', '192.168.43.132', '2026-05-18 09:19:31'),
(105, 4, 'Login', 'User berhasil login', '192.168.43.132', '2026-05-18 09:19:42'),
(106, 1, 'Login', 'User berhasil login', '192.168.1.5', '2026-05-25 12:17:32'),
(107, 1, 'Update Profil', 'Perubahan data profil', '192.168.1.5', '2026-05-25 12:19:15'),
(108, 1, 'Tambah User', 'kel2superadmin', '192.168.1.5', '2026-05-25 12:20:42'),
(109, 7, 'Login', 'User berhasil login', '192.168.1.5', '2026-05-25 12:44:29'),
(110, 7, 'Tambah Barang', 'Kertas A4', '192.168.1.5', '2026-05-25 12:47:42'),
(111, 7, 'Tambah Barang', 'Printer Epson', '192.168.1.5', '2026-05-25 12:48:37'),
(112, 7, 'Transaksi Keluar', 'Kode: TRX-20260525111, Jumlah: 10', '192.168.1.5', '2026-05-25 12:49:00'),
(113, 7, 'Tambah Pegawai', 'Kelompok 2', '192.168.1.5', '2026-05-25 12:51:19'),
(114, 7, 'Tautkan User ke Pegawai', 'Pegawai ID: 8, User ID: 7', '192.168.1.5', '2026-05-25 12:51:33'),
(115, 7, 'Logout', 'User keluar dari sistem', '192.168.1.5', '2026-05-25 12:52:17'),
(116, 7, 'Login', 'User berhasil login', '192.168.1.5', '2026-05-25 12:53:39'),
(117, 7, 'Login', 'User berhasil login', '192.168.1.5', '2026-05-25 12:54:36'),
(118, 7, 'Logout', 'User keluar dari sistem', '192.168.1.5', '2026-05-25 13:02:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `nip` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `departemen` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id`, `nip`, `nama`, `jabatan`, `departemen`, `no_telp`, `email`, `alamat`, `tanggal_masuk`, `status`, `user_id`, `created_at`) VALUES
(1, '202356785432', 'Budi Santoso', 'Operator Gudang', 'Logistik', '081234567890', 'budi@gmail.com', 'Jl. Raya anyar', '2022-01-15', 'aktif', 3, '2026-05-16 03:58:03'),
(2, '202202020202', 'Siti Rahayu', 'Staf Administrasi', 'Administrasi', '081234567891', 'sitihebat@gmail.com', 'Jl. Raya solo', '2022-03-01', 'aktif', 4, '2026-05-16 03:58:03'),
(3, '202367867896', 'Ahmad Fauzi', 'IT support', 'Maintenance', '081234567892', 'ahmadterpesona@gmail.com', 'Jl. Raya Jatiwaringin', '2021-06-10', 'aktif', NULL, '2026-05-16 03:58:03'),
(4, '202404040404', 'Dewi Lestari', 'Supervisor Gudang', 'Gudang', '081234567893', 'dewihyperjungle@gmail.com', 'Dewi@gmail.com', '2020-09-15', 'aktif', NULL, '2026-05-16 03:58:03'),
(5, '235605050505', 'Rudi Hermawan', 'Driver', 'Operasional', '081234567894', 'rudidriver@gmail.com', 'Jl. Haji ismail', '2023-01-20', 'aktif', NULL, '2026-05-16 03:58:03'),
(6, '202478960102', 'Udinpetot', 'Supervisor', 'Logistik', '081234567892', 'udinbae@gmail.com', 'Jl. Harapan indah, Tangerang', '2024-05-16', 'aktif', 5, '2026-05-16 06:15:01'),
(7, '202456787896', 'Jarwotzy', 'Frontdesk', 'Office', '081234567893', 'jarwokuat@gmai.com', 'Jl. Jatiwaringin Raya', '2009-05-16', 'aktif', 6, '2026-05-16 06:21:24'),
(8, '202607890765', 'Kelompok 2', 'Supervisor', 'Office', '089767856754', 'pesawatantariksa@gmail.com', '', '2020-05-25', 'aktif', 7, '2026-05-25 12:51:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengunjung`
--

CREATE TABLE `pengunjung` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `halaman` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pengunjung`
--

INSERT INTO `pengunjung` (`id`, `ip_address`, `halaman`, `tanggal`, `created_at`) VALUES
(1, '192.168.43.132', 'login.php', '2026-05-18', '2026-05-18 09:14:58'),
(2, '192.168.1.5', 'login.php', '2026-05-25', '2026-05-25 12:17:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(50) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `barang_id`, `jenis`, `jumlah`, `keterangan`, `user_id`, `created_at`) VALUES
(1, 'TRX-20260001', 1, 'masuk', 50, 'Pembelian rutin', 2, '2026-05-16 03:58:03'),
(2, 'TRX-20260002', 3, 'keluar', 5, 'Distribusi ke lapangan', 2, '2026-05-16 03:58:03'),
(3, 'TRX-20260003', 2, 'keluar', 3, 'Penggantian filter excavator', 1, '2026-05-16 03:58:03'),
(4, 'TRX-20260004', 5, 'masuk', 20, 'Restock baut', 2, '2026-05-16 03:58:03'),
(5, 'TRX-20260005', 7, 'keluar', 2, 'Peminjaman alat mekanik', 1, '2026-05-16 03:58:03'),
(6, 'TRX-20260516523', 6, 'masuk', 200, 'Berhasil', 1, '2026-05-16 08:28:09'),
(7, 'TRX-20260525111', 12, 'keluar', 10, 'Berhasil', 7, '2026-05-25 12:49:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('superadmin','admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `foto_profil` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `foto_profil`, `status`, `created_at`) VALUES
(1, 'bildan', '$2y$10$mvbs92vbk8WgBeZSHGZsXePpUA9VvTlgRYWmQGum8zPhISUSCQshq', 'Bildan Ferly Nugraha', 'bildanferly8@gmail.com', 'superadmin', 'assets/img/profil/profil_1_1779711555.jpg', 'aktif', '2026-05-16 03:58:03'),
(2, 'admin', '$2y$10$Jg5u8pe4bVg2CH/OtnZ3x.MFJrOXL8QKkYlqSozeug7MQMl.BfaLK', 'polisibulansabit ', 'admin@gmail.com', 'admin', NULL, 'aktif', '2026-05-16 03:58:03'),
(3, 'pegawai1', '$2y$10$.fKuYofogkn8/.WLEKKaxeugfn8vlK/OQy0Hx.JFowmH5wkpLphX6', 'Budi Santoso', 'budi@gmail.com', 'pegawai', NULL, 'aktif', '2026-05-16 03:58:03'),
(4, 'kel2', '$2y$10$dGm..Qe59atGUMmR.b.XsO84ODwds53B7oeBAt3DXGS00Epb.1lJq', 'kelompok2', 'kel2@gmail.com', 'pegawai', 'assets/img/profil/profil_4_1778905113.png', 'aktif', '2026-05-16 04:16:14'),
(5, 'udin', '$2y$10$VS0xVlh9G7ta5.9i7wN9OOM/xo6YJBhsXRkHii.UgX9lMz/fLlAg6', 'udinpetot', 'udinbae@gmail.con', 'pegawai', NULL, 'aktif', '2026-05-16 06:15:47'),
(6, 'jarwo', '$2y$10$l7liTRfmtSPagKeCJEQ60OgtP9aOkNcv.B0MKRxNNJmkBBj8kKfg.', 'jarwokuat', 'jarwo@gmail.com', 'pegawai', NULL, 'aktif', '2026-05-16 06:22:26'),
(7, 'kel2superadmin', '$2y$10$Z56ATad4J50aWWfUX8DMEekuCuEbXIvmESVZQPqagSKZ2NQwfxNbK', 'kelompok 2', 'anjaymabar@gmail.com', 'superadmin', NULL, 'aktif', '2026-05-25 12:20:42');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pegawai_tanggal` (`pegawai_id`,`tanggal`),
  ADD KEY `pegawai_id` (`pegawai_id`);

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `barang_id` (`barang_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `fk_absensi_pegawai` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`);

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_barang` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `fk_pegawai_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
