-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 03, 2026 at 10:03 AM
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
-- Database: `db_bpbd`
--

-- --------------------------------------------------------

--
-- Table structure for table `bencana`
--

CREATE TABLE `bencana` (
  `id` int(11) NOT NULL,
  `jenis_bencana` varchar(100) NOT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `storage_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bencana`
--

INSERT INTO `bencana` (`id`, `jenis_bencana`, `nama_file`, `storage_path`, `created_at`) VALUES
(16, 'Tsunami', '69a657444b379-tsunami.tif', 'uploads/shapefiles/geotiff/69a657444b379-tsunami.tif', '2026-03-03 03:36:24'),
(25, 'Tanah Longsor', '6aa7877d435f2-indeks bahaya tanah longsor.tif', 'uploads/shapefiles/geotiff/6aa7877d435f2-indeks bahaya tanah longsor.tif', '2026-09-14 05:33:36'),
(26, 'Banjir', '6aa78767654ff-indeks bahaya banjir.tif', 'uploads/shapefiles/geotiff/6aa78767654ff-indeks bahaya banjir.tif', '2026-09-14 05:33:48'),
(27, 'Gempa Bumi', '6aa78771e91cd-indeks bahaya gempabumi.tif', 'uploads/shapefiles/geotiff/6aa78771e91cd-indeks bahaya gempabumi.tif', '2026-09-14 05:34:06'),
(28, 'Banjir Bandang', '6abc52e4ef29c-indeks_bahaya_banjir_bandang.tif', 'uploads/shapefiles/geotiff/6abc52e4ef29c-indeks_bahaya_banjir_bandang.tif', '2026-09-29 23:55:16'),
(29, 'Cuaca Ekstrem', '6abc52f1e40f1-indeks_bahaya_cuaca_ekstrim.tif', 'uploads/shapefiles/geotiff/6abc52f1e40f1-indeks_bahaya_cuaca_ekstrim.tif', '2026-09-29 23:56:41'),
(30, 'Kebakaran Hutan dan Lahan', '6abc530818f51-indeks bahaya kahutla.tif', 'uploads/shapefiles/geotiff/6abc530818f51-indeks bahaya kahutla.tif', '2026-09-29 23:56:52'),
(31, 'Kekeringan', '6abc5311ef431-indeks bahaya kekeringan.tif', 'uploads/shapefiles/geotiff/6abc5311ef431-indeks bahaya kekeringan.tif', '2026-09-29 23:57:01'),
(32, 'Gelombang Ekstrem dan Abrasi', '6abc52fdabd07-indeks_bahaya_gelombang_ekstrim_dan_abrasi.tif', 'uploads/shapefiles/geotiff/6abc52fdabd07-indeks_bahaya_gelombang_ekstrim_dan_abrasi.tif', '2026-09-29 23:57:51'),
(33, 'Likuefaksi', '6abc705c07a03-indeks bahaya likuefaksi.tif', 'uploads/shapefiles/geotiff/6abc705c07a03-indeks bahaya likuefaksi.tif', '2026-09-30 02:12:37');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar_path` varchar(255) DEFAULT NULL,
  `dokumen_path` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carousel`
--

CREATE TABLE `carousel` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokumen`
--

CREATE TABLE `dokumen` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `gambar_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gambar_struktur`
--

CREATE TABLE `gambar_struktur` (
  `id` int(11) NOT NULL,
  `path_gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gambar_struktur`
--

INSERT INTO `gambar_struktur` (`id`, `path_gambar`) VALUES
(1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kelurahan`
--

CREATE TABLE `kelurahan` (
  `id` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `storage_path` varchar(255) NOT NULL,
  `upload_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `demografi_data` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelurahan`
--

INSERT INTO `kelurahan` (`id`, `nama_file`, `storage_path`, `upload_timestamp`, `demografi_data`) VALUES
(3, '693c145e2dd05-kelurahan_bitung.zip', 'uploads/shapefiles/kelurahan/693c145e2dd05-kelurahan_bitung.zip', '2025-12-12 13:10:54', '{\"Pasir Panjang\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Dorbolaang\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Tanjung Merah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Paudean\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Sagerat Weru Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Batulubang\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Sagerat\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Papusungan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kelapa Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Wangurer\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Bawah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Weru Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pancuran\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Manembo-nembo Tengah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Manembo-nembo\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Mawali\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Sagerat Weru Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Weru Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Atas\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Wangurer timur\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Manembo-nembo Atas\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Bitung Barat Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pateten Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Bitung Timur\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Aertembaga Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pateten Tiga\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pateten Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Permai\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pintukota\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Girian Indah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Batukota\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Tendeki\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Winenet Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Gunung Woka\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pinokalan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Wangurer Barat\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Wangurer Utara\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kekenturan Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Madidir Weru\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kareko\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Madidir Ure\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Madidir Unet\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kakenturan Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Paceda\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Posokan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pakadoodan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kadoodan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Winenet Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Bitung Tengah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Bitung Barat Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Tewaan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kumeresot\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Tandurusa\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Danowudu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Makawidey\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Aertembaga Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Motto\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Binuang\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pinangunian\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Apela Satu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Apela Dua\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Nusu\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Duasadara\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Kasawari\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Lirang\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Karondoran\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Pinasungkulan\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Batuputih Bawah\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0},\"Batuputih Atas\":{\"jumlah_kk\":0,\"jumlah_laki_laki\":0,\"jumlah_perempuan\":0,\"jumlah_anak_anak\":0,\"jumlah_lansia\":0,\"jumlah_disabilitas\":0}}');

-- --------------------------------------------------------

--
-- Table structure for table `profil_pimpinan`
--

CREATE TABLE `profil_pimpinan` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT 'Nama Pimpinan',
  `jabatan` varchar(255) DEFAULT 'Jabatan',
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skm`
--

CREATE TABLE `skm` (
  `id` int(11) NOT NULL,
  `link_form` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skm`
--

INSERT INTO `skm` (`id`, `link_form`, `updated_at`) VALUES
(1, 'https://forms.gle/fu2vHxB5Nz48Fv427', '2025-12-17 03:38:19');

-- --------------------------------------------------------

--
-- Table structure for table `struktur_jabatan`
--

CREATE TABLE `struktur_jabatan` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `posisi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tentang_kami`
--

CREATE TABLE `tentang_kami` (
  `id` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`misi`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tentang_kami`
--

INSERT INTO `tentang_kami` (`id`, `deskripsi`, `visi`, `misi`) VALUES
(1, 'test', 'test', '[\"test\",\"test\"]');

-- --------------------------------------------------------

--
-- Table structure for table `titik_evakuasi`
--

CREATE TABLE `titik_evakuasi` (
  `id` int(11) NOT NULL,
  `bencana_id` int(11) NOT NULL,
  `koordinat` varchar(255) NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `titik_evakuasi`
--

INSERT INTO `titik_evakuasi` (`id`, `bencana_id`, `koordinat`, `nama_lokasi`, `kapasitas`, `keterangan`, `created_at`) VALUES
(8, 16, '1.4494470617416022, 125.1842792893385', 'Lapangan samping SMK N 2 Bitung', 600, 'Lapangan', '2026-03-03 03:38:27'),
(9, 16, '1.4487674008419948, 125.17121143997655', 'BLK Bitung', 600, 'Fasilitas BLK Bitung', '2026-03-03 05:35:53'),
(10, 16, '1.4490937849987569, 125.16401769297866', 'Puskesmas Paceda', 150, 'Puskesmas Paceda', '2026-03-03 05:38:00'),
(11, 26, '1.4487674008419948, 125.17121143997655', 'BLK Bitung', 600, 'Fasilitas BLK Bitung', '2026-09-30 00:09:46'),
(12, 26, '1.4494470617416022, 125.1842792893385', 'Lapangan samping SMK N 2 Bitung', 600, 'Lapangan', '2026-09-30 00:10:44'),
(13, 26, '1.4490937849987569, 125.16401769297866', 'Puskesmas Paceda', 150, 'Puskesmas Paceda ', '2026-09-30 00:11:18'),
(14, 28, '1.4232918893948394, 125.1042853230389', 'Gereja', 150, 'Gereja Katolik Stasi Santa Familia, Manembo-nembo', '2026-09-30 00:16:42'),
(15, 28, '1.4048883982928138, 125.11605803139827', 'Gereja', 150, 'GMIM Eben Haezer Tanjung Merah', '2026-09-30 00:19:05'),
(16, 28, '1.4802545442143265, 125.0960118692934', 'SPPG', 200, 'SPPG Ranowulu Apela Satu', '2026-09-30 00:21:02'),
(17, 29, '1.4802545442143265, 125.0960118692934', 'SPPG', 150, ' 	SPPG Ranowulu Apela Satu ', '2026-09-30 00:23:30'),
(18, 29, '1.4486552499029481, 125.12799744071285', 'Lapangan', 600, 'Lapangan Girian Permai', '2026-09-30 00:24:56'),
(19, 29, '1.4490937849987569, 125.16401769297866', 'Puskesmas Paceda', 150, 'Puskesmas Paceda ', '2026-09-30 00:26:15'),
(20, 32, '1.443311484619183, 125.19133944751151', 'Pasar Cita Bitung', 800, 'Lapangan Pasar Cita Bitung', '2026-09-30 00:30:18'),
(21, 32, '1.461166800107845, 125.21860785921302', 'Lapangan', 150, 'Lapangan depan SD Katolik St. Andreas Tandurusa', '2026-09-30 00:33:13'),
(22, 32, '1.4016883374202471, 125.18507792432305', 'Gereja', 100, 'GMIM Patmos Pasir Panjang', '2026-09-30 00:34:32'),
(23, 27, '1.4481444048677294, 125.19277087635538', 'Masjid', 150, 'Masjid Agung Nurul Huda', '2026-09-30 00:37:48'),
(24, 27, '1.4442436600882305, 125.15499513761293', 'Lahan Kosong', 200, 'Lahan Kosong', '2026-09-30 00:40:07'),
(25, 27, '1.442277043211584, 125.11891136176006', 'STT', 150, 'STT Rumah Murid Kristus', '2026-09-30 00:43:20'),
(26, 30, '1.456844159584064, 125.19957271849943', 'Masjid', 100, ' Masjid Nurul Iman', '2026-09-30 00:46:04'),
(27, 30, '1.5773290642843043, 125.15604905840804', 'Lapangan', 500, 'Lapangan', '2026-09-30 00:47:02'),
(28, 30, '1.452399440327892, 125.18878108193927', 'RSUD', 800, 'RSUD Pratama Kota Bitung', '2026-09-30 00:48:09'),
(29, 25, '1.4624878813987967, 125.12415303654227', 'SDN', 100, 'SDN Inpres 3/77 Danowudu', '2026-09-30 00:52:04'),
(30, 25, '1.4579477162004557, 125.14286772845756', 'Lahan Terbuka', 600, 'Lahan Terbuka', '2026-09-30 00:53:36'),
(31, 25, '1.4394656848478184, 125.23383166594787', 'SMP Negeri 9 Bitung', 500, 'SMP Negeri 9 Bitung', '2026-09-30 00:55:26'),
(32, 33, '1.5834722725977766, 125.15378464384801', 'SDN', 150, 'SDN INP 4/82 BATUPUTIH', '2026-09-30 02:18:45'),
(33, 33, '1.4490937849987569, 125.16401769297866', 'Puskesmas Paceda', 150, 'Puskesmas Paceda', '2026-09-30 02:21:06'),
(34, 33, '1.4494470617416022, 125.1842792893385', 'Lapangan samping SMK N 2 Bitung', 600, 'Lapangan ', '2026-09-30 02:22:12');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(3, 'admin', '$2y$10$8xFkgeBOyaiOmlQ.ZQoh/etn1UBwaXdEUWK0ZFcjT6GvLm5yEXQwe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bencana`
--
ALTER TABLE `bencana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carousel`
--
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gambar_struktur`
--
ALTER TABLE `gambar_struktur`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelurahan`
--
ALTER TABLE `kelurahan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_pimpinan`
--
ALTER TABLE `profil_pimpinan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skm`
--
ALTER TABLE `skm`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_jabatan`
--
ALTER TABLE `struktur_jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `titik_evakuasi`
--
ALTER TABLE `titik_evakuasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bencana_id` (`bencana_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bencana`
--
ALTER TABLE `bencana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carousel`
--
ALTER TABLE `carousel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `dokumen`
--
ALTER TABLE `dokumen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gambar_struktur`
--
ALTER TABLE `gambar_struktur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kelurahan`
--
ALTER TABLE `kelurahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `profil_pimpinan`
--
ALTER TABLE `profil_pimpinan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `skm`
--
ALTER TABLE `skm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `struktur_jabatan`
--
ALTER TABLE `struktur_jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `titik_evakuasi`
--
ALTER TABLE `titik_evakuasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `titik_evakuasi`
--
ALTER TABLE `titik_evakuasi`
  ADD CONSTRAINT `fk_bencana_evakuasi` FOREIGN KEY (`bencana_id`) REFERENCES `bencana` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
