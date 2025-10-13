-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 15 sep. 2025 à 16:46
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `netzach`
--

-- --------------------------------------------------------

--
-- Structure de la table `dgi_factures`
--

CREATE TABLE `dgi_factures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_penjualan` int(10) UNSIGNED DEFAULT NULL,
  `nom_client` varchar(255) NOT NULL,
  `ifuclient` varchar(255) DEFAULT NULL,
  `numero_client` varchar(255) NOT NULL,
  `operator` varchar(255) NOT NULL,
  `total` varchar(255) NOT NULL,
  `tva` varchar(255) NOT NULL,
  `totalHt` varchar(255) NOT NULL,
  `code_MeCeF_DGI` varchar(255) NOT NULL,
  `nim` varchar(255) NOT NULL,
  `counters` varchar(255) NOT NULL,
  `date_time` varchar(255) NOT NULL,
  `qr_code` varchar(255) NOT NULL,
  `type_facture` varchar(255) NOT NULL,
  `avoir_genere` tinyint(1) NOT NULL DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `dgi_factures`
--

INSERT INTO `dgi_factures` (`id`, `id_penjualan`, `nom_client`, `ifuclient`, `numero_client`, `operator`, `total`, `tva`, `totalHt`, `code_MeCeF_DGI`, `nim`, `counters`, `date_time`, `qr_code`, `type_facture`, `avoir_genere`, `uid`, `created_at`, `updated_at`) VALUES
(10, NULL, 'Client Passager', NULL, '', 'Netzach', '200', '31', '169', 'TEST-HDLZ-MYUS-6U4C-5HQU-O4RO', 'TS01002358', '232/281 FV', '05/03/2025 18:46:36', 'F;TS01002358;TESTHDLZMYUS6U4C5HQUO4RO;1201300183009;20250305184636', 'FV', 0, NULL, '2025-03-05 17:46:36', '2025-03-05 17:46:36'),
(11, NULL, 'Client Passager', NULL, '', 'Netzach', '200', '31', '169', 'TEST-V5XR-YDOJ-J3HC-VSMZ-I4MK', 'TS01002358', '233/282 FV', '06/03/2025 12:14:29', 'F;TS01002358;TESTV5XRYDOJJ3HCVSMZI4MK;1201300183009;20250306121429', 'FV', 0, NULL, '2025-03-06 11:14:29', '2025-03-06 11:14:29'),
(12, NULL, 'Client Passager', NULL, '', 'Netzach', '200', '31', '169', 'TEST-IBUL-5NES-5LUZ-6SIJ-IQS2', 'TS01002358', '235/284 FV', '07/03/2025 11:09:19', 'F;TS01002358;TESTIBUL5NES5LUZ6SIJIQS2;1201300183009;20250307110919', 'FV', 0, NULL, '2025-03-07 10:09:19', '2025-03-07 10:09:19'),
(13, NULL, 'Client Passager', NULL, '', 'Netzach', '800', '122', '678', 'TEST-DX3B-DCXX-LC3Y-QJMK-ATZS', 'TS01002358', '236/285 FV', '07/03/2025 11:14:00', 'F;TS01002358;TESTDX3BDCXXLC3YQJMKATZS;1201300183009;20250307111400', 'FV', 0, NULL, '2025-03-07 10:14:00', '2025-03-07 10:14:00'),
(14, NULL, 'Client Passager', NULL, '', 'Netzach', '400', '61', '339', 'TEST-RSQC-3D33-JDNR-3HZC-DDVR', 'TS01002358', '237/286 FV', '07/03/2025 11:51:20', 'F;TS01002358;TESTRSQC3D33JDNR3HZCDDVR;1201300183009;20250307115120', 'FV', 0, NULL, '2025-03-07 10:51:20', '2025-03-07 10:51:20'),
(15, NULL, 'Client Passager', NULL, '', 'Netzach', '200', '31', '169', 'TEST-OSTN-S5A5-2RX5-JVFO-ATKI', 'TS01002358', '247/296 FV', '25/04/2025 14:50:43', 'F;TS01002358;TESTOSTNS5A52RX5JVFOATKI;1201300183009;20250425145043', 'FV', 0, NULL, '2025-04-25 13:50:43', '2025-04-25 13:50:43'),
(16, NULL, 'Client Passager', NULL, '', 'Netzach', '2400', '366', '2034', 'TEST-IIXL-Z7EF-ELWO-AS2J-QCY4', 'TS01002358', '248/297 FV', '25/04/2025 14:51:34', 'F;TS01002358;TESTIIXLZ7EFELWOAS2JQCY4;1201300183009;20250425145134', 'FV', 0, NULL, '2025-04-25 13:51:34', '2025-04-25 13:51:34'),
(17, NULL, 'Kili', NULL, '97100517', 'Netzach', '200', '31', '169', 'TEST-TALM-KACP-FJJK-URRM-P37J', 'TS01002358', '548/603 FV', '15/09/2025 14:52:29', 'F;TS01002358;TESTTALMKACPFJJKURRMP37J;1201300183009;20250915145229', 'FV', 0, NULL, '2025-09-15 12:52:29', '2025-09-15 12:52:29'),
(18, 19, 'Mr Gerardo', '', '96666792', 'Netzach', '200', '31', '169', 'TEST-H5LA-ODGS-F3VA-5TWY-BDCD', 'TS01002358', '549/604 FV', '15/09/2025 15:26:17', 'F;TS01002358;TESTH5LAODGSF3VA5TWYBDCD;1201300183009;20250915152617', 'FV', 0, 'e5cee678-ca3c-4acb-a8de-b7ee41b38d62', '2025-09-15 13:26:16', '2025-09-15 13:26:16'),
(19, 20, 'Kili', '', '97100517', 'Netzach', '200', '31', '169', 'TEST-DJZC-DKS5-SAPB-SUIO-F3VA', 'TS01002358', '550/606 FV', '15/09/2025 15:34:52', 'F;TS01002358;TESTDJZCDKS5SAPBSUIOF3VA;1201300183009;20250915153452', 'FV', 0, 'c0430d0b-2707-4355-983b-396e2b4f890e', '2025-09-15 13:34:51', '2025-09-15 13:34:51'),
(20, 21, 'Kili', '', '97100517', 'Netzach', '200', '31', '169', 'TEST-N6FP-JCXU-UMXV-LQMQ-6WXY', 'TS01002358', '551/608 FV', '15/09/2025 15:37:18', 'F;TS01002358;TESTN6FPJCXUUMXVLQMQ6WXY;1201300183009;20250915153718', 'FV', 0, '6ed1765b-9e0d-4b1d-82bd-c3f8ea83f172', '2025-09-15 13:37:17', '2025-09-15 13:37:17'),
(21, 22, 'Mr Gerardo', '', '96666792', 'Netzach', '200', '31', '169', 'TEST-FDHV-DFHU-WXWB-UE7K-GG2W', 'TS01002358', '552/610 FV', '15/09/2025 15:40:22', 'F;TS01002358;TESTFDHVDFHUWXWBUE7KGG2W;1201300183009;20250915154022', 'FV', 1, '0f9f3530-5387-494f-ba9b-a4463e4a9e1c', '2025-09-15 13:40:21', '2025-09-15 13:40:21'),
(22, 23, 'Mr Gerardo', '', '96666792', 'Netzach', '200', '31', '169', 'TEST-ZBKX-JLKP-V74X-HJVT-VZSY', 'TS01002358', '553/612 FV', '15/09/2025 15:45:09', 'F;TS01002358;TESTZBKXJLKPV74XHJVTVZSY;1201300183009;20250915154509', 'FV', 1, '6874b648-5138-416b-b765-b00d66fa6e79', '2025-09-15 13:45:08', '2025-09-15 13:45:08');

