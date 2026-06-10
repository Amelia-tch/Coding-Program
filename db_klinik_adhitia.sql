-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2026 at 04:41 AM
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
-- Database: `db_klinik_adhitia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cabang` enum('radial','cipto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_lengkap`, `username`, `password`, `cabang`) VALUES
(1, 'Admin Radial', 'admin_radial', '123456', 'radial'),
(2, 'Admin Cipto', 'admin_cipto', '123456', 'cipto');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id_banner` int(11) NOT NULL,
  `file_banner` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id_banner`, `file_banner`, `created_at`) VALUES
(1, '1779003785_f41be6940df458d04714.jpeg', '0000-00-00 00:00:00'),
(2, '1779003790_b829cacb6b79f4a7a736.jpeg', '0000-00-00 00:00:00'),
(3, '1779003800_2de8b3f85bdba8a2b394.jpeg', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialisasi`) VALUES
(1, 'Dr. Aulia Syahwal, Sp.Jp(K)', 'Spesialis Jantung dan Pembuluh Darah'),
(2, 'Dr. Henny LH Reka, Sp.OG', 'Spesialis Kandungan'),
(3, 'Dr. A Hifni, Sp.THT', 'Spesialis THT'),
(4, 'Dr. Anton Suwindro', 'Dokter Umum/BPJS'),
(5, 'Prof. Dr. Suroso Adi Nugroho, Sp.DVE(K)', 'Spesialis Kulit dan Kelamin'),
(6, 'Dr. Indah Permatasari, Sp.DVE', 'Spesialis Kulit dan Kelamin'),
(7, 'Drg. Fernando Banjarnahot', 'Dokter Gigi'),
(8, 'Dr. dr. Yuli Kurniawati, Sp.DVE', 'Spesialis Kulit dan Kelamin'),
(9, 'Dr. Maria Mayfinna Gozali, Sp.DVE', 'Spesialis Kulit dan Kelamin');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_dokter`
--

CREATE TABLE `jadwal_dokter` (
  `id_jadwal` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `cabang` enum('radial','cipto') NOT NULL,
  `hari` varchar(20) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status_publish` enum('draft','publish') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_dokter`
--

INSERT INTO `jadwal_dokter` (`id_jadwal`, `id_dokter`, `cabang`, `hari`, `jam_mulai`, `jam_selesai`, `status_publish`) VALUES
(1, 1, 'radial', 'Senin', '15:00:00', '16:00:00', 'publish'),
(2, 1, 'radial', 'Selasa', '15:00:00', '16:00:00', 'publish'),
(3, 1, 'radial', 'Rabu', '15:00:00', '16:00:00', 'publish'),
(4, 1, 'radial', 'Kamis', '15:00:00', '16:00:00', 'publish'),
(5, 1, 'radial', 'Jumat', '15:00:00', '16:00:00', 'publish'),
(6, 2, 'radial', 'Senin', '16:00:00', '18:00:00', 'publish'),
(7, 2, 'radial', 'Selasa', '16:00:00', '18:00:00', 'publish'),
(8, 2, 'radial', 'Rabu', '16:00:00', '18:00:00', 'publish'),
(9, 2, 'radial', 'Kamis', '16:00:00', '18:00:00', 'publish'),
(10, 2, 'radial', 'Jumat', '16:00:00', '18:00:00', 'publish'),
(11, 2, 'radial', 'Sabtu', '16:00:00', '18:00:00', 'publish'),
(12, 3, 'radial', 'Senin', '15:30:00', '17:30:00', 'publish'),
(13, 3, 'radial', 'Selasa', '15:30:00', '17:30:00', 'publish'),
(14, 3, 'radial', 'Rabu', '15:30:00', '17:30:00', 'publish'),
(15, 3, 'radial', 'Kamis', '15:30:00', '17:30:00', 'publish'),
(16, 3, 'radial', 'Jumat', '15:30:00', '17:30:00', 'publish'),
(17, 4, 'radial', 'Senin', '14:00:00', '17:00:00', 'publish'),
(18, 4, 'radial', 'Selasa', '14:00:00', '17:00:00', 'publish'),
(19, 4, 'radial', 'Rabu', '14:00:00', '17:00:00', 'publish'),
(20, 4, 'radial', 'Kamis', '14:00:00', '17:00:00', 'publish'),
(21, 4, 'radial', 'Jumat', '14:00:00', '17:00:00', 'publish'),
(22, 5, 'radial', 'Senin', '15:00:00', '18:00:00', 'publish'),
(23, 5, 'radial', 'Selasa', '15:00:00', '18:00:00', 'publish'),
(24, 5, 'radial', 'Rabu', '15:00:00', '18:00:00', 'publish'),
(25, 5, 'radial', 'Kamis', '15:00:00', '18:00:00', 'publish'),
(26, 5, 'radial', 'Jumat', '15:00:00', '18:00:00', 'publish'),
(27, 5, 'radial', 'Sabtu', '15:00:00', '18:00:00', 'publish'),
(28, 6, 'radial', 'Senin', '10:00:00', '13:00:00', 'publish'),
(29, 6, 'radial', 'Senin', '16:00:00', '18:00:00', 'publish'),
(30, 6, 'radial', 'Selasa', '10:00:00', '13:00:00', 'publish'),
(31, 6, 'radial', 'Selasa', '16:00:00', '18:00:00', 'publish'),
(32, 6, 'radial', 'Rabu', '10:00:00', '13:00:00', 'publish'),
(33, 6, 'radial', 'Rabu', '16:00:00', '18:00:00', 'publish'),
(34, 6, 'radial', 'Kamis', '10:00:00', '13:00:00', 'publish'),
(35, 6, 'radial', 'Kamis', '16:00:00', '18:00:00', 'publish'),
(36, 6, 'radial', 'Jumat', '10:00:00', '13:00:00', 'publish'),
(37, 6, 'radial', 'Jumat', '16:00:00', '18:00:00', 'publish'),
(38, 6, 'radial', 'Sabtu', '10:00:00', '13:00:00', 'publish'),
(39, 6, 'radial', 'Sabtu', '16:00:00', '18:00:00', 'publish'),
(40, 7, 'radial', 'Senin', '10:00:00', '13:00:00', 'publish'),
(41, 7, 'radial', 'Rabu', '10:00:00', '13:00:00', 'publish'),
(42, 7, 'radial', 'Selasa', '16:00:00', '18:00:00', 'publish'),
(43, 7, 'radial', 'Kamis', '16:00:00', '18:00:00', 'publish'),
(44, 5, 'cipto', 'Senin', '09:00:00', '15:00:00', 'publish'),
(45, 5, 'cipto', 'Selasa', '09:00:00', '15:00:00', 'publish'),
(46, 5, 'cipto', 'Rabu', '09:00:00', '15:00:00', 'publish'),
(47, 5, 'cipto', 'Kamis', '09:00:00', '15:00:00', 'publish'),
(48, 5, 'cipto', 'Jumat', '09:00:00', '15:00:00', 'publish'),
(49, 5, 'cipto', 'Sabtu', '09:00:00', '15:00:00', 'publish'),
(50, 8, 'cipto', 'Senin', '15:00:00', '19:00:00', 'publish'),
(51, 8, 'cipto', 'Selasa', '15:00:00', '19:00:00', 'publish'),
(52, 8, 'cipto', 'Rabu', '15:00:00', '19:00:00', 'publish'),
(53, 8, 'cipto', 'Kamis', '15:00:00', '19:00:00', 'publish'),
(54, 8, 'cipto', 'Jumat', '15:00:00', '19:00:00', 'publish'),
(55, 8, 'cipto', 'Sabtu', '11:00:00', '15:30:00', 'publish'),
(56, 6, 'cipto', 'Senin', '13:00:00', '16:00:00', 'publish'),
(57, 6, 'cipto', 'Selasa', '13:00:00', '15:00:00', 'publish'),
(58, 6, 'cipto', 'Rabu', '13:00:00', '15:00:00', 'publish'),
(59, 6, 'cipto', 'Kamis', '13:00:00', '15:00:00', 'publish'),
(60, 6, 'cipto', 'Jumat', '13:00:00', '15:00:00', 'publish'),
(61, 6, 'cipto', 'Sabtu', '14:00:00', '16:00:00', 'publish'),
(62, 9, 'cipto', 'Senin', '12:00:00', '15:00:00', 'publish'),
(63, 9, 'cipto', 'Selasa', '12:00:00', '15:00:00', 'publish'),
(64, 9, 'cipto', 'Rabu', '12:00:00', '15:00:00', 'publish'),
(65, 9, 'cipto', 'Kamis', '12:00:00', '15:00:00', 'publish'),
(66, 9, 'cipto', 'Jumat', '12:00:00', '15:00:00', 'publish'),
(67, 9, 'cipto', 'Sabtu', '09:00:00', '11:00:00', 'publish'),
(68, 7, 'cipto', 'Senin', '15:00:00', '19:00:00', 'publish'),
(69, 7, 'cipto', 'Rabu', '15:00:00', '19:00:00', 'publish'),
(70, 7, 'cipto', 'Jumat', '15:00:00', '19:00:00', 'publish'),
(71, 7, 'cipto', 'Sabtu', '10:00:00', '14:00:00', 'publish');

-- --------------------------------------------------------

--
-- Table structure for table `layanan_fasilitas`
--

CREATE TABLE `layanan_fasilitas` (
  `id_layanan` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` enum('Layanan Medis','Fasilitas Klinik') NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_fasilitas`
--

INSERT INTO `layanan_fasilitas` (`id_layanan`, `nama`, `kategori`, `deskripsi`, `gambar`) VALUES
(1, 'Ruang Tunggu Pasien Radial', 'Fasilitas Klinik', '-', '1779004063_71b55f10c1dd64fad220.jpeg'),
(2, 'Ruang Tunggu Cipto', 'Fasilitas Klinik', '-', '1779004083_d25a1964d4edb6d2749c.jpeg'),
(3, 'Ruang Praktik Dokter', 'Fasilitas Klinik', '-', '1779004111_d97b1fc419b843e1a31c.jpeg'),
(4, 'Laboratorium', 'Fasilitas Klinik', '-', '1779004156_fc5e60d9f66c5b31cc2d.jpeg'),
(5, 'Ruang Tindakan', 'Fasilitas Klinik', '-', '1779004180_e1be8712adff960187ac.jpeg'),
(6, 'Ruang Perawatan Rambut', 'Fasilitas Klinik', '-', '1779004200_27ebadf8fc0b9be84bc9.jpeg'),
(7, 'Poli Jantung dan Pembuluh Darah', 'Layanan Medis', 'Memberikan pelayanan kesehatan untuk menjaga fungsi jantung dan pembuluh darah melalui pemeriksaan serta konsultasi medis.', '1779004454_a32a38c7d8e0c9e1f5d6.jpeg'),
(8, 'Poli Kandungan', 'Layanan Medis', 'Melayani pemeriksaan kesehatan reproduksi wanita dan pendampingan kehamilan dengan pelayanan yang ramah dan nyaman.', '1779004463_37386adaf7e91f7533de.jpeg'),
(9, 'Poli THT', 'Layanan Medis', 'Menyediakan penanganan keluhan pada telinga, hidung, dan tenggorokan dengan pemeriksaan yang tepat dan terarah.', '1779004473_448c04877a2a12df8643.jpeg'),
(10, 'Poli Umum', 'Layanan Medis', 'Menjadi layanan utama untuk pemeriksaan kesehatan sehari-hari, konsultasi, serta penanganan berbagai keluhan pasien.', '1779004482_2aabb0fd38b19f444aa5.jpeg'),
(11, 'Poli Penyakit Kulit dan Kelamin', 'Layanan Medis', 'Memberikan layanan pemeriksaan dan perawatan kesehatan kulit serta kelamin dengan menjaga kenyamanan pasien.', '1779004491_cf4cf21a91d35f1965a3.jpeg'),
(12, 'Poli Gigi', 'Layanan Medis', 'Melayani perawatan dan pemeriksaan kesehatan gigi serta mulut untuk membantu menjaga senyum tetap sehat dan bersih.', '1779004504_1aea7b6fddb34ac1cc98.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email_verification_token` varchar(100) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profil_klinik`
--

CREATE TABLE `profil_klinik` (
  `id_profil` int(11) NOT NULL,
  `nama_klinik` varchar(100) NOT NULL,
  `profil_teks` text NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text NOT NULL,
  `instagram` varchar(50) NOT NULL,
  `footer_text` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_klinik`
--

INSERT INTO `profil_klinik` (`id_profil`, `nama_klinik`, `profil_teks`, `foto_profil`, `hero_title`, `hero_subtitle`, `instagram`, `footer_text`) VALUES
(1, 'Apotek dan Praktik Bersama Adhitia', 'Apotek dan Praktik Bersama Adhitia merupakan penyedia layanan kesehatan terpadu di Kota Palembang. Kami hadir dengan komitmen untuk memberikan pelayanan medis yang prima, didukung oleh dokter-dokter spesialis berpengalaman serta fasilitas yang memadai untuk kenyamanan pasien.\r\n\r\nSaat ini kami memiliki dua cabang utama yang siap melayani Anda, yaitu di Jl. Radial dan Jl. Cipto. Kehadiran dua cabang Ini bertujuan untuk menjangkau masyarakat Palembang secara lebih luas dan memberikan kemudahan akses menuju layanan kesehatan dan kefarmasian yang terpercaya.', '1779003716_d228026d7619bee7b8e0.png', 'Pelayanan Kesehatan Terbaik di Palembang', 'Hadir di Radial dan Cipto dengan dokter spesialis berpengalaman untuk menangani kesehatan Anda.', 'aptadhitia', 'Apotek dan Praktik Bersama Adhitia');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `no_reservasi` varchar(20) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `cabang` enum('radial','cipto') NOT NULL,
  `tanggal_reservasi` date NOT NULL,
  `jam_reservasi` time NOT NULL,
  `nama_pasien_daftar` varchar(100) NOT NULL,
  `umur` int(11) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `status` enum('pending','konfirmasi','selesai','batal') DEFAULT 'pending',
  `komentar_batal` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text NOT NULL,
  `status` enum('pending','publikasi') DEFAULT 'pending',
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id_banner`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `fk_jadwal_dokter` (`id_dokter`);

--
-- Indexes for table `layanan_fasilitas`
--
ALTER TABLE `layanan_fasilitas`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `profil_klinik`
--
ALTER TABLE `profil_klinik`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `fk_reservasi_pasien` (`id_pasien`),
  ADD KEY `fk_reservasi_dokter` (`id_dokter`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `fk_ulasan_pasien` (`id_pasien`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id_banner` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `layanan_fasilitas`
--
ALTER TABLE `layanan_fasilitas`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `profil_klinik`
--
ALTER TABLE `profil_klinik`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_ulasan_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
