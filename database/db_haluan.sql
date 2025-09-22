-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Jul 2022 pada 15.16
-- Versi server: 10.4.19-MariaDB
-- Versi PHP: 8.0.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_haluan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_admin`
--

CREATE TABLE `class_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_user` varchar(50) NOT NULL,
  `admin_pass` varchar(50) NOT NULL,
  `admin_nama` varchar(50) NOT NULL,
  `admin_level` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `class_admin`
--

INSERT INTO `class_admin` (`admin_id`, `admin_user`, `admin_pass`, `admin_nama`, `admin_level`) VALUES
(1, 'Admin', 'Admin', 'Admin', 'Admin'),
(6, 'Kabag', 'Kabag', 'Kabag', 'Kabag');

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_alternative`
--

CREATE TABLE `class_alternative` (
  `alternative_id` int(25) NOT NULL,
  `alternative_nama` varchar(255) NOT NULL,
  `alternative_jk` char(1) NOT NULL,
  `alternative_alamat` text NOT NULL,
  `alternative_status` varchar(255) NOT NULL,
  `alternative_email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `class_alternative`
--

INSERT INTO `class_alternative` (`alternative_id`, `alternative_nama`, `alternative_jk`, `alternative_alamat`, `alternative_status`, `alternative_email`) VALUES
(35, 'Putri', 'P', 'Bukittinggi', 'Kontrak', 'putri@gmail.com'),
(36, 'Iqbal', 'L', 'Bukittinggi', 'Permanent', 'alex@gmail.com'),
(37, 'Budi', 'L', 'Padang', 'Nikah', 'budi@gmail.com'),
(38, 'Babal', 'L', 'Padang', 'Nikah', 'babal@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_hasil`
--

CREATE TABLE `class_hasil` (
  `hasil_id` int(11) NOT NULL,
  `alternative_id` int(11) DEFAULT NULL,
  `alternative_nama` varchar(255) NOT NULL,
  `hasil_nilai` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `class_hasil`
--

INSERT INTO `class_hasil` (`hasil_id`, `alternative_id`, `alternative_nama`, `hasil_nilai`) VALUES
(1, 36, 'Iqbal', 0.83),
(2, 35, 'Putri', 0.933),
(3, 37, 'Budi', 0.765),
(4, 38, 'Babal', 0.715);

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_kriteria`
--

CREATE TABLE `class_kriteria` (
  `kriteria_id` int(11) NOT NULL,
  `kriteria_nama` varchar(50) NOT NULL,
  `kriteria_bobot` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `class_kriteria`
--

INSERT INTO `class_kriteria` (`kriteria_id`, `kriteria_nama`, `kriteria_bobot`) VALUES
(1, 'Penampilan (C1)', '30 %'),
(2, 'Tanggung Jawab (C2)', '20 %'),
(3, 'Kejujuran (C3)', '15 %'),
(4, 'Indeks Prestasi Kumulatif (C4)', '20 %'),
(5, 'Transkrip Nilai (C5)', '15 %');

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_penilaian`
--

CREATE TABLE `class_penilaian` (
  `penilaian_id` int(11) NOT NULL,
  `alternative_id` int(11) NOT NULL,
  `penilaian_penampilan` double NOT NULL,
  `penilaian_tanggung_jawab` double NOT NULL,
  `penilaian_kejujuran` double NOT NULL,
  `penilaian_ipk` double NOT NULL,
  `penilaian_transkrip` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `class_penilaian`
--

INSERT INTO `class_penilaian` (`penilaian_id`, `alternative_id`, `penilaian_penampilan`, `penilaian_tanggung_jawab`, `penilaian_kejujuran`, `penilaian_ipk`, `penilaian_transkrip`) VALUES
(9, 17, 3, 4, 4, 4, 3),
(10, 18, 5, 3, 4, 4, 4),
(11, 4, 5, 4, 4, 5, 3),
(14, 20, 4, 4, 5, 3, 3),
(15, 22, 4, 4, 3, 5, 4),
(16, 36, 3, 3, 5, 5, 4),
(17, 35, 3, 5, 4, 5, 4),
(18, 37, 4, 2, 3, 4, 5),
(19, 38, 4, 5, 3, 2, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `class_status`
--

CREATE TABLE `class_status` (
  `id_status` int(255) NOT NULL,
  `status` varchar(255) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `class_status`
--

INSERT INTO `class_status` (`id_status`, `status`) VALUES
(1, 'Permanent'),
(2, 'Kontrak'),
(3, 'Probation');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `class_admin`
--
ALTER TABLE `class_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indeks untuk tabel `class_alternative`
--
ALTER TABLE `class_alternative`
  ADD PRIMARY KEY (`alternative_id`) USING BTREE;

--
-- Indeks untuk tabel `class_hasil`
--
ALTER TABLE `class_hasil`
  ADD PRIMARY KEY (`hasil_id`);

--
-- Indeks untuk tabel `class_kriteria`
--
ALTER TABLE `class_kriteria`
  ADD PRIMARY KEY (`kriteria_id`);

--
-- Indeks untuk tabel `class_penilaian`
--
ALTER TABLE `class_penilaian`
  ADD PRIMARY KEY (`penilaian_id`);

--
-- Indeks untuk tabel `class_status`
--
ALTER TABLE `class_status`
  ADD PRIMARY KEY (`id_status`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `class_admin`
--
ALTER TABLE `class_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `class_alternative`
--
ALTER TABLE `class_alternative`
  MODIFY `alternative_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `class_hasil`
--
ALTER TABLE `class_hasil`
  MODIFY `hasil_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `class_kriteria`
--
ALTER TABLE `class_kriteria`
  MODIFY `kriteria_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `class_penilaian`
--
ALTER TABLE `class_penilaian`
  MODIFY `penilaian_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `class_status`
--
ALTER TABLE `class_status`
  MODIFY `id_status` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
