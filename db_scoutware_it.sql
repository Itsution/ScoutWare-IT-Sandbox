-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Des 2026 pada 12.54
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
-- Database: `db_scoutware_it`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aset`
--

CREATE TABLE `aset` (
  `id_aset` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `asset_tag` varchar(50) NOT NULL,
  `nama_perangkat` varchar(100) NOT NULL,
  `ip_address` varchar(50) NOT NULL,
  `mac_address` varchar(50) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `tanggal_pengadaan` date NOT NULL,
  `masa_garansi` date NOT NULL,
  `status_aset` enum('tersedia','dipakai','maintenance','afkir') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aset`
--

INSERT INTO `aset` (`id_aset`, `id_kategori`, `id_lokasi`, `asset_tag`, `nama_perangkat`, `ip_address`, `mac_address`, `harga_beli`, `tanggal_pengadaan`, `masa_garansi`, `status_aset`) VALUES
(2, 5, 2, 'AST-0004', 'SRV-Proxmox-Node01', '192.168.1.20', 'B4:2E:99:A1:77:20', 0.00, '2026-12-05', '2027-12-05', 'maintenance'),
(3, 4, 1, 'AST-0003', 'AP-Unifi-RuangServer', '192.168.1.10', '74:83:C2:99:18:10', 0.00, '2026-12-05', '2027-12-05', 'tersedia'),
(4, 3, 3, 'AST-0002', 'SW-Cisco-2960-Lab1', '192.168.1.2', '00:1A:2B:3C:4D:02', 0.00, '2026-12-05', '2027-12-05', 'tersedia'),
(5, 2, 1, 'AST-0001', 'GW-MikroTik-RB2011', '192.168.1.1', 'DC:2C:6E:10:44:01', 0.00, '2026-12-05', '2027-12-05', 'dipakai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `draft_aset`
--

CREATE TABLE `draft_aset` (
  `id_draf` int(11) NOT NULL,
  `ip_address` varchar(50) NOT NULL,
  `mac_address` varchar(50) NOT NULL,
  `hostname` varchar(50) NOT NULL,
  `tipe_perangkat` varchar(50) NOT NULL,
  `uptime` varchar(100) NOT NULL,
  `status_koneksi` enum('online','offline','unknown') NOT NULL DEFAULT 'unknown',
  `status_verifikasi` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `draft_aset`
--

INSERT INTO `draft_aset` (`id_draf`, `ip_address`, `mac_address`, `hostname`, `tipe_perangkat`, `uptime`, `status_koneksi`, `status_verifikasi`) VALUES
(1, '192.168.1.1', 'DC:2C:6E:10:44:01', 'GW-MikroTik-RB2011', 'Router', '14 days, 06:22:10', 'online', 'verified'),
(2, '192.168.1.2', '00:1A:2B:3C:4D:02', 'SW-Cisco-2960-Lab1', 'Switch', '32 days, 11:05:44', 'online', 'verified'),
(3, '192.168.1.10', '74:83:C2:99:18:10', 'AP-Unifi-RuangServer', 'Access Point', '7 days, 19:40:12', 'online', 'verified'),
(4, '192.168.1.20', 'B4:2E:99:A1:77:20', 'SRV-Proxmox-Node01', 'Server', '45 days, 02:15:09', 'online', 'verified');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(120) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES
(2, 'Router', ''),
(3, 'Switch', ''),
(4, 'Access Point', ''),
(5, 'Server', ''),
(6, 'Laptop', ''),
(7, 'PC', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` varchar(120) NOT NULL,
  `penanggung_jawab` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `nama_lokasi`, `penanggung_jawab`) VALUES
(1, 'Ruang Lab 2', 'Dosen Syafiq'),
(2, 'Ruang Server', 'Pak Yosua'),
(3, 'Ruang Lab 1', 'Bro Tama');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeliharaan`
--

CREATE TABLE `pemeliharaan` (
  `id_pemeliharaan` int(11) NOT NULL,
  `id_aset` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tgl_lapor` date NOT NULL,
  `deskripsi` text NOT NULL,
  `tindakan` text DEFAULT NULL,
  `biaya_servis` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_perbaikan` enum('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeliharaan`
--

INSERT INTO `pemeliharaan` (`id_pemeliharaan`, `id_aset`, `id_user`, `tgl_lapor`, `deskripsi`, `tindakan`, `biaya_servis`, `status_perbaikan`) VALUES
(2, 2, 4, '2026-12-05', 'Server down', 'cek log dan status server', 0.00, 'menunggu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_aset` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tgl_peminjaman` date NOT NULL,
  `tgl_kembali_rencana` date NOT NULL,
  `tgl_realisasi` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak','dikembalikan') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_aset`, `id_user`, `tgl_peminjaman`, `tgl_kembali_rencana`, `tgl_realisasi`, `keterangan`, `status`) VALUES
(1, 5, 5, '2026-12-05', '2026-12-19', NULL, 'untuk latihan', 'disetujui');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_panjang` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_panjang`, `email`, `password`, `role`) VALUES
(4, 'Admin', 'adminkece@gmail.com', '$2y$10$wgM1D4UTMAYqs5XeFza3auyXd/G1u6kw.n.VsT4Ryf8TflOyybCiW', 'admin'),
(5, 'ayam', 'ayam@scoutware.it', '$2y$10$z1A0YsWsVHRbGMiEDYFHM.cACYLBjaAU1eUrKr5iN1LqbKTuF666a', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aset`
--
ALTER TABLE `aset`
  ADD PRIMARY KEY (`id_aset`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_lokasi` (`id_lokasi`);

--
-- Indeks untuk tabel `draft_aset`
--
ALTER TABLE `draft_aset`
  ADD PRIMARY KEY (`id_draf`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indeks untuk tabel `pemeliharaan`
--
ALTER TABLE `pemeliharaan`
  ADD PRIMARY KEY (`id_pemeliharaan`),
  ADD KEY `id_aset` (`id_aset`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_aset` (`id_aset`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aset`
--
ALTER TABLE `aset`
  MODIFY `id_aset` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `draft_aset`
--
ALTER TABLE `draft_aset`
  MODIFY `id_draf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pemeliharaan`
--
ALTER TABLE `pemeliharaan`
  MODIFY `id_pemeliharaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `aset`
--
ALTER TABLE `aset`
  ADD CONSTRAINT `aset_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `aset_ibfk_2` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`);

--
-- Ketidakleluasaan untuk tabel `pemeliharaan`
--
ALTER TABLE `pemeliharaan`
  ADD CONSTRAINT `pemeliharaan_ibfk_1` FOREIGN KEY (`id_aset`) REFERENCES `aset` (`id_aset`),
  ADD CONSTRAINT `pemeliharaan_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_aset`) REFERENCES `aset` (`id_aset`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
