-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Apr 2026 pada 02.20
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stockbarang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `keluar`
--

CREATE TABLE `keluar` (
  `idkeluar` int(11) NOT NULL,
  `idbarang` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `penerima` varchar(25) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keluar`
--

INSERT INTO `keluar` (`idkeluar`, `idbarang`, `tanggal`, `penerima`, `qty`) VALUES
(11, 24, '2022-06-02 14:28:39', 'TOKO B', 50),
(12, 24, '2022-06-20 13:42:53', 'Asep', 400),
(13, 22, '2022-06-20 14:33:30', 'User', 20),
(14, 23, '2022-06-21 05:24:19', 'rizky', 10),
(15, 25, '2022-06-25 14:49:54', 'Asep', 30),
(16, 22, '2022-06-25 15:48:22', 'Aril Akbar', 20),
(17, 23, '2022-06-25 15:56:56', 'Aril Akbar', 10),
(18, 22, '2022-07-04 08:24:59', 'Sales', 10),
(19, 22, '2022-07-04 13:44:52', 'Asep', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `login`
--

CREATE TABLE `login` (
  `iduser` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `roles` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `login`
--

INSERT INTO `login` (`iduser`, `nama`, `email`, `password`, `roles`) VALUES
(6, 'Admin Gudang', 'admin@gmail.com', '12345', 'admin'),
(30, 'Aril Akbar', 'user@gmail.com', '12345', 'user');

-- --------------------------------------------------------

--
-- Struktur dari tabel `masuk`
--

CREATE TABLE `masuk` (
  `idmasuk` int(11) NOT NULL,
  `idbarang` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `penerima` varchar(25) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `masuk`
--

INSERT INTO `masuk` (`idmasuk`, `idbarang`, `tanggal`, `penerima`, `qty`) VALUES
(12, 22, '2022-06-02 13:48:27', 'Admin Gudang', 300),
(13, 23, '2022-06-02 14:26:28', 'Admin Gudang', 100);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pp`
--

CREATE TABLE `pp` (
  `idpp` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `idbarang` int(11) NOT NULL,
  `tanggal` timestamp NULL DEFAULT current_timestamp(),
  `qty` int(11) DEFAULT NULL,
  `status` varchar(244) DEFAULT NULL,
  `penerima` varchar(244) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pp`
--

INSERT INTO `pp` (`idpp`, `email`, `idbarang`, `tanggal`, `qty`, `status`, `penerima`) VALUES
(24, 'user@gmail.com', 22, '2022-06-25 15:34:20', 20, 'DITERIMA', 'Aril Akbar'),
(25, 'user@gmail.com', 23, '2022-06-25 15:50:02', 10, 'DITERIMA', 'Aril Akbar'),
(26, 'user@gmail.com', 30, '2022-06-27 16:50:49', 10, 'PENDING', 'Aril Akbar');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stock`
--

CREATE TABLE `stock` (
  `idbarang` int(11) NOT NULL,
  `namabarang` varchar(100) NOT NULL,
  `deskripsi` varchar(25) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(99) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `stock`
--

INSERT INTO `stock` (`idbarang`, `namabarang`, `deskripsi`, `stock`, `image`) VALUES
(22, 'Kaos Kaki Aura Wudhu', 'Kaos Kaki', 800, '93fde278ffe9d7d648346dbfd473d2ae.jpg'),
(23, 'Kaos Kaki Aura Polos Warna', 'Kaos Kaki', 600, '4cc89976ba8fcee3a232104dcda0e92a.jpg'),
(24, 'Kaos Kaki Aura Motif Telapak Hitam', 'Kaos Kaki', 50, 'ee51478f6ef909fb3e6f419ffd03533e.jpg'),
(25, 'Kaos Kaki Aura Tangkai Bunga', 'Kaos Kaki', 470, '538ba1074714c81662e13ba2fcdf91d6.jpg'),
(26, 'Kaos Kaki Aura Polkadot', 'Kaos Kaki', 500, '16aa70cfbe5f1b79466f755c7dd4655e.jpg'),
(27, 'Kaos Kaki Aura Flower', 'Kaos Kaki', 500, '0f312f57fd6a4b5498eb4a8d3ed02f5c.jpg'),
(28, 'Kaos Kaki Aura Circle', 'Kaos Kaki', 500, '1aa7203f39cf4ad964ceb404e1e4b26b.jpg'),
(29, 'Kaos Kaki Aura Khaya Flaminggo', 'Kaos Kaki', 500, 'e3a39c7264086a54487779a7154f1c63.jpg'),
(30, 'Kaos Kaki Aura Wr-12', 'Kaos Kaki', 500, '2ff8e73151bff55c266007d902c8df12.jpg'),
(31, 'Kaos Kaki Aura Muslim', 'Kaos Kaki', 500, '67dbd537b8fda34c272597b9c4601ce5.jpg'),
(32, 'Kaos Kaki Aura Putih Tapak Hitam', 'Kaos Kaki', 500, 'a3cbbce8db005871c1262f646cff4da9.jpg'),
(33, 'Kaos Kaki Aura Henna', 'Kaos Kaki', 500, '90db2b6eb89ab6c44cb257b1df533d8e.jpg'),
(34, 'Kaos Kaki Aura Polos Tapak Hitam', 'Kaos Kaki', 500, '1bacf5a6d5d2678ab195966b7e622455.jpg'),
(35, 'Kaos Kaki Aura Henna Wr-03', 'Kaos Kaki', 500, '4dd848e9faf21be52a8b18e9da4da236.jpg'),
(36, 'Kaos Kaki Aura Henna Wr-05', 'Kaos Kaki', 500, '6b276a5e773182bda8caf35c484dfe2b.jpg'),
(37, 'Kaos Kaki Aura Henna Wr-06', 'Kaos Kaki', 500, 'ae3f335610ed3170f07da04c73644207.jpg'),
(38, 'Kaos Kaki Aura Henna-04', 'Kaos Kaki', 500, '28924b18b6931c2509b5485e1952df4a.jpg'),
(39, 'Kaos Kaki Aura Flower Tangkai Bunga', 'Kaos Kaki', 500, '77dad152bb7a67d18bb8a0b9340c2343.jpg'),
(40, 'Kaos Kaki Aura Polyline', 'Kaos Kaki', 500, '17920246e0a48671d3f69d5b42b37afb.jpg'),
(41, 'Kaos Kaki Aura Cr-04', 'Kaos Kaki', 500, 'e03b843061b6bb70c89ae3da40e77dc7.jpg'),
(42, 'Kaos Kaki Aura Cr-05', 'Kaos Kaki', 500, 'b8792d87d48883c0f68a881602e0cc35.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `keluar`
--
ALTER TABLE `keluar`
  ADD PRIMARY KEY (`idkeluar`);

--
-- Indeks untuk tabel `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`iduser`);

--
-- Indeks untuk tabel `masuk`
--
ALTER TABLE `masuk`
  ADD PRIMARY KEY (`idmasuk`);

--
-- Indeks untuk tabel `pp`
--
ALTER TABLE `pp`
  ADD PRIMARY KEY (`idpp`);

--
-- Indeks untuk tabel `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`idbarang`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `keluar`
--
ALTER TABLE `keluar`
  MODIFY `idkeluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `login`
--
ALTER TABLE `login`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `masuk`
--
ALTER TABLE `masuk`
  MODIFY `idmasuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pp`
--
ALTER TABLE `pp`
  MODIFY `idpp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `stock`
--
ALTER TABLE `stock`
  MODIFY `idbarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
