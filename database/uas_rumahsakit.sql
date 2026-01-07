-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 05:08 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `dokter_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `poli_id` int(11) DEFAULT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`dokter_id`, `user_id`, `poli_id`, `nama_dokter`, `spesialis`, `no_hp`) VALUES
(3, 2, 3, 'dr. Rinawati', 'Gigi', '0822220000'),
(4, 3, 2, 'dr. Syarif', 'Umum', '08125372823'),
(5, 4, 4, 'dr. Angga', 'Anak', '08726372813'),
(6, 5, 3, 'dr. Vina', 'Gigi', '08136832893');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_dokter`
--

CREATE TABLE `jadwal_dokter` (
  `jadwal_id` int(11) NOT NULL,
  `dokter_id` int(11) NOT NULL,
  `poli_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jadwal_dokter`
--

INSERT INTO `jadwal_dokter` (`jadwal_id`, `dokter_id`, `poli_id`, `hari`, `jam_mulai`, `jam_selesai`) VALUES
(1, 3, 3, 'Senin', '09:00:00', '15:00:00'),
(2, 3, 3, 'Selasa', '09:00:00', '15:00:00'),
(3, 3, 3, 'Rabu', '09:00:00', '15:00:00'),
(4, 4, 2, 'Rabu', '09:00:00', '17:00:00'),
(5, 4, 2, 'Kamis', '09:00:00', '17:00:00'),
(6, 4, 2, 'Jumat', '09:00:00', '17:00:00'),
(7, 5, 4, 'Senin', '08:00:00', '16:00:00'),
(8, 5, 4, 'Sabtu', '08:00:00', '16:00:00'),
(9, 6, 3, 'Sabtu', '09:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `pasien_id` int(11) NOT NULL,
  `no_rm` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` char(16) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`pasien_id`, `no_rm`, `nama`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `username`, `password`, `created_at`) VALUES
(3, NULL, 'Donald Trump', '31732423243232', 'L', 'Tangerang', '2000-02-08', 'Jl. Mawar No.1 Tangerang', '0899999232', 'donaldtrump@gmail.com', 'd_trump', '$2y$10$l4cy5FwZ5yraXnkfxGPnLeZUoFGycfgK1mzuhLR/TPRXG1S8r.o0q', '2026-01-04 07:22:19'),
(4, NULL, 'Vladimir Putin', '3172189271213', 'L', 'Moscow', '1969-06-18', 'Jl. Russia No. 1', '08989898989', 'putin@gmail.com', 'v_putin', '$2y$10$SzHEVLl.rIHmerErBONoq.NmzllGnicDp4hKvsT0lAl9wBr3DXILi', '2026-01-04 12:19:05');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `pendaftaran_id` int(11) NOT NULL,
  `pasien_id` int(11) NOT NULL,
  `dokter_id` int(11) NOT NULL,
  `poli_id` int(11) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `keluhan` text DEFAULT NULL,
  `status` enum('menunggu','diperiksa','selesai','batal') DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`pendaftaran_id`, `pasien_id`, `dokter_id`, `poli_id`, `tanggal_kunjungan`, `keluhan`, `status`, `created_at`) VALUES
(1, 3, 3, 3, '2026-01-08', 'Sakit Gigi', 'menunggu', '2026-01-04 09:52:27'),
(2, 4, 4, 2, '2026-01-04', 'Demam', 'selesai', '2026-01-04 12:19:35'),
(3, 3, 3, 3, '2026-01-08', 'Sakit Gigi', 'selesai', '2026-01-07 12:23:14');

-- --------------------------------------------------------

--
-- Table structure for table `poli`
--

CREATE TABLE `poli` (
  `poli_id` int(11) NOT NULL,
  `nama_poli` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `poli`
--

INSERT INTO `poli` (`poli_id`, `nama_poli`) VALUES
(2, 'Poli Umum'),
(3, 'Poli Gigi'),
(4, 'Poli Anak');

-- --------------------------------------------------------

--
-- Table structure for table `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `rekam_id` int(11) NOT NULL,
  `pendaftaran_id` int(11) NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `resep` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rekam_medis`
--

INSERT INTO `rekam_medis` (`rekam_id`, `pendaftaran_id`, `diagnosis`, `tindakan`, `resep`, `created_at`) VALUES
(1, 2, 'Febris (Demam) kemungkinan disebabkan oleh infeksi virus ringan.\r\n', 'Pemeriksaan tanda vital (suhu tubuh, tekanan darah, denyut nadi).\r\nEdukasi pasien untuk istirahat cukup dan menjaga asupan cairan.\r\n', 'Paracetamol 500 mg\r\nAturan pakai: 3x1 tablet setelah makan bila demam.\r\n\r\nVitamin C\r\nAturan pakai: 1x1 tablet sehari.\r\n', '2026-01-04 09:33:55'),
(2, 3, 'abcdejdsa;hdlia', 'dasdasdasfsea', 'Paracetamol', '2026-01-07 06:24:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dokter') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Administrator', 'admin', '$2a$12$HWryC64x0IOb2BxpBFHhR.EbRNfATeRaYg46fpW3q9IcFHhGFy7Mq', 'admin', 'aktif', '2025-12-31 08:39:29'),
(2, 'Dr. Rinawati', 'dr_rinawati', '$2y$10$bB1BNTI0IaRIyzQx30Xx3u0LwH//iVuyf5Cslk191zmEOe9/TFiwm', 'dokter', 'aktif', '2025-12-31 09:25:24'),
(3, '', 'dr_syarif', '$2y$10$Pfm9QS/pAHMvSDCrsG4Zg.mkrgZ3HI57PvSK14NRP9KurdkEVD55C', 'dokter', 'aktif', '2026-01-04 12:16:28'),
(4, '', 'dr_angga', '$2y$10$u9OsAVYrhTybKmqOH/gDMeCsbcfQtaZqTTHO5x0EMuj.lHJbNFMOm', 'dokter', 'aktif', '2026-01-04 12:17:00'),
(5, '', 'dr_vina', '$2y$10$YPMXM/MqyR8k7WhodBXtMOHZaoWqdRpaPWEMtwMnC957n/5pdYy9C', 'dokter', 'aktif', '2026-01-04 12:17:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`dokter_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_dokter_poli` (`poli_id`);

--
-- Indexes for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD PRIMARY KEY (`jadwal_id`),
  ADD KEY `dokter_id` (`dokter_id`),
  ADD KEY `poli_id` (`poli_id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`pasien_id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `no_rm` (`no_rm`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`pendaftaran_id`),
  ADD KEY `pasien_id` (`pasien_id`),
  ADD KEY `dokter_id` (`dokter_id`),
  ADD KEY `poli_id` (`poli_id`);

--
-- Indexes for table `poli`
--
ALTER TABLE `poli`
  ADD PRIMARY KEY (`poli_id`);

--
-- Indexes for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`rekam_id`),
  ADD KEY `pendaftaran_id` (`pendaftaran_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `dokter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  MODIFY `jadwal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `pasien_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `pendaftaran_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `poli`
--
ALTER TABLE `poli`
  MODIFY `poli_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `rekam_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokter`
--
ALTER TABLE `dokter`
  ADD CONSTRAINT `dokter_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dokter_poli` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`poli_id`);

--
-- Constraints for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD CONSTRAINT `jadwal_dokter_ibfk_1` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`dokter_id`),
  ADD CONSTRAINT `jadwal_dokter_ibfk_2` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`poli_id`);

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`pasien_id`),
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`dokter_id`),
  ADD CONSTRAINT `pendaftaran_ibfk_3` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`poli_id`);

--
-- Constraints for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD CONSTRAINT `rekam_medis_ibfk_1` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`pendaftaran_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
