-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Mar 2024 pada 07.31
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sehat_yuk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `full_name` varchar(40) NOT NULL,
  `email` varchar(30) NOT NULL,
  `pesan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id`, `full_name`, `email`, `pesan`) VALUES
(1, 'ihsan', 'ihsan@gmail.com', ''),
(2, 'ihsan', 'ihsan@gmail.com', ''),
(3, 'ihsan', 'ihsan@gmail.com', 'hai'),
(4, 'kaisar', 'kaisar@gmail.com', 'apa ya ges'),
(5, 'kaisar', 'kaisar@gmail.com', 'p\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `prod_id` int(5) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `foto_produk` varchar(30) NOT NULL,
  `harga_produk` varchar(30) NOT NULL,
  `detail_produk` varchar(100) NOT NULL,
  `deskripsi_produk` varchar(100) NOT NULL,
  `detail_tambahan` varchar(100) NOT NULL,
  `jenis_produk` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`prod_id`, `nama_produk`, `foto_produk`, `harga_produk`, `detail_produk`, `deskripsi_produk`, `detail_tambahan`, `jenis_produk`) VALUES
(3, 'meriam', 'gambar 1.png', 'Rp 9000', 'ninsns', 'snjsnsn', 'snsns', 'madu'),
(4, 'Golden pro', 'goldenprowebp.png', 'Rp 150.000', 'golden', 'pro', 'pro', 'fermentasi'),
(5, 'Aloe Vera', 'aloevera.png', 'Rp 100.000', 'Aloe vera', 'Aloe vera', 'Aloe vera', 'Lainlain'),
(6, 'Habbatusauda', 'habbatussaudah.png', 'Rp 200.000', 'habbat', 'habbat', 'habbat', 'habbatusauda'),
(7, 'Madu Hutan Super', 'madu hutan super.webp', 'Rp 200.000', 'asli hutan indonesia', 'dari hutan', 'untuk hutan', 'madu'),
(8, 'Omega-3', 'omega.webp', 'Rp 300.000', 'omega', '-', '3', 'omega_3'),
(9, 'Royal Jelly', 'royaljelly.webp', 'Rp 250.000', 'Royal', 'jelly', 'sangat royal', 'Lainlain');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` varchar(255) NOT NULL,
  `username` varchar(32) NOT NULL,
  `wa` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `username`, `wa`, `email`, `password`, `alamat`) VALUES
('65', 'hai', '', 'hai@gmail.com', '$2y$10$ubpeYcYRjbkF5U0LAh5xpuAUCV1jXepo3wC6SkDylW1kULyi1vQwG', ''),
('65fa5a940737a', 'koko', '089827483', 'koko@gmail.com', '$2y$10$jOwAqYpb7mNB0ouHeGjaB.GtbnN72YNtB31Abs/nlM0LwPM2cXGO6', 'like earth indonesia'),
('65fa8a197a473', 'halo', '098877', 'halo@gmail.com', '$2y$10$K5fqFnAydAMii8l97xOp8.BjMRLLZwLq1LRBd8nUggDrxXqaxgOMW', 'halo indonesia'),
('65fe2a3e49c11', 'admin', '085171512508', 'admin@gmail.com', '$2y$10$RVyKvUD8GgAWnAwkIMIfcOUM9X51o/Pjtb3fyzN9lfD1GDBIUs/C.', 'dimana aja '),
('65fe7c6e2cdb9', 'kaisar', '081234', 'kaisar@gmail.com', '$2y$10$hXZg6V2Yn8rxyIEbQ0WcPekMnr6OVNS3E/VAFLofSl1fZ4GDOtOra', 'indo');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `prod_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
