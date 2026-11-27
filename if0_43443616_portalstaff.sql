-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql110.infinityfree.com
-- Waktu pembuatan: 26 Nov 2026 pada 23.29
-- Versi server: 11.4.14-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43443616_portalstaff`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `contact_email`, `password`, `role`, `unit`, `created_at`) VALUES
(1, 'Administrator Gunadarma', 'admin@gunadarma.ac.id', NULL, '$2y$10$BQL9.FQ5678OpHILQPJseeB4.gZZn/tQnNyDTbtQLzFYy1oYRytCm', 'admin', 'Koordinator Layanan Kampus & Administrator Portal', '2026-10-23 11:45:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `app_events`
--

CREATE TABLE `app_events` (
  `id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `actor_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `app_events`
--

INSERT INTO `app_events` (`id`, `request_id`, `actor_id`, `created_at`) VALUES
(1, 3, 4, '2026-10-23 11:52:04'),
(2, 3, 1, '2026-10-23 11:52:42'),
(3, 4, 4, '2026-10-23 12:57:57'),
(4, 4, 1, '2026-10-23 12:58:50'),
(5, 5, 4, '2026-10-23 13:10:03'),
(6, 5, 1, '2026-10-23 13:10:41'),
(7, 6, 4, '2026-10-23 13:21:34'),
(8, 6, 1, '2026-10-23 13:22:32'),
(9, 1, 1, '2026-10-23 13:22:36'),
(10, 7, 4, '2026-10-23 13:27:44'),
(11, 7, 1, '2026-10-23 13:28:25'),
(12, 8, 4, '2026-10-23 13:32:49'),
(13, 8, 1, '2026-10-23 13:33:10'),
(14, 9, 4, '2026-10-23 13:35:13'),
(15, 9, 1, '2026-10-23 13:35:41'),
(16, 10, 2, '2026-10-24 08:14:56'),
(17, 10, 1, '2026-10-24 08:15:20'),
(18, 11, 3, '2026-10-24 08:49:15'),
(19, 11, 1, '2026-10-24 08:50:33'),
(20, 12, 2, '2026-10-24 08:53:54'),
(21, 12, 1, '2026-10-24 08:54:29'),
(22, 13, 4, '2026-10-24 08:56:46'),
(23, 14, 4, '2026-10-25 09:46:06'),
(24, 15, 4, '2026-10-31 07:47:31'),
(25, 15, 1, '2026-10-31 07:48:24'),
(26, 16, 3, '2026-10-31 08:08:23'),
(27, 16, 1, '2026-10-31 08:08:52'),
(28, 17, 2, '2026-11-02 10:17:10'),
(29, 18, 2, '2026-11-02 11:13:45'),
(30, 19, 2, '2026-11-03 05:03:08'),
(31, 19, 1, '2026-11-03 05:03:19'),
(32, 18, 1, '2026-11-03 05:03:21'),
(33, 17, 1, '2026-11-03 05:03:27'),
(34, 20, 2, '2026-11-03 05:04:18'),
(35, 21, 3, '2026-11-03 05:08:28'),
(36, 22, 3, '2026-11-03 05:13:30'),
(37, 23, 2, '2026-11-03 05:13:33'),
(38, 20, 1, '2026-11-03 05:18:45'),
(39, 21, 1, '2026-11-03 05:19:07'),
(40, 24, 2, '2026-11-03 05:22:32'),
(41, 24, 1, '2026-11-03 05:22:59'),
(42, 25, 2, '2026-11-03 05:24:35'),
(43, 25, 1, '2026-11-03 05:25:01'),
(44, 26, 2, '2026-11-03 05:25:45'),
(45, 26, 1, '2026-11-03 05:26:15'),
(46, 22, 1, '2026-11-03 05:27:34'),
(47, 2, 1, '2026-11-03 05:37:34'),
(48, 2, 1, '2026-11-03 05:38:54'),
(49, 27, 2, '2026-11-11 10:01:28'),
(50, 28, 3, '2026-11-15 04:36:04'),
(51, 28, 1, '2026-11-15 04:48:23'),
(52, 29, 3, '2026-11-15 04:49:27'),
(53, 29, 1, '2026-11-15 04:49:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pinjam_merch`
--

