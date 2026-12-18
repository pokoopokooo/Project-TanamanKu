CREATE DATABASE IF NOT EXISTS `if0_43726924_tanamanku` DEFAULT CHARACTER SET utf8mb4;
USE `if0_43726924_tanamanku`;

SET NAMES utf8mb4;

CREATE TABLE `users` (
  `id_user`     int          NOT NULL AUTO_INCREMENT,
  `nama`        varchar(100) NOT NULL,
  `email`       varchar(100) NOT NULL,
  `password`    varchar(255) NOT NULL,
  `role`        enum('admin','user')     NOT NULL DEFAULT 'user',
  `status`      enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `foto_profil` varchar(255) DEFAULT NULL,
  `created_at`  timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `jenis_tanaman` (
  `id_jenis`   int          NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) NOT NULL,
  `deskripsi`  text         DEFAULT NULL,
  `created_at` timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jenis`),
  UNIQUE KEY `uk_jenis_nama` (`nama_jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tanaman` (
  `id_tanaman`   int          NOT NULL AUTO_INCREMENT,
  `id_user`      int          NOT NULL,
  `id_jenis`     int          NOT NULL,
  `nama_tanaman` varchar(100) NOT NULL,
  `lokasi`       enum('rumah','kebun') NOT NULL DEFAULT 'rumah',
  `tanggal_tanam` date        NOT NULL,
  `foto`         varchar(255) DEFAULT NULL,
  `keterangan`   text         DEFAULT NULL,
  `created_at`   timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tanaman`),
  KEY `idx_tanaman_user` (`id_user`),
  KEY `idx_tanaman_jenis` (`id_jenis`),
  CONSTRAINT `fk_tanaman_user`  FOREIGN KEY (`id_user`)  REFERENCES `users` (`id_user`)         ON DELETE CASCADE  ON UPDATE CASCADE,
  CONSTRAINT `fk_tanaman_jenis` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_tanaman` (`id_jenis`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `catatan_perkembangan` (
  `id_catatan`    int           NOT NULL AUTO_INCREMENT,
  `id_tanaman`    int           NOT NULL,
  `tanggal_catat` date          NOT NULL,
  `tinggi_cm`     decimal(6,2)  NOT NULL,
  `jumlah_daun`   int           NOT NULL,
  `kondisi`       enum('sehat','layu','sakit','mati') NOT NULL DEFAULT 'sehat',
  `catatan`       text          DEFAULT NULL,
  `foto`          varchar(255)  DEFAULT NULL,
  `created_at`    timestamp     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_catatan`),
  KEY `idx_catatan_tanaman_tgl` (`id_tanaman`, `tanggal_catat`),
  CONSTRAINT `fk_catatan_tanaman` FOREIGN KEY (`id_tanaman`) REFERENCES `tanaman` (`id_tanaman`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `status`) VALUES
(1, 'Administrator', 'admin@tanamanku.test', '$2y$10$OCoag7mI9yIwQ5oSUFtkiuKI0Xe.EZ17CxxHv6aHQ4/s/hJAs1ALy', 'admin', 'aktif'),
(2, 'Poko',          'user@tanamanku.test',  '$2y$10$4dy0OjwOWwwboWiNNcHuL.PSGQ4IzDhzhrGifSL4IGsDXkeDwQ142', 'user',  'aktif');

INSERT INTO `jenis_tanaman` (`id_jenis`, `nama_jenis`, `deskripsi`) VALUES
(1, 'Cabai',        'Tanaman buah sayur, cocok di pot maupun kebun.'),
(2, 'Tomat',        'Tanaman buah sayur yang butuh sinar matahari penuh.'),
(3, 'Monstera',     'Tanaman hias daun berlubang, suka cahaya tidak langsung.'),
(4, 'Lidah buaya',  'Sukulen berdaun tebal, tahan kering.'),
(5, 'Mawar',        'Tanaman hias berbunga.'),
(6, 'Anggrek',      'Tanaman hias epifit berbunga.'),
(7, 'Kangkung',     'Sayuran daun yang cepat panen.'),
(8, 'Lainnya',      'Jenis tanaman yang belum ada di daftar.');

INSERT INTO `tanaman` (`id_tanaman`, `id_user`, `id_jenis`, `nama_tanaman`, `lokasi`, `tanggal_tanam`, `keterangan`) VALUES
(1, 2, 1, 'Cabai rawit depan rumah', 'rumah', '2026-10-20', 'Ditanam dari biji, media tanah + pupuk kandang.'),
(2, 2, 3, 'Monstera ruang tamu',     'rumah', '2026-09-05', 'Letakkan dekat jendela, disiram 2x seminggu.');

INSERT INTO `catatan_perkembangan` (`id_tanaman`, `tanggal_catat`, `tinggi_cm`, `jumlah_daun`, `kondisi`, `catatan`) VALUES
(1, '2026-10-27',  3.50,  2, 'sehat', 'Biji sudah berkecambah.'),
(1, '2026-11-03',  7.00,  4, 'sehat', 'Tumbuh normal.'),
(1, '2026-11-10', 12.50,  6, 'sehat', 'Mulai dipupuk.'),
(1, '2026-11-17', 18.00,  9, 'layu',  'Daun sedikit layu siang hari, tambah frekuensi siram.'),
(1, '2026-11-24', 24.00, 12, 'sehat', 'Pulih setelah disiram rutin.'),
(1, '2026-12-01', 31.50, 16, 'sehat', 'Mulai muncul calon bunga.'),
(2, '2026-11-01', 40.00,  8, 'sehat', NULL),
(2, '2026-11-15', 43.00,  9, 'sehat', 'Satu daun baru terbuka.');
