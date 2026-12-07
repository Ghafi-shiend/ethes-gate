-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 07 Des 2026 pada 00.44
-- Versi server: 8.4.3
-- Versi PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `finora`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `activity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `activity`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 21, 'division.created', 'Divisi \'Marketing\' ditambahkan.', '127.0.0.1', '2026-12-04 19:56:28', '2026-12-04 19:56:28'),
(2, 21, 'division.created', 'Divisi \'Operations\' ditambahkan.', '127.0.0.1', '2026-12-04 19:57:01', '2026-12-04 19:57:01'),
(3, 21, 'expense_category.created', 'Kategori pengeluaran \'Konsumsi\' ditambahkan.', '127.0.0.1', '2026-12-04 19:58:31', '2026-12-04 19:58:31'),
(4, 21, 'expense_category.created', 'Kategori pengeluaran \'Perjalanan Dinas\' ditambahkan.', '127.0.0.1', '2026-12-04 19:59:10', '2026-12-04 19:59:10'),
(5, 21, 'expense_category.updated', 'Kategori pengeluaran \'Transportasi\' diperbarui.', '127.0.0.1', '2026-12-04 20:00:03', '2026-12-04 20:00:03'),
(6, 21, 'expense_category.updated', 'Kategori pengeluaran \'Pemeliharaan Operasional Kantor\' diperbarui.', '127.0.0.1', '2026-12-04 20:00:46', '2026-12-04 20:00:46'),
(7, 21, 'expense_category.updated', 'Kategori pengeluaran \'Konsumsi Listrik dan Internet\' diperbarui.', '127.0.0.1', '2026-12-04 20:01:03', '2026-12-04 20:01:03'),
(8, 21, 'expense_category.updated', 'Kategori pengeluaran \'ATK\' diperbarui.', '127.0.0.1', '2026-12-04 20:01:25', '2026-12-04 20:01:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cash_accounts`
--

CREATE TABLE `cash_accounts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cash_accounts`
--