CREATE TABLE `detail_pinjam_merch` (
  `id_detail_merch` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `id_merch` int(11) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL DEFAULT 1,
  `status_kembali` varchar(50) NOT NULL DEFAULT 'Dipinjam',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pinjam_ruangan`
--

CREATE TABLE `detail_pinjam_ruangan` (
  `id_detail_ruang` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `email_logs`
--

CREATE TABLE `email_logs` (
  `id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Terkirim',
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `email_logs`
--

INSERT INTO `email_logs` (`id`, `request_id`, `user_id`, `recipient_email`, `subject`, `message`, `status`, `error_message`, `created_at`) VALUES
(1, 3, 4, 'admin@gunadarma.ac.id', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 04:52\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'Mailgun HTTP 403: Domain sandbox8970679a27f245768b7b3bbc6552b3b3.mailgun.org is not allowed to send: Free accounts are for test purposes only. Please upgrade or add the address to your authorized recipients.', '2026-10-23 11:52:05'),
(2, 3, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 04:52\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 11:52:05'),
(3, 3, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 04:52 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 11:52:43'),
(4, 4, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 05:57\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: respons tidak diharapkan: 535-5.7.8 Username and Password not accepted.', '2026-10-23 12:57:57'),
(5, 4, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 05:57 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: respons tidak diharapkan: 535-5.7.8 Username and Password not accepted.', '2026-10-23 12:58:50'),
(6, 5, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 06:10\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: kode 0 — ', '2026-10-23 13:10:03'),
(7, 5, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 06:10 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: kode 0 — ', '2026-10-23 13:10:41'),
(8, 6, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 06:21\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: tipe autentikasi tidak dikenali (504).', '2026-10-23 13:21:34'),
(9, 6, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 06:21 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: tipe autentikasi tidak dikenali (504).', '2026-10-23 13:22:35'),
(10, 1, 1, 'sutresnawati@staffgunadarma.co.id', 'Pengajuan Anda Ditolak', 'Yth. Sutresnawati,\n\nMohon maaf, pengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 04:45 DITOLAK.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Ditolak oleh    : Administrator Gunadarma\n\nAnda dapat mengajukan kembali dengan melakukan perbaikan sesuai alasan di atas, atau menghubungi atasan untuk penjelasan lebih lanjut.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: tipe autentikasi tidak dikenali (504).', '2026-10-23 13:22:39'),
(11, 7, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 06:27\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-23 13:27:45'),
(12, 7, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 06:27 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-23 13:28:26'),
(13, 8, 4, 'daffarifqi2803@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 24 Oktober 2026 s/d 24 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 06:32\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 13:32:50'),
(14, 8, 1, 'daffarifqi2803@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 06:32 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 24 Oktober 2026 s/d 24 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 13:33:12'),
(15, 9, 4, 'putikelisyah@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Diajukan pada   : 23 Oktober 2026 06:35\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 13:35:14'),
(16, 9, 1, 'putikelisyah@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 23 Oktober 2026 06:35 telah DISETUJUI.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 23 Oktober 2026 s/d 23 Oktober 2026\n- Disetujui oleh  : Administrator Gunadarma\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-23 13:35:42'),
(17, 10, 2, 'putikelisyah@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 28 Oktober 2026 s/d 29 Oktober 2026\n- Diajukan pada   : 24 Oktober 2026 pukul 01:14 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:14:58'),
(18, 10, 1, 'putikelisyah@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 24 Oktober 2026 pukul 01:14 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #10\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Ujian Akademik\n- Lokasi / ruangan : Kampus J6 Cikunir, Nomer ruang J6101, Ruangan Aula Utama pemeriksaan Kesehatan\n- Tanggal          : 28 Oktober 2026 s/d 29 Oktober 2026\n- Waktu            : 13:00 WIB s/d 16:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : putikelisyah@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:15:21'),
(19, 11, 3, 'paramithaghaisani@gmail.com', '[Menunggu Konfirmasi] Pengajuan Merchandise Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Merchandise\n- Tanggal         : 24 Oktober 2026 s/d 24 Oktober 2026\n- Diajukan pada   : 24 Oktober 2026 pukul 01:49 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:49:16'),
(20, 11, 1, 'paramithaghaisani@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda yang diajukan pada 24 Oktober 2026 pukul 01:49 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #11\n- Jenis pengajuan  : Merchandise\n- Rincian kegiatan : 5 Goodie bag\n- Lokasi / ruangan : -\n- Tanggal          : 24 Oktober 2026 s/d 24 Oktober 2026\n- Waktu            : - s/d -\n- Unit kerja       : seminar\n- Email pemohon    : paramithaghaisani@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:50:34'),
(21, 12, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 24 Oktober 2026 s/d 24 Oktober 2026\n- Diajukan pada   : 24 Oktober 2026 pukul 01:53 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:53:56'),
(22, 12, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 24 Oktober 2026 pukul 01:53 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #12\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Sidang Skripsi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan\n- Tanggal          : 24 Oktober 2026 s/d 24 Oktober 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:54:30'),
(23, 13, 4, 'rizkasarah2005@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 24 Oktober 2026 s/d 24 Oktober 2026\n- Diajukan pada   : 24 Oktober 2026 pukul 01:56 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Terkirim', NULL, '2026-10-24 08:56:48'),
(24, 14, 4, 'm.lutfiirvan@gmail.com', '[Menunggu Konfirmasi] Pengajuan Merchandise Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Merchandise Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Merchandise\n- Tanggal         : 25 Oktober 2026 s/d 25 Oktober 2026\n- Diajukan pada   : 25 Oktober 2026 pukul 02:46 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-25 09:46:07'),
(25, 15, 4, 'm.lutfiirvan@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 31 Oktober 2026 s/d 31 Oktober 2026\n- Diajukan pada   : 31 Oktober 2026 pukul 00:47 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-31 07:47:32'),
(26, 15, 1, 'm.lutfiirvan@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Puti Kelisyah,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 31 Oktober 2026 pukul 00:47 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #15\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Sidang Skripsi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi\n- Tanggal          : 31 Oktober 2026 s/d 31 Oktober 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Bagian Tata Usaha\n- Email pemohon    : m.lutfiirvan@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-31 07:48:25'),
(27, 16, 3, 'paramithaghaisani@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 1 Desember 2026 s/d 1 Desember 2026\n- Diajukan pada   : 31 Oktober 2026 pukul 01:08 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-31 08:08:24'),
(28, 16, 1, 'paramithaghaisani@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 31 Oktober 2026 pukul 01:08 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #16\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Pelatihan IT\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1201, Ruangan laboratorium fisika\n- Tanggal          : 1 Desember 2026 s/d 1 Desember 2026\n- Waktu            : 16:00 WIB s/d 19:00 WIB\n- Unit kerja       : Biro Administrasi Umum\n- Email pemohon    : paramithaghaisani@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-10-31 08:08:53'),
(29, 17, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 2 November 2026 s/d 2 November 2026\n- Diajukan pada   : 2 November 2026 pukul 02:17 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-02 10:17:11'),
(30, 18, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 2 November 2026 s/d 2 November 2026\n- Diajukan pada   : 2 November 2026 pukul 03:13 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-02 11:13:46'),
(31, 19, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 4 November 2026 s/d 4 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:03 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:03:09'),
(32, 19, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:03 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #19\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Pelatihan IT\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1401, Ruangan laboratorium Komputer dan bahasa\n- Tanggal          : 4 November 2026 s/d 4 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:03:21');
INSERT INTO `email_logs` (`id`, `request_id`, `user_id`, `recipient_email`, `subject`, `message`, `status`, `error_message`, `created_at`) VALUES
(33, 18, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 03:13 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #18\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J3 Tambun, Nomer ruang J3301, Ruangan dosen piket\n- Tanggal          : 2 November 2026 s/d 2 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:03:22'),
(34, 17, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 02:17 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #17\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi\n- Tanggal          : 2 November 2026 s/d 2 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:03:28'),
(35, 20, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 4 November 2026 s/d 4 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:04 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:04:18'),
(36, 21, 3, 'paramithaghaisani@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 3 November 2026 s/d 3 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:08 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:08:29'),
(37, 22, 3, 'paramithaghaisani@gmail.com', '[Menunggu Konfirmasi] Pengajuan Merchandise Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Merchandise\n- Tanggal         : 2 November 2026 s/d 2 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:13 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:13:31'),
(38, 23, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Merchandise Anda', 'Yth. Sutresnawati,\n\nPengajuan Merchandise Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Merchandise\n- Tanggal         : 2 November 2026 s/d 2 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:13 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:13:33'),
(39, 20, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:04 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #20\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan\n- Tanggal          : 4 November 2026 s/d 4 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:18:45'),
(40, 21, 1, 'paramithaghaisani@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:08 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #21\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan\n- Tanggal          : 3 November 2026 s/d 3 November 2026\n- Waktu            : 13:00 WIB s/d 16:00 WIB\n- Unit kerja       : Biro Administrasi Umum\n- Email pemohon    : paramithaghaisani@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:19:09'),
(41, 24, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 4 November 2026 s/d 4 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:22 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:22:33'),
(42, 24, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:22 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #24\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J3 Tambun, Nomer ruang J3412, Ruangan Laboratorium komputer\n- Tanggal          : 4 November 2026 s/d 4 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:23:01'),
(43, 25, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 3 November 2026 s/d 3 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:24 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:24:37'),
(44, 25, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:24 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #25\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Rapat koordinasi\n- Lokasi / ruangan : Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan\n- Tanggal          : 3 November 2026 s/d 3 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:25:03'),
(45, 26, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 3 November 2026 s/d 3 November 2026\n- Diajukan pada   : 2 November 2026 pukul 21:25 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:25:46'),
(46, 26, 1, 'tresna.sw@gmail.com', 'Pengajuan Anda Ditolak', 'Yth. Sutresnawati,\n\nMohon maaf, pengajuan Peminjaman Ruangan Anda yang diajukan pada 2 November 2026 pukul 21:25 WIB DITOLAK.\n\nDetail:\n- No. pengajuan    : #26\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : Pelatihan IT\n- Lokasi / ruangan : Kampus J5 Cakung, Nomer ruang J5301, Ruangan laboratorium komputer dan komputasi\n- Tanggal          : 3 November 2026 s/d 3 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Fakultas Ilmu Komputer & TI\n- Email pemohon    : tresna.sw@gmail.com\n- Ditolak oleh     : Administrator Gunadarma\n- Alasan           : -\n\nAnda dapat mengajukan kembali dengan melakukan perbaikan sesuai alasan di atas, atau menghubungi atasan untuk penjelasan lebih lanjut.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:26:16'),
(47, 22, 1, 'paramithaghaisani@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda yang diajukan pada 2 November 2026 pukul 21:13 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #22\n- Jenis pengajuan  : Merchandise\n- Rincian kegiatan : 1000 Tote Bag\n- Lokasi / ruangan : -\n- Tanggal          : 2 November 2026 s/d 2 November 2026\n- Waktu            : - s/d -\n- Unit kerja       : Biro Administrasi Umum\n- Email pemohon    : paramithaghaisani@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-03 05:27:36'),
(48, 27, 2, 'tresna.sw@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Sutresnawati,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 11 November 2026 s/d 12 November 2026\n- Diajukan pada   : 11 November 2026 pukul 02:01 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535).', '2026-11-11 10:01:30'),
(49, 28, 3, 'paramithaghaisani@gmail.com', '[Menunggu Konfirmasi] Pengajuan Merchandise Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Merchandise\n- Tanggal         : 14 November 2026 s/d 14 November 2026\n- Diajukan pada   : 14 November 2026 pukul 20:36 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535). Format App Password = 16 huruf (sudah sesuai). Penyebab paling sering: yang diisi masih password Gmail biasa atau App Password salah/kadaluarsa. Buat App Password baru di https://myaccount.google.com/apppasswords (16 huruf, tanpa spasi). 535-5.7.8 Username and Password not accepted. For more information, go to 535 5.7.8 https://support.google.com/mail/?p=BadCredentials 5b1f17b1804b1-4bb6443d700sm57902225e9.2 - gsmtp (metode LOGIN)', '2026-11-15 04:36:04'),
(50, 28, 1, 'paramithaghaisani@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Merchandise Anda yang diajukan pada 14 November 2026 pukul 20:36 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #28\n- Jenis pengajuan  : Merchandise\n- Rincian kegiatan : 10 Goodie Bag Plakat (Lengkap: Plakat, Tumbler, Kaos, Lanyard, Topi, Jaket) [pensil]\n- Lokasi / ruangan : -\n- Tanggal          : 14 November 2026 s/d 14 November 2026\n- Waktu            : - s/d -\n- Unit kerja       : Biro Administrasi Umum\n- Email pemohon    : paramithaghaisani@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535). Format App Password = 16 huruf (sudah sesuai). Penyebab paling sering: yang diisi masih password Gmail biasa atau App Password salah/kadaluarsa. Buat App Password baru di https://myaccount.google.com/apppasswords (16 huruf, tanpa spasi). 535-5.7.8 Username and Password not accepted. For more information, go to 535 5.7.8 https://support.google.com/mail/?p=BadCredentials ffacd0b85a97d-49c5ff2be55sm14692422f8f.28 - gsmtp (metode LOGIN)', '2026-11-15 04:48:23'),
(51, 29, 3, 'wakeupthecaracter@gmail.com', '[Menunggu Konfirmasi] Pengajuan Peminjaman Ruangan Anda', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda telah berhasil diajukan dan sedang menunggu peninjauan dari Administrator.\n\nDetail:\n- Jenis pengajuan : Peminjaman Ruangan\n- Tanggal         : 15 November 2026 s/d 18 November 2026\n- Diajukan pada   : 14 November 2026 pukul 20:49 WIB\n- Status          : Menunggu Konfirmasi\n\nAnda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535). Format App Password = 16 huruf (sudah sesuai). Penyebab paling sering: yang diisi masih password Gmail biasa atau App Password salah/kadaluarsa. Buat App Password baru di https://myaccount.google.com/apppasswords (16 huruf, tanpa spasi). 535-5.7.8 Username and Password not accepted. For more information, go to 535 5.7.8 https://support.google.com/mail/?p=BadCredentials 5b1f17b1804b1-4bb4e2842e6sm290780325e9.4 - gsmtp (metode LOGIN)', '2026-11-15 04:49:28'),
(52, 29, 1, 'wakeupthecaracter@gmail.com', 'Pengajuan Anda Disetujui', 'Yth. Paramitha Ghaisani,\n\nPengajuan Peminjaman Ruangan Anda yang diajukan pada 14 November 2026 pukul 20:49 WIB telah DISETUJUI.\n\nDetail:\n- No. pengajuan    : #29\n- Jenis pengajuan  : Peminjaman Ruangan\n- Rincian kegiatan : koordinasi\n- Lokasi / ruangan : Kampus J5 Cakung, Nomer ruang J5505, Ruangan Sidang skripsi/Pi\n- Tanggal          : 15 November 2026 s/d 18 November 2026\n- Waktu            : 08:00 WIB s/d 12:00 WIB\n- Unit kerja       : Biro Administrasi Umum\n- Email pemohon    : wakeupthecaracter@gmail.com\n- Disetujui oleh   : Administrator Gunadarma\n- Catatan          : -\n\nSilakan cek detailnya di portal staff.\n\nTerima kasih.\nPortal Staff', 'Gagal', 'SMTP: username/password ditolak Gmail (535). Format App Password = 16 huruf (sudah sesuai). Penyebab paling sering: yang diisi masih password Gmail biasa atau App Password salah/kadaluarsa. Buat App Password baru di https://myaccount.google.com/apppasswords (16 huruf, tanpa spasi). 535-5.7.8 Username and Password not accepted. For more information, go to 535 5.7.8 https://support.google.com/mail/?p=BadCredentials 5b1f17b1804b1-4bb64ec7b58sm106527845e9.5 - gsmtp (metode LOGIN)', '2026-11-15 04:49:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchandise`
--

CREATE TABLE `merchandise` (
  `id_merch` int(11) NOT NULL,
  `nama_merch` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `merchandise`
--

INSERT INTO `merchandise` (`id_merch`, `nama_merch`, `stok`, `deskripsi`, `created_at`) VALUES
(1, 'Goodie Bag Plakat', 100, 'Dalam satu Goodie Bag Plakat isinya paket lengkap atau pilihan acak', '2026-11-15 03:48:53'),
(2, 'Jaket', 50, 'Jaket resmi universitas', '2026-11-15 03:48:53'),
(3, 'Tumbler', 120, 'Tumbler minum stainless grafir logo Gunadarma', '2026-11-15 03:48:53'),
(4, 'Kaos', 150, 'Kaos bahan katun combed warna ungu/hitam', '2026-11-15 03:48:53'),
(5, 'Lanyard', 300, 'Tali id card universitas', '2026-11-15 03:48:53'),
(6, 'Topi', 80, 'Topi bordir logo Gunadarma', '2026-11-15 03:48:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_staff` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `tanggal_pengajuan` datetime DEFAULT current_timestamp(),
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `keperluan` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL,
  `gedung` varchar(100) NOT NULL,
  `lantai` int(11) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `fasilitas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nama_ruangan`, `gedung`, `lantai`, `kapasitas`, `fasilitas`, `created_at`) VALUES
(1, 'J1303 Ruang Rapat', 'Kampus J1 Kalimalang', 3, 30, 'Ruangan rapat Pertemuan, AC, Proyektor, Mic', '2026-11-15 03:48:53'),
(2, 'J1201 Lab Fisika', 'Kampus J1 Kalimalang', 2, 40, 'Ruangan laboratorium fisika', '2026-11-15 03:48:53'),
(3, 'J133 Perpustakaan', 'Kampus J1 Kalimalang', 1, 60, 'Ruangan Perpustakaan, Wi-Fi, Meja Baca', '2026-11-15 03:48:53'),
(4, 'J1401 Lab Komputer', 'Kampus J1 Kalimalang', 4, 45, 'Ruangan laboratorium Komputer dan bahasa, PC Lengkap', '2026-11-15 03:48:53'),
(5, 'J1501 Sidang Skripsi', 'Kampus J1 Kalimalang', 5, 25, 'Ruangan sidang Skripsi/Pi, AC, Layar Sidang', '2026-11-15 03:48:53'),
(6, 'J3301 Dosen Piket', 'Kampus J3 Tambun', 3, 20, 'Ruangan dosen piket', '2026-11-15 03:48:53'),
(7, 'J3412 Lab Komputer', 'Kampus J3 Tambun', 4, 40, 'Ruangan Laboratorium komputer', '2026-11-15 03:48:53'),
(8, 'J5301 Lab Komputasi', 'Kampus J5 Cakung', 3, 40, 'Ruangan laboratorium komputer dan komputasi', '2026-11-15 03:48:53'),
(9, 'J5505 Sidang Skripsi', 'Kampus J5 Cakung', 5, 25, 'Ruangan Sidang skripsi/Pi', '2026-11-15 03:48:53'),
(10, 'J6101 Aula Utama', 'Kampus J6 Cikunir', 1, 200, 'Ruangan Aula Utama pemeriksaan Kesehatan / Acara Besar', '2026-11-15 03:48:53'),
(11, 'J6201 Lab Terintegrasi', 'Kampus J6 Cikunir', 2, 50, 'Ruangan laboratorium komputer dan terintegrasi', '2026-11-15 03:48:53'),
(12, 'J6301 Ruang Rapat Dosen', 'Kampus J6 Cikunir', 3, 30, 'Ruangan rapat dosen', '2026-11-15 03:48:53'),
(13, 'J6401 Ruang Ujian Mandiri', 'Kampus J6 Cikunir', 4, 50, 'Ruangan Ujian Mandiri', '2026-11-15 03:48:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'staff',
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `staff`
--

INSERT INTO `staff` (`id`, `name`, `email`, `contact_email`, `password`, `role`, `unit`, `created_at`) VALUES
(2, 'Sutresnawati', 'sutresnawati@staffgunadarma.co.id', 'tresna.sw@gmail.com', '$2y$10$O2kHDBJWyK/uv0UYZqsvTuZOjGM0br07bJQsWZdSWPkL/iyxnXQ2W', 'staff', 'Fakultas Ilmu Komputer & TI', '2026-10-23 11:45:46'),
(3, 'Paramitha Ghaisani', 'ghaisani@staffgunadarma.co.id', 'wakeupthecaracter@gmail.com', '$2y$10$GjFoYud139QOm5fE1y4Xo.36KN/4Fa7830VmXJNjo.oTVzef1qMIu', 'staff', 'Biro Administrasi Umum', '2026-10-23 11:45:46'),
(4, 'Puti Kelisyah', 'putikelisyah@staff.gunadarma.co.id', 'm.lutfiirvan@gmail.com', '$2y$10$jbpltGkgp8.M1I1NQKftVeNOlecYMMfKMbyXKP2EYAVkCFmxDEaCi', 'staff', 'Bagian Tata Usaha', '2026-10-23 11:45:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff_requests`
--

CREATE TABLE `staff_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `applicant` varchar(255) NOT NULL,
  `applicant_email` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `detail` varchar(255) DEFAULT NULL,
  `activity` varchar(255) DEFAULT NULL,
  `room` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `event_time` varchar(100) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `participants` int(11) DEFAULT NULL,
  `pic` varchar(255) DEFAULT NULL,
  `merch_item` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `admin_note` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `staff_requests`
--

INSERT INTO `staff_requests` (`id`, `user_id`, `applicant`, `applicant_email`, `unit`, `type`, `detail`, `activity`, `room`, `event_date`, `start_date`, `end_date`, `event_time`, `purpose`, `participants`, `pic`, `merch_item`, `qty`, `status`, `admin_note`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Sutresnawati', 'sutresnawati@staffgunadarma.co.id', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Auditorium D421', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'Koordinasi kegiatan semester', 25, 'Sutresnawati', NULL, NULL, 'Ditolak', '', 1, '2026-10-23 13:22:36', '2026-10-23 11:45:46', '2026-10-23 13:22:36'),
(2, 3, 'Paramitha Ghaisani', 'ghaisani@staffgunadarma.co.id', 'Biro Administrasi Umum', 'Merchandise', '10 Tote Bag · Biro Administrasi Umum', NULL, NULL, NULL, '2026-10-23', '2026-10-23', NULL, 'Keperluan seminar unit kerja', NULL, 'Paramitha Ghaisani', 'Tote Bag', 10, 'Disetujui', NULL, NULL, NULL, '2026-10-23 11:45:46', '2026-10-23 11:45:46'),
(3, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'ssasasa', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 11:52:42', '2026-10-23 11:52:04', '2026-10-23 11:52:42'),
(4, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Ujian Akademik · Kampus J3 Tambun, Nomer ruang J3412, Ruangan Laboratorium komputer', 'Ujian Akademik', 'Kampus J3 Tambun, Nomer ruang J3412, Ruangan Laboratorium komputer', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'sasa', 30, 'Putik Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 12:58:50', '2026-10-23 12:57:57', '2026-10-23 12:58:50'),
(5, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'sssss', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 13:10:41', '2026-10-23 13:10:03', '2026-10-23 13:10:41'),
(6, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'ddd', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 13:22:32', '2026-10-23 13:21:34', '2026-10-23 13:22:32'),
(7, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'sasasasa', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 13:28:25', '2026-10-23 13:27:44', '2026-10-23 13:28:25'),
(8, 4, 'Puti Kelisyah', 'daffarifqi2803@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J6 Cikunir, Nomer ruang J6201, Ruangan laboratorium komputer dan terintegrasi', 'Rapat koordinasi', 'Kampus J6 Cikunir, Nomer ruang J6201, Ruangan laboratorium komputer dan terintegrasi', '2026-10-24', '2026-10-24', '2026-10-24', '13:00 - 16:00', 'cxccc', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 13:33:10', '2026-10-23 13:32:49', '2026-10-23 13:33:10'),
(9, 4, 'Puti Kelisyah', 'putikelisyah@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Ujian Akademik · Kampus J6 Cikunir, Nomer ruang J6101, Ruangan Aula Utama pemeriksaan Kesehatan', 'Ujian Akademik', 'Kampus J6 Cikunir, Nomer ruang J6101, Ruangan Aula Utama pemeriksaan Kesehatan', '2026-10-23', '2026-10-23', '2026-10-23', '08:00 - 12:00', 'sss', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-23 13:35:41', '2026-10-23 13:35:13', '2026-10-23 13:35:41'),
(10, 2, 'Sutresnawati', 'putikelisyah@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Ujian Akademik · Kampus J6 Cikunir, Nomer ruang J6101, Ruangan Aula Utama pemeriksaan Kesehatan', 'Ujian Akademik', 'Kampus J6 Cikunir, Nomer ruang J6101, Ruangan Aula Utama pemeriksaan Kesehatan', '2026-10-28', '2026-10-28', '2026-10-29', '13:00 - 16:00', 'buat testuibg', 2500, 'putik', NULL, NULL, 'Disetujui', '', 1, '2026-10-24 08:15:20', '2026-10-24 08:14:56', '2026-10-24 08:15:20'),
(11, 3, 'Paramitha Ghaisani', 'paramithaghaisani@gmail.com', 'seminar', 'Merchandise', '5 Goodie bag · seminar', NULL, NULL, NULL, NULL, NULL, NULL, 'untuk mahasiswa baru', NULL, 'Paramitha Ghaisani', 'Goodie bag', 5, 'Disetujui', '', 1, '2026-10-24 08:50:33', '2026-10-24 08:49:15', '2026-10-24 08:50:33'),
(12, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Sidang Skripsi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Sidang Skripsi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-24', '2026-10-24', '2026-10-24', '08:00 - 12:00', 'untuk sidang skripsi 4KA29', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-10-24 08:54:29', '2026-10-24 08:53:54', '2026-10-24 08:54:29'),
(13, 4, 'Puti Kelisyah', 'rizkasarah2005@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-10-24', '2026-10-24', '2026-10-24', '08:00 - 12:00', 'untuk  ppsi', 25, 'PutiKelisyah', NULL, NULL, 'Menunggu', NULL, NULL, NULL, '2026-10-24 08:56:46', '2026-10-24 08:56:46'),
(14, 4, 'Puti Kelisyah', 'm.lutfiirvan@gmail.com', 'bagian tata usaha', 'Merchandise', '10 Goodie bag · bagian tata usaha', NULL, NULL, NULL, NULL, NULL, NULL, 'untuk rapat koordinasi', NULL, 'Puti Kelisyah', 'Goodie bag', 10, 'Menunggu', NULL, NULL, NULL, '2026-10-25 09:46:06', '2026-10-25 09:46:06'),
(15, 4, 'Puti Kelisyah', 'm.lutfiirvan@gmail.com', 'Bagian Tata Usaha', 'Peminjaman Ruangan', 'Sidang Skripsi · Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi', 'Sidang Skripsi', 'Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi', '2026-10-31', '2026-10-31', '2026-10-31', '08:00 - 12:00', 'untuk kelas 4KA29', 25, 'Puti Kelisyah', NULL, NULL, 'Disetujui', '', 1, '2026-10-31 07:48:24', '2026-10-31 07:47:31', '2026-10-31 07:48:24'),
(16, 3, 'Paramitha Ghaisani', 'paramithaghaisani@gmail.com', 'Biro Administrasi Umum', 'Peminjaman Ruangan', 'Pelatihan IT · Kampus J1 Kalimalang, Nomer ruang J1201, Ruangan laboratorium fisika', 'Pelatihan IT', 'Kampus J1 Kalimalang, Nomer ruang J1201, Ruangan laboratorium fisika', '2026-12-01', '2026-12-01', '2026-12-01', '16:00 - 19:00', 'vnnvn', 25, 'Paramitha Ghaisani', NULL, NULL, 'Disetujui', '', 1, '2026-10-31 08:08:52', '2026-10-31 08:08:23', '2026-10-31 08:08:52'),
(17, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1501, Ruangan sidang Skripsi/Pi', '2026-11-02', '2026-11-02', '2026-11-02', '08:00 - 12:00', 'jfnfrn', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:03:27', '2026-11-02 10:17:10', '2026-11-03 05:03:27'),
(18, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J3 Tambun, Nomer ruang J3301, Ruangan dosen piket', 'Rapat koordinasi', 'Kampus J3 Tambun, Nomer ruang J3301, Ruangan dosen piket', '2026-11-02', '2026-11-02', '2026-11-02', '08:00 - 12:00', 'aaaaaaa', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:03:21', '2026-11-02 11:13:45', '2026-11-03 05:03:21'),
(19, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Pelatihan IT · Kampus J1 Kalimalang, Nomer ruang J1401, Ruangan laboratorium Komputer dan bahasa', 'Pelatihan IT', 'Kampus J1 Kalimalang, Nomer ruang J1401, Ruangan laboratorium Komputer dan bahasa', '2026-11-04', '2026-11-04', '2026-11-04', '08:00 - 12:00', 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:03:19', '2026-11-03 05:03:08', '2026-11-03 05:03:19'),
(20, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-11-04', '2026-11-04', '2026-11-04', '08:00 - 12:00', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaa', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:18:45', '2026-11-03 05:04:18', '2026-11-03 05:18:45'),
(21, 3, 'Paramitha Ghaisani', 'paramithaghaisani@gmail.com', 'Biro Administrasi Umum', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-11-03', '2026-11-03', '2026-11-03', '13:00 - 16:00', '.', 25, 'Paramitha Ghaisani', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:19:07', '2026-11-03 05:08:28', '2026-11-03 05:19:07'),
(22, 3, 'Paramitha Ghaisani', 'paramithaghaisani@gmail.com', 'Biro Administrasi Umum', 'Merchandise', '1000 Tote Bag · Biro Administrasi Umum', NULL, NULL, NULL, NULL, NULL, NULL, '.', NULL, 'Paramitha Ghaisani', 'Tote Bag', 1000, 'Disetujui', '', 1, '2026-11-03 05:27:34', '2026-11-03 05:13:30', '2026-11-03 05:27:34'),
(23, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Merchandise', '9223372036854775807 Kaos · Fakultas Ilmu Komputer & TI', NULL, NULL, NULL, NULL, NULL, NULL, 'mau dijual', NULL, 'Sutresnawati', 'Kaos', 2147483647, 'Menunggu', NULL, NULL, NULL, '2026-11-03 05:13:33', '2026-11-03 05:13:33'),
(24, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J3 Tambun, Nomer ruang J3412, Ruangan Laboratorium komputer', 'Rapat koordinasi', 'Kampus J3 Tambun, Nomer ruang J3412, Ruangan Laboratorium komputer', '2026-11-04', '2026-11-04', '2026-11-04', '08:00 - 12:00', 'aaaaaaaaa', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:22:59', '2026-11-03 05:22:32', '2026-11-03 05:22:59'),
(25, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Rapat koordinasi · Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', 'Rapat koordinasi', 'Kampus J1 Kalimalang, Nomer ruang J1303, Ruangan rapat Pertemuan', '2026-11-03', '2026-11-03', '2026-11-03', '08:00 - 12:00', 'aaaaaaaaaaaaa', 25, 'Sutresnawati', NULL, NULL, 'Disetujui', '', 1, '2026-11-03 05:25:01', '2026-11-03 05:24:35', '2026-11-03 05:25:01'),
(26, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'Pelatihan IT · Kampus J5 Cakung, Nomer ruang J5301, Ruangan laboratorium komputer dan komputasi', 'Pelatihan IT', 'Kampus J5 Cakung, Nomer ruang J5301, Ruangan laboratorium komputer dan komputasi', '2026-11-03', '2026-11-03', '2026-11-03', '08:00 - 12:00', 'aaaaaaaa', 25, 'Sutresnawati', NULL, NULL, 'Ditolak', '', 1, '2026-11-03 05:26:15', '2026-11-03 05:25:45', '2026-11-03 05:26:15'),
(27, 2, 'Sutresnawati', 'tresna.sw@gmail.com', 'Fakultas Ilmu Komputer & TI', 'Peminjaman Ruangan', 'koordinasi · Kampus J5 Cakung, Nomer ruang J5505, Ruangan Sidang skripsi/Pi', 'koordinasi', 'Kampus J5 Cakung, Nomer ruang J5505, Ruangan Sidang skripsi/Pi', '2026-11-11', '2026-11-11', '2026-11-12', '08:00 - 12:00', 'mau sidang', 25, 'Sutresnawati', NULL, NULL, 'Menunggu', NULL, NULL, NULL, '2026-11-11 10:01:28', '2026-11-11 10:01:28'),
(28, 3, 'Paramitha Ghaisani', 'paramithaghaisani@gmail.com', 'Biro Administrasi Umum', 'Merchandise', '10 Goodie Bag Plakat (Lengkap: Plakat, Tumbler, Kaos, Lanyard, Topi, Jaket) [pensil] · Biro Administrasi Umum', NULL, NULL, NULL, NULL, NULL, NULL, 'rapat', NULL, 'Paramitha Ghaisani', 'Goodie Bag Plakat (Lengkap: Plakat, Tumbler, Kaos, Lanyard, Topi, Jaket) [pensil]', 10, 'Disetujui', '', 1, '2026-11-15 04:48:23', '2026-11-15 04:36:04', '2026-11-15 04:48:23'),
(29, 3, 'Paramitha Ghaisani', 'wakeupthecaracter@gmail.com', 'Biro Administrasi Umum', 'Peminjaman Ruangan', 'koordinasi · Kampus J5 Cakung, Nomer ruang J5505, Ruangan Sidang skripsi/Pi', 'koordinasi', 'Kampus J5 Cakung, Nomer ruang J5505, Ruangan Sidang skripsi/Pi', '2026-11-15', '2026-11-15', '2026-11-18', '08:00 - 12:00', 'sidang skripsi 4KA29', 25, 'Paramitha Ghaisani', NULL, NULL, 'Disetujui', '', 1, '2026-11-15 04:49:52', '2026-11-15 04:49:27', '2026-11-15 04:49:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact_email`, `password`, `role`, `unit`, `created_at`) VALUES
(1, 'Administrator Gunadarma', 'admin@gunadarma.ac.id', NULL, '$2y$10$BQL9.FQ5678OpHILQPJseeB4.gZZn/tQnNyDTbtQLzFYy1oYRytCm', 'admin', 'Koordinator Layanan Kampus & Administrator Portal', '2026-10-23 11:45:46'),
(2, 'Sutresnawati', 'sutresnawati@staffgunadarma.co.id', 'tresna.sw@gmail.com', '$2y$10$O2kHDBJWyK/uv0UYZqsvTuZOjGM0br07bJQsWZdSWPkL/iyxnXQ2W', 'staff', 'Fakultas Ilmu Komputer & TI', '2026-10-23 11:45:46'),
(3, 'Paramitha Ghaisani', 'ghaisani@staffgunadarma.co.id', 'wakeupthecaracter@gmail.com', '$2y$10$GjFoYud139QOm5fE1y4Xo.36KN/4Fa7830VmXJNjo.oTVzef1qMIu', 'staff', 'Biro Administrasi Umum', '2026-10-23 11:45:46'),
(4, 'Puti Kelisyah', 'putikelisyah@staff.gunadarma.co.id', 'm.lutfiirvan@gmail.com', '$2y$10$jbpltGkgp8.M1I1NQKftVeNOlecYMMfKMbyXKP2EYAVkCFmxDEaCi', 'staff', 'Bagian Tata Usaha', '2026-10-23 11:45:46');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indeks untuk tabel `app_events`
--
ALTER TABLE `app_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indeks untuk tabel `detail_pinjam_merch`
--
ALTER TABLE `detail_pinjam_merch`
  ADD PRIMARY KEY (`id_detail_merch`),
  ADD KEY `fk_detail_merch_peminjaman` (`id_peminjaman`),
  ADD KEY `fk_detail_merch_merchandise` (`id_merch`);

--
-- Indeks untuk tabel `detail_pinjam_ruangan`
--
ALTER TABLE `detail_pinjam_ruangan`
  ADD PRIMARY KEY (`id_detail_ruang`),
  ADD KEY `fk_detail_ruang_peminjaman` (`id_peminjaman`),
  ADD KEY `fk_detail_ruang_ruangan` (`id_ruangan`);

--
-- Indeks untuk tabel `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_request` (`request_id`);

--
-- Indeks untuk tabel `merchandise`
--
ALTER TABLE `merchandise`
  ADD PRIMARY KEY (`id_merch`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `fk_peminjaman_staff` (`id_staff`),
  ADD KEY `fk_peminjaman_admin` (`id_admin`);

--
-- Indeks untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`);

--
-- Indeks untuk tabel `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_email_unique` (`email`);

--
-- Indeks untuk tabel `staff_requests`
--
ALTER TABLE `staff_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `app_events`
--
ALTER TABLE `app_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT untuk tabel `detail_pinjam_merch`
--
ALTER TABLE `detail_pinjam_merch`
  MODIFY `id_detail_merch` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_pinjam_ruangan`
--
ALTER TABLE `detail_pinjam_ruangan`
  MODIFY `id_detail_ruang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `merchandise`
--
ALTER TABLE `merchandise`
  MODIFY `id_merch` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `staff_requests`
--
ALTER TABLE `staff_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pinjam_merch`
--
ALTER TABLE `detail_pinjam_merch`
  ADD CONSTRAINT `fk_detail_merch_merchandise` FOREIGN KEY (`id_merch`) REFERENCES `merchandise` (`id_merch`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_merch_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_pinjam_ruangan`
--
ALTER TABLE `detail_pinjam_ruangan`
  ADD CONSTRAINT `fk_detail_ruang_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_ruang_ruangan` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_peminjaman_admin` FOREIGN KEY (`id_admin`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_peminjaman_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
