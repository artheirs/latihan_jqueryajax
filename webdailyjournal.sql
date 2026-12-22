-- Database webdailyjournal (project daily journal)
-- Import lewat phpMyAdmin: tab Import, pilih berkas ini, klik Go.
-- Perhatian: tabel user dan article yang lama akan diganti.
CREATE DATABASE IF NOT EXISTS `webdailyjournal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `webdailyjournal`;

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- akun contoh untuk latihan: password = md5('123456')
INSERT INTO `user` (`username`, `password`, `foto`) VALUES
('admin', 'e10adc3949ba59abbe56e057f20f883e', NULL);

DROP TABLE IF EXISTS `article`;
CREATE TABLE `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `article` (`judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
('Cara Kerja Web', 'Browser meminta, server menjawab. Hampir semua halaman web berawal dari pola client-server ini.', 'card1_cara_kerja_web.jpg', '2026-09-22 19:00:00', 'admin'),
('HTML Dasar', 'Kerangka sebuah halaman: heading, paragraf, link, gambar, dan list. Semuanya ditulis dengan tag.', 'card2_html_dasar.jpg', '2026-09-29 19:00:00', 'admin'),
('HTML Lanjutan', 'Tag semantik HTML5 seperti header, main, dan footer, lalu tabel dan form dengan tipe input baru.', 'card3_html_lanjutan.jpg', '2026-10-06 19:00:00', 'admin'),
('CSS Lanjutan', 'Flexbox menata item dalam satu baris atau kolom. Media query mengubah tata letak sesuai lebar layar.', 'card4_flexbox.jpg', '2026-10-20 19:00:00', 'admin'),
('Bootstrap', 'Framework CSS siap pakai. Grid, navbar, card, dan carousel tinggal dipanggil lewat class.', 'card5_bootstrap.jpg', '2026-10-27 19:00:00', 'admin');