INSERT INTO `cash_accounts` (`id`, `name`, `account_type`, `account_number`, `bank_name`, `opening_balance`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Kas Operasional', 'kas', NULL, NULL, 5000000.00, 1, '2026-12-03 19:49:54', '2026-12-04 19:11:15'),
(2, 'Bank BCA', 'bank', '1234567890', 'Bank BCA', 20000000.00, 1, '2026-12-03 19:51:14', '2026-12-04 19:11:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cash_ledger_entries`
--

CREATE TABLE `cash_ledger_entries` (
  `id` bigint UNSIGNED NOT NULL,
  `cash_account_id` bigint UNSIGNED NOT NULL,
  `actor_id` bigint UNSIGNED DEFAULT NULL,
  `expense_request_id` bigint UNSIGNED DEFAULT NULL,
  `expense_payment_id` bigint UNSIGNED DEFAULT NULL,
  `cash_receipt_id` bigint UNSIGNED DEFAULT NULL,
  `cash_transfer_id` bigint UNSIGNED DEFAULT NULL,
  `entry_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `posted_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reversal_of_ledger_entry_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cash_ledger_entries`
--

INSERT INTO `cash_ledger_entries` (`id`, `cash_account_id`, `actor_id`, `expense_request_id`, `expense_payment_id`, `cash_receipt_id`, `cash_transfer_id`, `entry_type`, `amount`, `description`, `reference`, `posted_at`, `created_at`, `updated_at`, `reversal_of_ledger_entry_id`) VALUES
(10, 1, 24, 6, 5, NULL, NULL, 'debit', 750000.00, 'Pembayaran pengajuan: Pembayaran listrik', 'PAY-EG-001', '2026-12-04 19:20:14', '2026-12-04 19:20:14', '2026-12-04 19:20:14', NULL),
(11, 1, 24, NULL, NULL, 2, NULL, 'credit', 500000.00, 'Kas masuk: Sisa kas operasional BBM', 'Kas Masuk', '2026-12-04 19:22:57', '2026-12-04 19:22:57', '2026-12-04 19:22:57', NULL),
(12, 2, 24, NULL, NULL, NULL, 2, 'debit', 2000000.00, 'Transfer ke Kas Operasional', 'T-EG-001', '2026-12-04 19:25:17', '2026-12-04 19:25:17', '2026-12-04 19:25:17', NULL),
(13, 1, 24, NULL, NULL, NULL, 2, 'credit', 2000000.00, 'Transfer dari Bank BCA', 'T-EG-001', '2026-12-04 19:25:17', '2026-12-04 19:25:17', '2026-12-04 19:25:17', NULL),
(14, 1, 24, 7, 6, NULL, NULL, 'debit', 250000.00, 'Pembayaran pengajuan: Pembelian ATK', 'PAY-EG-002', '2026-12-04 19:32:30', '2026-12-04 19:32:30', '2026-12-04 19:32:30', NULL),
(15, 1, 24, 8, 7, NULL, NULL, 'debit', 250000.00, 'Pembayaran pengajuan: Pembelian ATK', 'PAY-EG-003', '2026-12-04 19:32:50', '2026-12-04 19:32:50', '2026-12-04 19:32:50', NULL),
(16, 1, 24, 8, NULL, NULL, NULL, 'credit', 250000.00, 'Pembatalan pembayaran #7: Sudah dilakukan pembayaran PAY-EG-002', 'REV-PAY-7', '2026-12-04 19:34:31', '2026-12-04 19:34:31', '2026-12-04 19:34:31', 15);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cash_receipts`
--

CREATE TABLE `cash_receipts` (
  `id` bigint UNSIGNED NOT NULL,
  `cash_account_id` bigint UNSIGNED NOT NULL,
  `received_by` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cash_receipts`
--

INSERT INTO `cash_receipts` (`id`, `cash_account_id`, `received_by`, `amount`, `description`, `reference`, `received_at`, `created_at`, `updated_at`) VALUES
(2, 1, 24, 500000.00, 'Sisa kas operasional BBM', 'Kas Masuk', '2026-12-04 19:22:57', '2026-12-04 19:22:57', '2026-12-04 19:22:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cash_transfers`
--

CREATE TABLE `cash_transfers` (
  `id` bigint UNSIGNED NOT NULL,
  `source_account_id` bigint UNSIGNED NOT NULL,
  `destination_account_id` bigint UNSIGNED NOT NULL,
  `transferred_by` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `transferred_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cash_transfers`
--

INSERT INTO `cash_transfers` (`id`, `source_account_id`, `destination_account_id`, `transferred_by`, `amount`, `reference`, `description`, `transferred_at`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 24, 2000000.00, 'T-EG-001', 'Transfer Bank BCA ke kas operasional', '2026-12-04 19:25:17', '2026-12-04 19:25:17', '2026-12-04 19:25:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `divisions`
--

INSERT INTO `divisions` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Human Resource', 'Pengelolaan SDM', '2026-12-03 19:43:11', '2026-12-03 19:43:11'),
(2, 'Finance', 'Pengelolaan keuangan', '2026-12-03 19:43:43', '2026-12-03 19:43:43'),
(3, 'IT', 'Teknologi informasi', '2026-12-03 19:44:02', '2026-12-03 19:44:02'),
(4, 'Operasional', 'Kegiatan operasional', '2026-12-03 19:44:41', '2026-12-03 19:44:41'),
(5, 'Marketing', 'Mengelola Pemasaran', '2026-12-04 19:56:27', '2026-12-04 19:56:27'),
(6, 'Operations', 'Mengelola kegiatan operasional', '2026-12-04 19:57:01', '2026-12-04 19:57:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'ATK', 'Alat tulis dan perlengkapan kerja', '2026-12-03 19:47:36', '2026-12-04 20:01:25'),
(2, 'Transportasi', 'Biaya perjalanan dan transportasi', '2026-12-03 19:47:51', '2026-12-04 20:00:03'),
(3, 'Konsumsi Listrik dan Internet', 'Tagihan internet dan komunikasi', '2026-12-03 19:48:15', '2026-12-04 20:01:03'),
(4, 'Pemeliharaan Operasional Kantor', 'Kebutuhan sehari-hari kantor', '2026-12-03 19:48:24', '2026-12-04 20:00:46'),
(5, 'Konsumsi', 'Makanan dan minuman untuk kegiatan', '2026-12-04 19:58:31', '2026-12-04 19:58:31'),
(6, 'Perjalanan Dinas', 'Biaya perjalanan untuk keperluan pekerjaan', '2026-12-04 19:59:10', '2026-12-04 19:59:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_payments`
--

CREATE TABLE `expense_payments` (
  `id` bigint UNSIGNED NOT NULL,
  `expense_request_id` bigint UNSIGNED NOT NULL,
  `cash_account_id` bigint UNSIGNED NOT NULL,
  `paid_by` bigint UNSIGNED DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancelled_by` bigint UNSIGNED DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `active_expense_request_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_payments`
--

INSERT INTO `expense_payments` (`id`, `expense_request_id`, `cash_account_id`, `paid_by`, `amount`, `reference`, `paid_at`, `created_at`, `updated_at`, `cancelled_at`, `cancelled_by`, `cancellation_reason`, `active_expense_request_id`) VALUES
(5, 6, 1, 24, 750000.00, 'PAY-EG-001', '2026-12-04 19:20:14', '2026-12-04 19:20:14', '2026-12-04 19:20:14', NULL, NULL, NULL, 6),
(6, 7, 1, 24, 250000.00, 'PAY-EG-002', '2026-12-04 19:32:30', '2026-12-04 19:32:30', '2026-12-04 19:32:30', NULL, NULL, NULL, 7),
(7, 8, 1, 24, 250000.00, 'PAY-EG-003', '2026-12-04 19:32:50', '2026-12-04 19:32:50', '2026-12-04 19:34:31', '2026-12-04 19:34:31', 24, 'Sudah dilakukan pembayaran PAY-EG-002', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_requests`
--

CREATE TABLE `expense_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `requester_id` bigint UNSIGNED DEFAULT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `expense_category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_requests`
--

INSERT INTO `expense_requests` (`id`, `requester_id`, `division_id`, `expense_category_id`, `title`, `description`, `amount`, `status`, `submitted_at`, `created_at`, `updated_at`) VALUES
(6, 25, 1, 3, 'Pembayaran listrik', 'Pembayaran listrik bulanan', 750000.00, 'paid', '2026-12-04 19:12:54', '2026-12-04 19:12:54', '2026-12-04 19:20:14'),
(7, 22, 4, 1, 'Pembelian ATK', 'Pembelian pulpen dan spidol', 250000.00, 'paid', '2026-12-04 19:29:26', '2026-12-04 19:29:26', '2026-12-04 19:32:30'),
(8, 25, 1, 1, 'Pembelian ATK', 'Pembelian pulpen dan spidol', 250000.00, 'approved', '2026-12-04 19:30:52', '2026-12-04 19:30:52', '2026-12-04 19:34:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `expense_request_histories`
--

CREATE TABLE `expense_request_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `expense_request_id` bigint UNSIGNED NOT NULL,
  `actor_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `expense_request_histories`
--

INSERT INTO `expense_request_histories` (`id`, `expense_request_id`, `actor_id`, `action`, `notes`, `created_at`, `updated_at`) VALUES
(19, 6, 25, 'submitted', 'Pengajuan dibuat.', '2026-12-04 19:12:54', '2026-12-04 19:12:54'),
(20, 6, 23, 'approved', NULL, '2026-12-04 19:15:51', '2026-12-04 19:15:51'),
(21, 6, 24, 'paid', 'Referensi pembayaran: PAY-EG-001', '2026-12-04 19:20:14', '2026-12-04 19:20:14'),
(22, 7, 22, 'submitted', 'Pengajuan dibuat.', '2026-12-04 19:29:26', '2026-12-04 19:29:26'),
(23, 8, 25, 'submitted', 'Pengajuan dibuat.', '2026-12-04 19:30:52', '2026-12-04 19:30:52'),
(24, 8, 23, 'approved', NULL, '2026-12-04 19:31:46', '2026-12-04 19:31:46'),
(25, 7, 23, 'approved', NULL, '2026-12-04 19:31:51', '2026-12-04 19:31:51'),
(26, 7, 24, 'paid', 'Referensi pembayaran: PAY-EG-002', '2026-12-04 19:32:30', '2026-12-04 19:32:30'),
(27, 8, 24, 'paid', 'Referensi pembayaran: PAY-EG-003', '2026-12-04 19:32:50', '2026-12-04 19:32:50'),
(28, 8, 24, 'payment_cancelled', 'Sudah dilakukan pembayaran PAY-EG-002', '2026-12-04 19:34:31', '2026-12-04 19:34:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_03_135559_add_role_and_division_to_users_table', 1),
(6, '2026_12_03_143921_create_divisions_table', 1),
(7, '2026_12_03_144015_add_division_id_to_users_table', 1),
(8, '2026_12_04_000001_create_expense_categories_table', 2),
(9, '2026_12_04_000002_create_cash_accounts_table', 2),
(10, '2026_12_04_000003_create_financial_workflow_tables', 3),
(11, '2026_12_04_033521_create_audit_logs_table', 4),
(12, '2026_12_04_045118_add_cancellation_and_active_payment_tracking_to_financial_tables', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pemohon',
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `division`, `division_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(21, 'Administrator ETHES GATE', 'admin@ethesgate.test', 'admin', NULL, NULL, NULL, '$2y$12$KXfyrSRQjI9psB0KGrIp9uvmbIIpWIKezZ95GNhkjGaYjQFaLPWAO', NULL, '2026-12-03 19:38:04', '2026-12-03 19:38:04'),
(22, 'Andi Saputra', 'andi@ethesgate.test', 'pemohon', NULL, 4, NULL, '$2y$12$mTSIpoeqjx4aZbRheqaNM.CL0GWy1jz8ZgKkLlNzf6e9CXf45Ii9W', NULL, '2026-12-03 19:54:55', '2026-12-03 19:54:55'),
(23, 'Budi Santoso', 'budi@ethesgate.test', 'approver', NULL, 2, NULL, '$2y$12$NEjWYenmCdCifQdEZSwBteNcBCL2gPcugW3eM.J84SSQ7hU8Go0nS', NULL, '2026-12-03 19:56:23', '2026-12-03 19:56:23'),
(24, 'Citra Lestari', 'citra@ethesgate.test', 'finance', NULL, 4, NULL, '$2y$12$o9kdTW59zbYUh1XiWz0IsOFurCh5MCLvAxDdCUEI8FydpEHihJcVe', NULL, '2026-12-03 19:57:39', '2026-12-03 19:57:39'),
(25, 'Dina Putri', 'dina@ethesgate.test', 'pemohon', NULL, 1, NULL, '$2y$12$B58HXKXCnj5/LwrUKl4c2O2p6ukl07LCuPrY0aHMAIgyWuna/bLMi', NULL, '2026-12-03 19:59:50', '2026-12-03 19:59:50');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_activity_created_at_index` (`activity`,`created_at`);

--
-- Indeks untuk tabel `cash_accounts`
--
ALTER TABLE `cash_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cash_accounts_account_number_unique` (`account_number`);

--
-- Indeks untuk tabel `cash_ledger_entries`
--
ALTER TABLE `cash_ledger_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cash_ledger_entries_expense_payment_id_unique` (`expense_payment_id`),
  ADD UNIQUE KEY `cash_ledger_entries_cash_receipt_id_unique` (`cash_receipt_id`),
  ADD UNIQUE KEY `cash_ledger_entries_reversal_of_ledger_entry_id_unique` (`reversal_of_ledger_entry_id`),
  ADD KEY `cash_ledger_entries_actor_id_foreign` (`actor_id`),
  ADD KEY `cash_ledger_entries_expense_request_id_foreign` (`expense_request_id`),
  ADD KEY `cash_ledger_entries_cash_transfer_id_foreign` (`cash_transfer_id`),
  ADD KEY `cash_ledger_entries_cash_account_id_posted_at_index` (`cash_account_id`,`posted_at`);

--
-- Indeks untuk tabel `cash_receipts`
--
ALTER TABLE `cash_receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_receipts_cash_account_id_foreign` (`cash_account_id`),
  ADD KEY `cash_receipts_received_by_foreign` (`received_by`);

--
-- Indeks untuk tabel `cash_transfers`
--
ALTER TABLE `cash_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_transfers_source_account_id_foreign` (`source_account_id`),
  ADD KEY `cash_transfers_destination_account_id_foreign` (`destination_account_id`),
  ADD KEY `cash_transfers_transferred_by_foreign` (`transferred_by`);

--
-- Indeks untuk tabel `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `divisions_name_unique` (`name`);

--
-- Indeks untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_categories_name_unique` (`name`);

--
-- Indeks untuk tabel `expense_payments`
--
ALTER TABLE `expense_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_payments_active_expense_request_id_unique` (`active_expense_request_id`),
  ADD KEY `expense_payments_cash_account_id_foreign` (`cash_account_id`),
  ADD KEY `expense_payments_paid_by_foreign` (`paid_by`),
  ADD KEY `expense_payments_request_id_index` (`expense_request_id`),
  ADD KEY `expense_payments_cancelled_by_foreign` (`cancelled_by`);

--
-- Indeks untuk tabel `expense_requests`
--
ALTER TABLE `expense_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expense_requests_requester_id_foreign` (`requester_id`),
  ADD KEY `expense_requests_division_id_foreign` (`division_id`),
  ADD KEY `expense_requests_expense_category_id_foreign` (`expense_category_id`),
  ADD KEY `expense_requests_status_index` (`status`);

--
-- Indeks untuk tabel `expense_request_histories`
--
ALTER TABLE `expense_request_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expense_request_histories_expense_request_id_foreign` (`expense_request_id`),
  ADD KEY `expense_request_histories_actor_id_foreign` (`actor_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_division_id_foreign` (`division_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `cash_accounts`
--
ALTER TABLE `cash_accounts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `cash_ledger_entries`
--
ALTER TABLE `cash_ledger_entries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `cash_receipts`
--
ALTER TABLE `cash_receipts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `cash_transfers`
--
ALTER TABLE `cash_transfers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `expense_payments`
--
ALTER TABLE `expense_payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `expense_requests`
--
ALTER TABLE `expense_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `expense_request_histories`
--
ALTER TABLE `expense_request_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `cash_ledger_entries`
--
ALTER TABLE `cash_ledger_entries`
  ADD CONSTRAINT `cash_ledger_entries_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cash_ledger_entries_cash_account_id_foreign` FOREIGN KEY (`cash_account_id`) REFERENCES `cash_accounts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_ledger_entries_cash_receipt_id_foreign` FOREIGN KEY (`cash_receipt_id`) REFERENCES `cash_receipts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_ledger_entries_cash_transfer_id_foreign` FOREIGN KEY (`cash_transfer_id`) REFERENCES `cash_transfers` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_ledger_entries_expense_payment_id_foreign` FOREIGN KEY (`expense_payment_id`) REFERENCES `expense_payments` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_ledger_entries_expense_request_id_foreign` FOREIGN KEY (`expense_request_id`) REFERENCES `expense_requests` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_ledger_entries_reversal_of_ledger_entry_id_foreign` FOREIGN KEY (`reversal_of_ledger_entry_id`) REFERENCES `cash_ledger_entries` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `cash_receipts`
--
ALTER TABLE `cash_receipts`
  ADD CONSTRAINT `cash_receipts_cash_account_id_foreign` FOREIGN KEY (`cash_account_id`) REFERENCES `cash_accounts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_receipts_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `cash_transfers`
--
ALTER TABLE `cash_transfers`
  ADD CONSTRAINT `cash_transfers_destination_account_id_foreign` FOREIGN KEY (`destination_account_id`) REFERENCES `cash_accounts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_transfers_source_account_id_foreign` FOREIGN KEY (`source_account_id`) REFERENCES `cash_accounts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `cash_transfers_transferred_by_foreign` FOREIGN KEY (`transferred_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `expense_payments`
--
ALTER TABLE `expense_payments`
  ADD CONSTRAINT `expense_payments_active_expense_request_id_foreign` FOREIGN KEY (`active_expense_request_id`) REFERENCES `expense_requests` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `expense_payments_cancelled_by_foreign` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expense_payments_cash_account_id_foreign` FOREIGN KEY (`cash_account_id`) REFERENCES `cash_accounts` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `expense_payments_expense_request_id_foreign` FOREIGN KEY (`expense_request_id`) REFERENCES `expense_requests` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `expense_payments_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `expense_requests`
--
ALTER TABLE `expense_requests`
  ADD CONSTRAINT `expense_requests_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expense_requests_expense_category_id_foreign` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `expense_requests_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `expense_request_histories`
--
ALTER TABLE `expense_request_histories`
  ADD CONSTRAINT `expense_request_histories_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expense_request_histories_expense_request_id_foreign` FOREIGN KEY (`expense_request_id`) REFERENCES `expense_requests` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
