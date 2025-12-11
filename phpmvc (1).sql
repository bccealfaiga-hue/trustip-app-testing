-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2025 pada 08.11
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phpmvc`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `minus` varchar(50) NOT NULL,
  `kelebihan` varchar(50) NOT NULL,
  `link_gambar` varchar(255) DEFAULT NULL,
  `harga` int(20) NOT NULL,
  `asal_barang` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `minus`, `kelebihan`, `link_gambar`, `harga`, `asal_barang`) VALUES
(1, 'Sepatu kets adidas', 'sepatu kiri bagian belakang terdapat sedikit nota ', 'masih bagus dan warna masih cerah', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTH2GgktqsiOw2K5vGi0I3DtG43J-8RSWi9Qw&s', 1500000, 'Surabaya'),
(2, 'kipas angin ', 'warna sudah kusam', 'fungsionalitas masih aman', 'https://www.arashi.co.id/wp-content/uploads/2021/08/Arashi-Desk-Fan-General-12inch-04.jpg', 60000, 'Bandung'),
(3, 'Baju', 'noda di kerah belakang', 'warna cerah tidak ada sobekan', 'https://towamatano.stakcdn.com/app/assets/2016/02/28025023/kaos-kerah-polos-300x272.jpg', 50000, 'Surakarta'),
(4, 'blouse pink', '-', 'masi bagus', 'https://media.istockphoto.com/id/1218433118/id/foto/blus-cahaya-wanita-terisolasi-di-latar-belakang-putih.jpg?s=612x612&w=0&k=20&c=KU-gGnIpIIjRjDWv9PpOJDg5gD5UsztozvM9fvXKRDU=', 100000, 'semarang'),
(5, 'celana bahan', '-', 'masih bagus ', 'https://www.russ.co.id/cdn/shop/products/ginee_20230317011739676_6512322684_800x.jpg?v=1739795818', 200000, 'Toraja'),
(6, 'Jas Channel', '-', 'Bahan Bagus', 'https://i.pinimg.com/736x/9d/83/11/9d831180ef23970f8395a82896dedfca.jpg', 300000, 'Makassar'),
(7, 'Tas mini ', 'ada lecet dikit di belakang tas ', 'warna masih bagus dan bahan bagus', 'https://i.pinimg.com/1200x/09/75/da/0975dab85728c0d1542548ae05194d31.jpg', 100000, 'Semarang'),
(8, 'Kulkas Ukuran sedang', 'sudah 5 tahun pemakaian', 'masih bagus', 'https://i.pinimg.com/736x/36/c0/ec/36c0ec2a111b0f71c6e53734b1572e0e.jpg', 500000, 'Surabaya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nrp` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama`, `nrp`, `email`, `jurusan`) VALUES
(1, 'del', '0987', 'blabla.ac.id', 'teknik informatika'),
(2, 'mila', '098978', 'mila.njsj', 'oioioio');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `status` enum('Sedang Dicek','Dikemas','Dikirim','Selesai') DEFAULT 'Sedang Dicek',
  `tanggal_pembelian` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_barang`, `id_user`, `total_harga`, `metode_pembayaran`, `alamat_pengiriman`, `status`, `tanggal_pembelian`) VALUES
(1, 4, NULL, 100000, 'Dana', 'xdfh', 'Sedang Dicek', '2025-12-05 21:52:46'),
(2, 2, NULL, 60000, 'BRI', 'cvnx', 'Sedang Dicek', '2025-12-05 21:59:06'),
(3, 3, NULL, 50000, 'BRI', ' gjn', 'Sedang Dicek', '2025-12-05 22:06:23'),
(4, 1, NULL, 1500000, 'BCA', 'xdgn', 'Sedang Dicek', '2025-12-06 13:00:35'),
(5, 8, NULL, 500000, 'Dana', 'klsajfa', 'Sedang Dicek', '2025-12-06 13:39:37'),
(6, 6, NULL, 300000, 'BRI', 'toraja', 'Sedang Dicek', '2025-12-06 14:07:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_detail`
--

CREATE TABLE `pembelian_detail` (
  `id_detail` int(11) NOT NULL,
  `id_pembelian` int(11) DEFAULT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT 1,
  `harga_satuan` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'Delsya', '$2y$10$wS2a4Qv.E1n.C1s/I1.E..p1.q1.r1.s1.t1.u1.v1.w1.x1.y1.z1', 'Delsya A.R');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indeks untuk tabel `pembelian_detail`
--
ALTER TABLE `pembelian_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pembelian_detail`
--
ALTER TABLE `pembelian_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
