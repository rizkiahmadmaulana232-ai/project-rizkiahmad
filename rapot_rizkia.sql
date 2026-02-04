-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 05:30 AM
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
-- Database: `rapot_rizkia`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_rizkia`
--

CREATE TABLE `absensi_rizkia` (
  `id_absen` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `sakit` int(11) NOT NULL,
  `izin` int(11) NOT NULL,
  `alfa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_rizkia`
--

INSERT INTO `absensi_rizkia` (`id_absen`, `nis`, `sakit`, `izin`, `alfa`) VALUES
(1, '10243315', 1, 0, 0),
(2, '10243311', 1, 0, 0),
(3, '10243313', 0, 1, 0),
(4, '10243305', 0, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kelas_rizkia`
--

CREATE TABLE `kelas_rizkia` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(20) NOT NULL,
  `nama_guru` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas_rizkia`
--

INSERT INTO `kelas_rizkia` (`id_kelas`, `nama_kelas`, `nama_guru`) VALUES
(1, 'XI PPLG A', 'Gigin'),
(2, 'XI PPLG B', 'Kiki'),
(3, 'X PPLG A', 'Ida'),
(4, 'X PPLG B', 'Ghani');

-- --------------------------------------------------------

--
-- Table structure for table `mapel_rizkia`
--

CREATE TABLE `mapel_rizkia` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(20) NOT NULL,
  `kkm` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel_rizkia`
--

INSERT INTO `mapel_rizkia` (`id_mapel`, `nama_mapel`, `kkm`) VALUES
(1, 'Matematika', 75),
(2, 'B.Inggris', 75),
(3, 'B.Indonesia', 75),
(4, 'B.Sunda', 75);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_rizkia`
--

CREATE TABLE `nilai_rizkia` (
  `id_nilai` int(11) NOT NULL,
  `nis` varchar(20) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `nilai_tugas` int(11) NOT NULL,
  `nilai_uts` int(11) NOT NULL,
  `nilai_uas` int(11) NOT NULL,
  `nilai_akhir` int(11) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `semester` int(11) NOT NULL,
  `tahun_ajaran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_rizkia`
--

INSERT INTO `nilai_rizkia` (`id_nilai`, `nis`, `id_mapel`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `deskripsi`, `semester`, `tahun_ajaran`) VALUES
(1, '10243315', 1, 90, 90, 89, 90, 'Perlu Ditingkatkan', 1, 2026),
(2, '10243313', 1, 79, 83, 60, 74, 'Kurang Baik', 1, 2026),
(3, '10243311', 1, 90, 88, 80, 86, 'Baik', 2, 2026),
(4, '10243313', 2, 90, 90, 85, 88, 'Baik', 2, 2025);

-- --------------------------------------------------------

--
-- Table structure for table `siswa_rizkia`
--

CREATE TABLE `siswa_rizkia` (
  `nis` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `id_kelas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_rizkia`
--

INSERT INTO `siswa_rizkia` (`nis`, `nama`, `tempat_lahir`, `tgl_lahir`, `alamat`, `id_kelas`) VALUES
('10243305', 'Muhammad Ezra', 'Cimahi', '2009-02-21', 'Cibaligo', 2),
('10243311', 'Rahma Khoirul', 'Cimahi', '2008-07-17', 'Cigugur Tengah', 2),
('10243313', 'Rayhan Rizky', 'Cimahi', '2008-06-09', 'Jl.Ciawitali', 2),
('10243315', 'Rizki Ahmad Maulana', 'Cimahi', '2009-02-23', 'Gg.Arisantir', 2),
('10243320', 'Yunifa Rizky', 'Cimahi', '2008-06-15', 'Sangkuriang', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_rizkia`
--

CREATE TABLE `user_rizkia` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','guru','walikelas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_rizkia`
--

INSERT INTO `user_rizkia` (`id`, `username`, `password`, `role`) VALUES
(1, 'rizkiahmad', '10243315', 'admin'),
(2, 'rayhanrizky', '10243313', 'guru'),
(3, 'rahma', '10243311', 'guru'),
(4, 'ezra', '10243305', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_rizkia`
--
ALTER TABLE `absensi_rizkia`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `nis` (`nis`);

--
-- Indexes for table `kelas_rizkia`
--
ALTER TABLE `kelas_rizkia`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `mapel_rizkia`
--
ALTER TABLE `mapel_rizkia`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `nilai_rizkia`
--
ALTER TABLE `nilai_rizkia`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `siswa_rizkia`
--
ALTER TABLE `siswa_rizkia`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `user_rizkia`
--
ALTER TABLE `user_rizkia`
  ADD PRIMARY KEY (`id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_rizkia`
--
ALTER TABLE `absensi_rizkia`
  ADD CONSTRAINT `nis` FOREIGN KEY (`nis`) REFERENCES `siswa_rizkia` (`nis`);

--
-- Constraints for table `siswa_rizkia`
--
ALTER TABLE `siswa_rizkia`
  ADD CONSTRAINT `id_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas_rizkia` (`id_kelas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