-- --------------------------------------------------------

--
-- Structure de la table `dgi_facture_details`
--

CREATE TABLE `dgi_facture_details` (
  `id` int(5) NOT NULL,
  `nom_produit` varchar(50) NOT NULL,
  `quantity` int(10) NOT NULL,
  `price` int(10) NOT NULL,
  `total` int(10) NOT NULL,
  `dgi_facture_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dgi_facture_details`
--

INSERT INTO `dgi_facture_details` (`id`, `nom_produit`, `quantity`, `price`, `total`, `dgi_facture_id`) VALUES
(7, 'Cake', 1, 200, 200, 10),
(8, 'Cake', 1, 200, 200, 11),
(9, 'Cake', 1, 200, 200, 12),
(10, 'Cake', 4, 200, 800, 13),
(11, 'Cake', 2, 200, 400, 14),
(12, 'Cake', 1, 200, 200, 15),
(13, 'Cake', 12, 200, 2400, 16),
(14, 'Cake', 1, 200, 200, 17),
(15, 'Cake', 1, 200, 200, 18),
(16, 'Cake', 1, 200, 200, 19),
(17, 'Cake', 1, 200, 200, 20),
(18, 'Cake', 1, 200, 200, 21),
(19, 'Cake', 1, 200, 200, 22);

-- --------------------------------------------------------

--
-- Structure de la table `facture_avoir`
--

CREATE TABLE `facture_avoir` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dgi_facture_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nom_client` varchar(255) NOT NULL,
  `numero_client` varchar(255) DEFAULT NULL,
  `ifuclient` varchar(255) DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tva` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `code_MeCeF_DGI` varchar(255) DEFAULT NULL,
  `nim` varchar(255) DEFAULT NULL,
  `counters` varchar(255) DEFAULT NULL,
  `date_time` datetime DEFAULT NULL,
  `qr_code` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `facture_avoir`
--

INSERT INTO `facture_avoir` (`id`, `dgi_facture_id`, `nom_client`, `numero_client`, `ifuclient`, `operator`, `total`, `tva`, `total_ht`, `code_MeCeF_DGI`, `nim`, `counters`, `date_time`, `qr_code`, `created_at`, `updated_at`) VALUES
(1, 19, 'Kili', '97100517', '', 'Netzach', 200.00, 31.00, 169.00, 'TEST-WGUG-VDG6-FEPQ-IMWJ-RMP6', 'TS01002358', '52/607 FA', '2025-09-15 15:35:17', 'F;TS01002358;TESTWGUGVDG6FEPQIMWJRMP6;1201300183009;20250915153517', '2025-09-15 14:35:17', '2025-09-15 13:35:16'),
(2, 20, 'Kili', '97100517', '', 'Netzach', 200.00, 31.00, 169.00, 'TEST-KCQQ-QUP2-5IBO-OU3B-KA4N', 'TS01002358', '53/609 FA', '2025-09-15 15:38:42', 'F;TS01002358;TESTKCQQQUP25IBOOU3BKA4N;1201300183009;20250915153842', '2025-09-15 14:38:42', '2025-09-15 13:38:41'),
(3, 21, 'Mr Gerardo', '96666792', '', 'Netzach', 200.00, 31.00, 169.00, 'TEST-ACR4-IHWN-ASTX-EMN7-INHN', 'TS01002358', '54/611 FA', '2025-09-15 15:40:43', 'F;TS01002358;TESTACR4IHWNASTXEMN7INHN;1201300183009;20250915154043', '2025-09-15 14:40:43', '2025-09-15 13:40:42'),
(4, 22, 'Mr Gerardo', '96666792', '', 'Netzach', 200.00, 31.00, 169.00, 'TEST-RGLJ-2PK7-DLTG-Y23F-3KDX', 'TS01002358', '55/613 FA', '2025-09-15 15:45:27', 'F;TS01002358;TESTRGLJ2PK7DLTGY23F3KDX;1201300183009;20250915154527', '2025-09-15 14:45:27', '2025-09-15 13:45:26');

-- --------------------------------------------------------

--
-- Structure de la table `facture_avoir_details`
--

CREATE TABLE `facture_avoir_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `facture_avoir_id` bigint(20) UNSIGNED NOT NULL,
  `nom_produit` varchar(255) NOT NULL,
  `categorie` varchar(255) DEFAULT NULL,
  `taxGroup` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `quantity` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `facture_avoir_details`
--

INSERT INTO `facture_avoir_details` (`id`, `facture_avoir_id`, `nom_produit`, `categorie`, `taxGroup`, `price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(1, 2, 'Cake', NULL, 'B', 200.00, 1.00, 200.00, '2025-09-15 13:38:41', '2025-09-15 13:38:41'),
(2, 3, 'Cake', NULL, 'B', 200.00, 1.00, 200.00, '2025-09-15 13:40:42', '2025-09-15 13:40:42'),
(3, 4, 'Cake', NULL, 'B', 200.00, 1.00, 200.00, '2025-09-15 13:45:26', '2025-09-15 13:45:26');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Gâteaux', '2025-02-26 14:05:05', '2025-02-26 14:05:05');

-- --------------------------------------------------------

--
-- Structure de la table `member`
--

CREATE TABLE `member` (
  `id_member` int(10) UNSIGNED NOT NULL,
  `kode_member` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `member`
--

INSERT INTO `member` (`id_member`, `kode_member`, `nama`, `alamat`, `telepon`, `created_at`, `updated_at`) VALUES
(2, '00001', 'Kili', 'Calavi tokans', '97100517', '2024-10-20 18:40:48', '2024-11-01 22:35:59'),
(3, '00002', 'Mr Gerardo', 'Godome', '96666792', '2024-11-04 18:42:34', '2024-11-04 18:42:34');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2021_03_05_194740_tambah_kolom_baru_to_users_table', 1),
(7, '2021_03_05_195441_buat_kategori_table', 1),
(8, '2021_03_05_195949_buat_produk_table', 1),
(9, '2021_03_05_200515_buat_member_table', 1),
(10, '2021_03_05_200706_buat_supplier_table', 1),
(11, '2021_03_05_200841_buat_pembelian_table', 1),
(12, '2021_03_05_200845_buat_pembelian_detail_table', 1),
(13, '2021_03_05_200853_buat_penjualan_table', 1),
(14, '2021_03_05_200858_buat_penjualan_detail_table', 1),
(15, '2021_03_05_200904_buat_setting_table', 1),
(16, '2021_03_05_201756_buat_pengeluaran_table', 1),
(17, '2021_03_11_225128_create_sessions_table', 1),
(18, '2021_03_24_115009_tambah_foreign_key_to_produk_table', 1),
(19, '2021_03_24_131829_tambah_kode_produk_to_produk_table', 1),
(20, '2021_05_08_220315_tambah_diskon_to_setting_table', 1),
(21, '2021_05_09_124745_edit_id_member_to_penjualan_table', 1),
(22, '2024_06_27_161220_create_dgi_factures_table', 1),
(23, '2024_07_04_080313_seed--', 1),
(24, '2024_08_06_115143_create_newsletters_table', 2),
(25, '2025_05_17_224316_add_ifuclient_to_dgi_factures_table', 3),
(26, '2025_08_28_092325_add_uid_and_id_penjualan_to_dgi_factures_table', 3),
(27, '2025_08_28_151522_add_avoir_genere_to_dgi_factures_table', 3),
(28, '2025_08_28_154130_create_facture_avoir_table', 3),
(29, '2025_08_28_154228_create_facture_avoir_details_table', 3),
(30, '2025_09_15_141555_add_facture_normaliser_to_penjualan_table', 4);

-- --------------------------------------------------------

--
-- Structure de la table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(10) UNSIGNED NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `total_item` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `diskon` tinyint(4) NOT NULL DEFAULT 0,
  `bayar` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pembelian_detail`
--

CREATE TABLE `pembelian_detail` (
  `id_pembelian_detail` int(10) UNSIGNED NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga_beli` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id_pengeluaran` int(10) UNSIGNED NOT NULL,
  `deskripsi` text NOT NULL,
  `nominal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id_pengeluaran`, `deskripsi`, `nominal`, `created_at`, `updated_at`) VALUES
(1, 'robe pour ma femme', 50000, '2025-02-26 14:12:33', '2025-02-26 14:12:33');

-- --------------------------------------------------------

--
-- Structure de la table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(10) UNSIGNED NOT NULL,
  `id_member` int(11) DEFAULT NULL,
  `total_item` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `diskon` int(11) NOT NULL DEFAULT 0,
  `bayar` int(11) NOT NULL DEFAULT 0,
  `diterima` int(11) NOT NULL DEFAULT 0,
  `facture_normaliser` tinyint(1) NOT NULL DEFAULT 0,
  `id_user` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_member`, `total_item`, `total_harga`, `diskon`, `bayar`, `diterima`, `facture_normaliser`, `id_user`, `created_at`, `updated_at`) VALUES
(1, NULL, 0, 0, 0, 0, 0, 0, 7, '2025-02-26 13:45:02', '2025-02-26 13:45:02'),
(2, NULL, 2, 360, 0, 360, 1000, 0, 3, '2025-02-26 14:15:52', '2025-02-26 14:18:58'),
(3, NULL, 0, 0, 0, 0, 0, 0, 2, '2025-02-26 14:45:41', '2025-02-26 14:45:41'),
(4, NULL, 0, 0, 0, 0, 0, 0, 2, '2025-02-26 14:45:54', '2025-02-26 14:45:54'),
(5, NULL, 0, 0, 0, 0, 0, 0, 3, '2025-03-05 14:48:10', '2025-03-05 14:48:10'),
(6, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-05 16:56:15', '2025-03-05 16:57:14'),
(7, NULL, 3, 540, 0, 540, 2000, 0, 3, '2025-03-05 17:07:07', '2025-03-05 17:08:00'),
(8, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-05 17:09:19', '2025-03-05 17:09:33'),
(9, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-05 17:33:41', '2025-03-05 17:41:57'),
(10, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-05 17:33:49', '2025-03-05 17:33:59'),
(11, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-05 17:44:22', '2025-03-05 17:44:31'),
(12, NULL, 1, 180, 0, 180, 500, 0, 3, '2025-03-06 11:14:10', '2025-03-06 11:14:22'),
(13, NULL, 1, 180, 0, 180, 200, 0, 3, '2025-03-07 10:08:48', '2025-03-07 10:09:07'),
(14, NULL, 4, 720, 0, 720, 1000, 0, 3, '2025-03-07 10:12:20', '2025-03-07 10:13:50'),
(15, NULL, 2, 360, 0, 360, 400, 0, 3, '2025-03-07 10:50:10', '2025-03-07 10:51:13'),
(16, NULL, 0, 0, 0, 0, 0, 0, 3, '2025-04-25 07:48:45', '2025-04-25 07:48:45'),
(17, NULL, 12, 2400, 0, 2400, 10000, 0, 3, '2025-04-25 13:50:30', '2025-04-25 13:51:11'),
(18, 2, 1, 180, 0, 180, 200, 0, 3, '2025-09-15 12:51:48', '2025-09-15 12:52:12'),
(19, 3, 1, 180, 0, 180, 200, 1, 3, '2025-09-15 13:25:47', '2025-09-15 13:26:16'),
(20, 2, 1, 180, 0, 180, 180, 1, 3, '2025-09-15 13:34:26', '2025-09-15 13:34:51'),
(21, 2, 1, 180, 0, 180, 180, 1, 3, '2025-09-15 13:36:55', '2025-09-15 13:37:17'),
(22, 3, 1, 180, 0, 180, 180, 1, 3, '2025-09-15 13:39:13', '2025-09-15 13:40:21'),
(23, 3, 1, 180, 0, 180, 180, 1, 3, '2025-09-15 13:44:41', '2025-09-15 13:45:08');

-- --------------------------------------------------------

--
-- Structure de la table `penjualan_detail`
--

CREATE TABLE `penjualan_detail` (
  `id_penjualan_detail` int(10) UNSIGNED NOT NULL,
  `id_penjualan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `harga_jual` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `diskon` int(11) NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `penjualan_detail`
--

INSERT INTO `penjualan_detail` (`id_penjualan_detail`, `id_penjualan`, `id_produk`, `harga_jual`, `jumlah`, `diskon`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 200, 2, 0, 360, '2025-02-26 14:16:48', '2025-02-26 14:18:58'),
(2, 4, 1, 200, 1, 10, 180, '2025-02-26 14:47:18', '2025-02-26 14:47:18'),
(3, 6, 1, 200, 1, 0, 180, '2025-03-05 16:56:26', '2025-03-05 16:57:14'),
(4, 7, 1, 200, 3, 0, 540, '2025-03-05 17:07:11', '2025-03-05 17:08:00'),
(5, 8, 1, 200, 1, 0, 180, '2025-03-05 17:09:24', '2025-03-05 17:09:33'),
(6, 10, 1, 200, 1, 0, 180, '2025-03-05 17:33:53', '2025-03-05 17:33:59'),
(7, 9, 1, 200, 1, 0, 180, '2025-03-05 17:41:50', '2025-03-05 17:41:57'),
(8, 11, 1, 200, 1, 0, 180, '2025-03-05 17:44:26', '2025-03-05 17:44:31'),
(9, 12, 1, 200, 1, 0, 180, '2025-03-06 11:14:14', '2025-03-06 11:14:22'),
(10, 13, 1, 200, 1, 0, 180, '2025-03-07 10:08:59', '2025-03-07 10:09:07'),
(11, 14, 1, 200, 4, 0, 720, '2025-03-07 10:12:26', '2025-03-07 10:13:50'),
(12, 15, 1, 200, 2, 0, 360, '2025-03-07 10:50:15', '2025-03-07 10:51:13'),
(13, 16, 1, 200, 15, 10, 2700, '2025-04-25 07:48:56', '2025-04-25 07:49:15'),
(14, 17, 1, 200, 12, 0, 2400, '2025-04-25 13:50:34', '2025-04-25 13:51:00'),
(15, 18, 1, 200, 1, 0, 180, '2025-09-15 12:51:59', '2025-09-15 12:52:12'),
(16, 19, 1, 200, 1, 0, 180, '2025-09-15 13:25:54', '2025-09-15 13:26:04'),
(17, 20, 1, 200, 1, 0, 180, '2025-09-15 13:34:32', '2025-09-15 13:34:42'),
(18, 21, 1, 200, 1, 0, 180, '2025-09-15 13:37:01', '2025-09-15 13:37:09'),
(19, 22, 1, 200, 1, 0, 180, '2025-09-15 13:39:59', '2025-09-15 13:40:11'),
(20, 23, 1, 200, 1, 0, 180, '2025-09-15 13:44:48', '2025-09-15 13:44:57');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(10) UNSIGNED NOT NULL,
  `id_kategori` int(10) UNSIGNED NOT NULL,
  `kode_produk` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `harga_beli` int(11) NOT NULL,
  `diskon` tinyint(4) NOT NULL DEFAULT 0,
  `harga_jual` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `taxe` char(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `kode_produk`, `nama_produk`, `merk`, `harga_beli`, `diskon`, `harga_jual`, `stok`, `taxe`, `created_at`, `updated_at`) VALUES
(1, 1, 'P000001', 'Cake', NULL, 100, 10, 200, 30, 'B', '2025-02-26 14:07:39', '2025-09-15 13:44:57');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Kxn5F2PI8GuR3Vg45A5wnhDZQMI4vEtxEHNz7Fd1', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiVnhSa1hwRGlHYm5KUjNTRE01TFFBMmFGYkRtNlJuc3JMQ1RtTExmaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mYWN0dXJlLWF2b2lyL2dlbmVyZXIvMjMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTAkckdCSDd2Tjk1a2RDWGhiMWFhdHNRdUFBTXN4eTFEa0dUbUpzNEpFaG9SNUZXTHRTeUVDdUMiO3M6MTI6ImlkX3Blbmp1YWxhbiI7aToyMztzOjE0OiJpZF9kZ2lfZmFjdHVyZSI7aToyMjtzOjE2OiJpZF9mYWN0dXJlX2F2b2lyIjtpOjQ7fQ==', 1757947527);

-- --------------------------------------------------------

--
-- Structure de la table `setting`
--

CREATE TABLE `setting` (
  `id_setting` int(10) UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(255) NOT NULL,
  `tipe_nota` tinyint(4) NOT NULL,
  `diskon` smallint(6) NOT NULL DEFAULT 0,
  `path_logo` varchar(255) NOT NULL,
  `path_kartu_member` varchar(255) NOT NULL,
  `ifu` char(50) DEFAULT NULL,
  `dgi_token` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `setting`
--

INSERT INTO `setting` (`id_setting`, `nama_perusahaan`, `alamat`, `telepon`, `tipe_nota`, `diskon`, `path_logo`, `path_kartu_member`, `ifu`, `dgi_token`, `created_at`, `updated_at`) VALUES
(1, 'Netzach', 'Abomey - Calavi - Tokan', '+229 96959451', 1, 0, '/img/logo-20240704085716.png', '/img/member.png', '1201300183009', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1bmlxdWVfbmFtZSI6IjEyMDEzMDAxODMwMDl8VFMwMTAwMjM1OCIsInJvbGUiOiJUYXhwYXllciIsIm5iZiI6MTcwNTkzNjAwMiwiZXhwIjoxOTg4MDYwNDAwLCJpYXQiOjE3MDU5MzYwMDIsImlzcyI6ImltcG90cy5iaiIsImF1ZCI6ImltcG90cy5iaiJ9.sKICAW_ZuuYKa29CEbMuGNjZjyIZ6uQrE1Crk8jgidA', NULL, '2024-07-04 07:57:16');

-- --------------------------------------------------------

--
-- Structure de la table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(10) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `level` tinyint(4) NOT NULL DEFAULT 0,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'caissier'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `foto`, `level`, `two_factor_secret`, `two_factor_recovery_codes`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Administrateur', 'admin@mail.com', NULL, '$2y$10$L9hTnLTKjnGU.nusOdY0Zek.E25o1J95hhctXWCgHPC9htTaVufZG', '/img/logo-20240704085348.jpg', 1, NULL, NULL, NULL, NULL, NULL, '2024-07-04 07:06:09', '2024-11-01 21:45:49', 'admin'),
(2, 'Caissier1', 'caissier1@mail.com', NULL, '$2y$10$rGBH7vN95kdCXhb1aatsQuAAMsxy1DkGTmJs4JEhoR5FWLtSyECuC', '/img/user.png', 2, NULL, NULL, NULL, NULL, NULL, '2024-07-04 07:06:10', '2024-07-04 07:06:10', 'caissier'),
(3, 'Netzach', 'netzach@mail.com', NULL, '$2y$10$rGBH7vN95kdCXhb1aatsQuAAMsxy1DkGTmJs4JEhoR5FWLtSyECuC', '/img/logo-20240704085348.jpg', 1, NULL, NULL, NULL, NULL, NULL, '2024-07-04 07:06:09', '2024-07-05 14:46:43', 'admin'),
(4, 'Magasinier', 'magasinier@mail.com', NULL, '$2y$10$JHvicPLDix9xfDTjNnAtTeLGzqvybwc7VhZwlAzfcXMLeTn7x0k9i', '/img/user.png', 1, NULL, NULL, NULL, NULL, NULL, '2024-10-15 15:46:48', '2024-10-15 15:46:48', 'magasinier'),
(6, 'Angele LOKOSSI', 'angele@gmail.com', NULL, '$2y$10$27y3MPQwVygSO3Ozi/13Pec9DQUTi094hIAKKrwiWoYZmWT1UDpty', '/img/user.png', 2, NULL, NULL, NULL, NULL, NULL, '2024-11-04 19:31:28', '2024-11-04 19:38:01', 'caissier'),
(7, 'Admin', 'admin123@mail.com', NULL, '$2y$10$ucHQfDomkbpnmXRCRYhHFupcyF5DSbIEORN6bGn5/dSq2Y1cq0SrS', '/img/user.png', 2, NULL, NULL, NULL, NULL, NULL, '2025-02-26 13:43:40', '2025-02-26 13:43:40', 'caissier'),
(8, 'adminxp', 'adminxp@gmail.com', NULL, '$2y$10$Q6tWFHY5Q.rBJo686tt16uorR3CuHDsAT88BKO3WJNCohOIgE.tmS', NULL, 0, NULL, NULL, NULL, NULL, NULL, '2025-09-09 20:03:18', '2025-09-09 20:03:18', 'caissier');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `dgi_factures`
--
ALTER TABLE `dgi_factures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dgi_factures_id_penjualan_foreign` (`id_penjualan`);

--
-- Index pour la table `dgi_facture_details`
--
ALTER TABLE `dgi_facture_details`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `facture_avoir`
--
ALTER TABLE `facture_avoir`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facture_avoir_dgi_facture_id_foreign` (`dgi_facture_id`);

--
-- Index pour la table `facture_avoir_details`
--
ALTER TABLE `facture_avoir_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facture_avoir_details_facture_avoir_id_foreign` (`facture_avoir_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `kategori_nama_kategori_unique` (`nama_kategori`);

--
-- Index pour la table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id_member`),
  ADD UNIQUE KEY `member_kode_member_unique` (`kode_member`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Index pour la table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Index pour la table `pembelian_detail`
--
ALTER TABLE `pembelian_detail`
  ADD PRIMARY KEY (`id_pembelian_detail`);

--
-- Index pour la table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`);

--
-- Index pour la table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`);

--
-- Index pour la table `penjualan_detail`
--
ALTER TABLE `penjualan_detail`
  ADD PRIMARY KEY (`id_penjualan_detail`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `produk_nama_produk_unique` (`nama_produk`),
  ADD UNIQUE KEY `produk_kode_produk_unique` (`kode_produk`),
  ADD KEY `produk_id_kategori_foreign` (`id_kategori`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id_setting`);

--
-- Index pour la table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `dgi_factures`
--
ALTER TABLE `dgi_factures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `dgi_facture_details`
--
ALTER TABLE `dgi_facture_details`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `facture_avoir`
--
ALTER TABLE `facture_avoir`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `facture_avoir_details`
--
ALTER TABLE `facture_avoir_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `member`
--
ALTER TABLE `member`
  MODIFY `id_member` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pembelian_detail`
--
ALTER TABLE `pembelian_detail`
  MODIFY `id_pembelian_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id_pengeluaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `penjualan_detail`
--
ALTER TABLE `penjualan_detail`
  MODIFY `id_penjualan_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `setting`
--
ALTER TABLE `setting`
  MODIFY `id_setting` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `dgi_factures`
--
ALTER TABLE `dgi_factures`
  ADD CONSTRAINT `dgi_factures_id_penjualan_foreign` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE SET NULL;

--
-- Contraintes pour la table `facture_avoir`
--
ALTER TABLE `facture_avoir`
  ADD CONSTRAINT `facture_avoir_dgi_facture_id_foreign` FOREIGN KEY (`dgi_facture_id`) REFERENCES `dgi_factures` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `facture_avoir_details`
--
ALTER TABLE `facture_avoir_details`
  ADD CONSTRAINT `facture_avoir_details_facture_avoir_id_foreign` FOREIGN KEY (`facture_avoir_id`) REFERENCES `facture_avoir` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
