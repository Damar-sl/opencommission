CREATE DATABASE IF NOT EXISTS `commissiondb`;
USE `commissiondb`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','artist','pemesan') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `jenis_commission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `harga` int NOT NULL,
  `estimasi_hari` int NOT NULL DEFAULT 7,
  `batas_slot` int NOT NULL DEFAULT 5,
  `status` enum('buka','tutup') NOT NULL DEFAULT 'buka',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_jenis` int NOT NULL,
  `deskripsi` varchar(500) NOT NULL,
  `tautan_referensi` varchar(255) DEFAULT NULL,
  `kontak` varchar(30) NOT NULL,
  `teknik` enum('tradisional','digital') NOT NULL DEFAULT 'digital',
  `tahap` enum('pending','diterima','sketsa','menunggu_persetujuan','warna','selesai','ditolak') NOT NULL DEFAULT 'pending',
  `status_bayar` enum('belum','menunggu_verifikasi','lunas') NOT NULL DEFAULT 'belum',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `users` (`user`, `pass`, `role`) VALUES
('artist1', MD5('artist1'), 'artist'),
('pemesan1', MD5('pemesan1'), 'pemesan');

INSERT INTO `jenis_commission` (`nama`, `deskripsi`, `harga`, `estimasi_hari`, `batas_slot`, `status`)
SELECT x.nama, x.deskripsi, x.harga, x.estimasi_hari, x.batas_slot, 'buka'
FROM (
  SELECT 'Headshot' AS nama, 'Gambar kepala sampai bahu' AS deskripsi, 50000 AS harga, 5 AS estimasi_hari, 5 AS batas_slot
  UNION ALL
  SELECT 'Half Body', 'Gambar kepala sampai pinggang atau paha', 100000, 7, 4
  UNION ALL
  SELECT 'Full Body', 'Gambar seluruh badan karakter', 150000, 10, 3
) x
WHERE NOT EXISTS (SELECT 1 FROM `jenis_commission`);
ALTER TABLE pesanan ADD COLUMN teknik ENUM('tradisional', 'digital') NOT NULL DEFAULT 'digital' AFTER kontak;
ALTER TABLE pesanan ADD COLUMN alamat VARCHAR(255) DEFAULT NULL AFTER teknik;
