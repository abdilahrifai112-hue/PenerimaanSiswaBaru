-- phpMyAdmin SQL Dump
-- Waktu pembuatan: 13 Jul 2026

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: `ppdb_smu_x`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `calon_siswa`;
DROP TABLE IF EXISTS `jalur_pendaftaran`;
DROP TABLE IF EXISTS `jurusan`;

-- --------------------------------------------------------
-- Struktur tabel `jurusan`
-- --------------------------------------------------------
CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`) VALUES
(1, 'MIPA (Ilmu Pengetahuan Alam)'),
(2, 'IPS (Ilmu Pengetahuan Sosial)'),
(3, 'Bahasa dan Budaya');

-- --------------------------------------------------------
-- Struktur tabel `jalur_pendaftaran`
-- --------------------------------------------------------
CREATE TABLE `jalur_pendaftaran` (
  `id_jalur` int(11) NOT NULL,
  `nama_jalur` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jalur_pendaftaran` (`id_jalur`, `nama_jalur`) VALUES
(1, 'Zonasi'),
(2, 'Prestasi Akademik'),
(3, 'Prestasi Non-Akademik'),
(4, 'Afirmasi (Keluarga Tidak Mampu)'),
(5, 'Perpindahan Tugas Orang Tua');

-- --------------------------------------------------------
-- Struktur tabel `calon_siswa`
-- --------------------------------------------------------
CREATE TABLE `calon_siswa` (
  `id_siswa` int(11) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `id_jalur` int(11) NOT NULL,
  `pas_foto` varchar(255) DEFAULT NULL,
  `tanggal_daftar` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `calon_siswa` (`id_siswa`, `nisn`, `nama_lengkap`, `asal_sekolah`, `tanggal_lahir`, `jenis_kelamin`, `id_jurusan`, `id_jalur`, `pas_foto`, `tanggal_daftar`) VALUES
(1, '0081234567', 'Budi Santoso', 'SMPN 1 Jakarta', '2008-05-15', 'Laki-laki', 1, 2, 'https://placehold.co/150x200/004080/ffffff?text=Budi', '2026-07-13 08:00:00'),
(2, '0097654321', 'Siti Aminah', 'SMPN 2 Bandung', '2009-08-20', 'Perempuan', 2, 1, 'https://placehold.co/150x200/004080/ffffff?text=Siti', '2026-07-13 09:30:00');

-- --------------------------------------------------------
-- Indexes for dumped tables
-- --------------------------------------------------------

ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

ALTER TABLE `jalur_pendaftaran`
  ADD PRIMARY KEY (`id_jalur`);

ALTER TABLE `calon_siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `id_jurusan` (`id_jurusan`),
  ADD KEY `id_jalur` (`id_jalur`);

-- --------------------------------------------------------
-- AUTO_INCREMENT for dumped tables
-- --------------------------------------------------------

ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `jalur_pendaftaran`
  MODIFY `id_jalur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `calon_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- --------------------------------------------------------
-- Constraints for dumped tables
-- --------------------------------------------------------

ALTER TABLE `calon_siswa`
  ADD CONSTRAINT `fk_jalur` FOREIGN KEY (`id_jalur`) REFERENCES `jalur_pendaftaran` (`id_jalur`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;
