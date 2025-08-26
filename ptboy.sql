-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2022 at 05:09 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ptboy`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(5) NOT NULL,
  `tanggal` date NOT NULL,
  `id_pegawai` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `tanggal`, `id_pegawai`) VALUES
(2, '2022-08-05', 6),
(4, '2022-08-04', 6),
(5, '2022-08-03', 6);

-- --------------------------------------------------------

--
-- Table structure for table `gaji`
--

CREATE TABLE `gaji` (
  `id` int(11) NOT NULL,
  `bulan` int(5) NOT NULL,
  `potongan` varchar(50) NOT NULL,
  `gaji` varchar(50) NOT NULL,
  `bonus` varchar(50) NOT NULL,
  `id_pegawai` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gaji`
--

INSERT INTO `gaji` (`id`, `bulan`, `potongan`, `gaji`, `bonus`, `id_pegawai`) VALUES
(1, 8, '0', '30000', '0', 6),
(2, 8, '0', '300000', '30000', 6);

-- --------------------------------------------------------

--
-- Table structure for table `harga`
--

CREATE TABLE `harga` (
  `id` int(4) NOT NULL,
  `harga_beli` double NOT NULL,
  `harga_jual` double NOT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Tidak Aktif'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `harga`
--

INSERT INTO `harga` (`id`, `harga_beli`, `harga_jual`, `status`) VALUES
(1, 13500, 14600, 'Tidak Aktif'),
(3, 11000, 13700, 'Tidak Aktif'),
(4, 18000, 20000, 'Tidak Aktif'),
(5, 14200, 15200, 'Tidak Aktif'),
(6, 14999, 15000, 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `id_supir` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `tanggal`, `id_supir`) VALUES
(9, '2022-06-25', 3),
(8, '2022-06-21', 3),
(7, '2022-06-25', 3),
(10, '2022-06-22', 3),
(12, '2022-07-07', 3);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_detail`
--

CREATE TABLE `jadwal_detail` (
  `id` int(4) NOT NULL,
  `id_pangkalan` int(4) NOT NULL,
  `keterangan` enum('Belum Diantar','Sudah Diantar') NOT NULL,
  `stok` double NOT NULL,
  `id_jadwal` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jadwal_detail`
--

INSERT INTO `jadwal_detail` (`id`, `id_pangkalan`, `keterangan`, `stok`, `id_jadwal`) VALUES
(29, 5, 'Belum Diantar', 300, 7),
(27, 5, 'Belum Diantar', 200, 9),
(26, 5, 'Belum Diantar', 100, 8),
(25, 5, 'Belum Diantar', 200, 8),
(24, 4, 'Belum Diantar', 300, 8),
(23, 4, 'Belum Diantar', 400, 8),
(22, 4, 'Belum Diantar', 100, 8),
(21, 5, 'Belum Diantar', 200, 7),
(20, 5, 'Belum Diantar', 500, 7),
(30, 5, 'Belum Diantar', 300, 7),
(31, 5, 'Belum Diantar', 300, 7),
(32, 4, 'Belum Diantar', 5000, 7),
(34, 4, 'Sudah Diantar', 100, 7),
(35, 4, 'Sudah Diantar', 100, 7),
(37, 5, 'Belum Diantar', 200, 7),
(38, 5, 'Belum Diantar', 200, 8),
(39, 5, 'Belum Diantar', 200, 8),
(40, 5, 'Belum Diantar', 200, 8),
(45, 5, 'Belum Diantar', 500, 12),
(42, 4, 'Sudah Diantar', 500, 7),
(43, 4, 'Belum Diantar', 9090, 8);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(4) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(250) NOT NULL,
  `jabatan` varchar(25) NOT NULL,
  `gaji` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nama`, `alamat`, `jabatan`, `gaji`, `tanggal_lahir`) VALUES
(4, 'Eko Orzon', 'Jl. Denaii', 'Supir', '0', '1997-08-04'),
(5, 'Ridho Sans', 'Jl Denai', 'Penjaga Gudang', '0', '1997-05-06'),
(6, 'Sugi Botak', 'Jl. Mandala', 'Supir', '30,000', '1993-01-17');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id` int(4) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `jumlah` int(5) NOT NULL,
  `harga_beli` double NOT NULL,
  `harga_jual` double NOT NULL,
  `profit` double NOT NULL,
  `id_pangkalan` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id`, `tanggal`, `jumlah`, `harga_beli`, `harga_jual`, `profit`, `id_pangkalan`) VALUES
(1, '2022-03-10', 150, 2025000, 2190000, 165000, 4),
(2, '2022-03-03', 150, 2025000, 2190000, 165000, 4),
(6, '2022-04-16', 250, 3375000, 3650000, 275000, 4),
(5, '2022-04-16', 250, 3375000, 3650000, 275000, 4),
(7, '2022-04-16', 300, 4050000, 4380000, 330000, 4),
(13, '2022-05-27', 150, 0, 0, 0, 5),
(12, '2022-04-26', 250, 3375000, 3650000, 275000, 4),
(14, '2022-05-27', 250, 0, 0, 0, 4),
(15, '2022-02-09', 150, 2025000, 2190000, 165000, 5),
(16, '2022-01-12', 150, 2025000, 2190000, 165000, 5),
(17, '2022-06-04', 350, 4725000, 5110000, 385000, 5);

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id` int(10) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `qty` int(2) NOT NULL,
  `keterangan` varchar(50) NOT NULL DEFAULT 'Tidak Ada',
  `id_pelanggan` int(4) NOT NULL,
  `id_pangkalan` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id`, `tanggal`, `qty`, `keterangan`, `id_pelanggan`, `id_pangkalan`) VALUES
(1, '2020-09-10', 1, 'Masak', 1, 4),
(3, '2020-01-10', 1, 'Masak', 3, 4),
(4, '2022-05-03', 1, 'Masak', 4, 4),
(5, '2020-06-07', 1, 'Masak', 5, 4),
(8, '2022-07-07', 1, 'Masak', 4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `id` int(4) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `jumlah` int(11) NOT NULL,
  `id_pangkalan` int(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`id`, `tanggal`, `jumlah`, `id_pangkalan`) VALUES
(16, '2022-06-25', 150, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `id_pelanggan` int(4) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `kategori` enum('Rumah Tangga','UMKM','Lainnya') NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `id_pangkalan` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `nama`, `kategori`, `alamat`, `id_pangkalan`) VALUES
(1, 'Agus Sunaryo', 'Rumah Tangga', 'Dsn Pelita\r\n\r\n', 4),
(8, 'Sidodadi', 'Rumah Tangga', 'Jl. Denai', 4),
(3, 'Siswono', 'Rumah Tangga', 'Dsn Pelita', 4),
(4, 'Erma Yanti', 'Rumah Tangga', 'Dsn Pelita', 4),
(5, 'Sagiono', 'Rumah Tangga', 'Dsn Pelita', 4),
(6, 'Sumarno', 'Rumah Tangga', 'Dsn Pelita', 3),
(9, 'Sukirman', 'Rumah Tangga', 'Jl. Baru', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(4) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_password` varchar(200) DEFAULT NULL,
  `level` enum('Super Admin','Admin','Pangkalan') NOT NULL DEFAULT 'Pangkalan',
  `alamat` varchar(50) NOT NULL DEFAULT 'Tidak Ada',
  `no_reg` double NOT NULL DEFAULT 0,
  `foto` varchar(50) NOT NULL DEFAULT 'default_profile.svg',
  `stok` double NOT NULL DEFAULT 0,
  `user_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `level`, `alamat`, `no_reg`, `foto`, `stok`, `user_created_at`) VALUES
(1, 'satria', 'satria@gmail.com', '$2y$10$IyS6TDvuB6QAbhr82jbCz.0yvuMta6gXky3A3zodZ.0PJ9wPF1Lnm', 'Super Admin', '', 0, 'default_profile.svg', 0, '2022-03-08 07:38:36'),
(2, 'satria harumi', 'satria123@gmail.com', '$2y$10$qb.1pHgUJs2GIh8nsE/57u3NQmtXh/rlBV67tv025jiwY/1k1Rf.y', 'Super Admin', '', 0, 'default_profile.svg', 0, '2022-03-09 15:30:55'),
(3, 'silvi', 'silvi@gmail.com', '$2y$10$.zyv.mN4ewS36HGJcBDXWua88yylf2MwZRK3603IZfRfoNZhJEvHy', 'Admin', '', 0, 'default_profile.svg', 0, '2022-03-09 15:32:39'),
(4, 'Sudirman Kere', 'sudirman@gmail.com', '$2y$10$cTXjt7Q8ofwUOqZW8NKrp.PGb5NYP6NOOTSTTTX3zo.Ow3tCsmhWy', 'Pangkalan', 'Ntah', 120811810714015, 'default_profile.svg', 450, '2022-04-15 19:58:00'),
(5, 'Ridho Sans', 'ridhosan@gmail.com', '$2y$10$RhCcqYIgnGN3olIBGgI0lesgJgnqzELawrUuDSdjzAKQoT2WYkmVq', 'Pangkalan', 'Jl. Denai Baru', 1234567890, 'default_profile.svg', 650, '2022-04-15 20:04:06'),
(12, 'owner', 'owner@gmail.com', '$2y$10$IyS6TDvuB6QAbhr82jbCz.0yvuMta6gXky3A3zodZ.0PJ9wPF1Lnm', 'Super Admin', '', 0, 'default_profile.svg', 0, '2022-03-08 07:38:36'),
(13, 'Siska Febrianti', 'siscalogin@gmail.com', '$2y$10$7NTGUwKhoyoCqtSXH9Mj6OxvTsikvbhp2K4NROpwUfPAsCfyYSpxi', 'Pangkalan', 'Kuala Namu', 1293132039, 'default_profile.svg', 0, '2022-06-26 15:07:55'),
(14, 'Ahmad Riadi Hsb', 'admin@gmail.com', '$2y$10$f66Qml4RUSmO8tg5s/xrJekygNo4wJzCuGnRNDX/zn8IqnsO/jRgW', 'Pangkalan', 'Denai', 123123123, 'default_profile.svg', 0, '2022-08-02 10:08:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gaji`
--
ALTER TABLE `gaji`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `harga`
--
ALTER TABLE `harga`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal_detail`
--
ALTER TABLE `jadwal_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gaji`
--
ALTER TABLE `gaji`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `harga`
--
ALTER TABLE `harga`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jadwal_detail`
--
ALTER TABLE `jadwal_detail`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `id_pelanggan` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
