-- SPDPK - Database MySQL / MariaDB
-- PERINGATAN: import file ini akan MENGHAPUS dan membuat ulang tabel.
CREATE DATABASE IF NOT EXISTS db_catcare CHARACTER SET utf8mb4;
USE catcare;

DROP TABLE IF EXISTS aturan_detail, aturan, gejala, penyakit, diagnosa, aktivitas, admin;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  token_ingat VARCHAR(64) NULL
) ENGINE=InnoDB;

CREATE TABLE penyakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  kategori VARCHAR(100) NOT NULL,
  penanganan TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE gejala (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE aturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  penyakit_id INT NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (penyakit_id) REFERENCES penyakit(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE aturan_detail (
  aturan_id INT NOT NULL,
  gejala_id INT NOT NULL,
  PRIMARY KEY (aturan_id, gejala_id),
  FOREIGN KEY (aturan_id) REFERENCES aturan(id) ON DELETE CASCADE,
  FOREIGN KEY (gejala_id) REFERENCES gejala(id)
) ENGINE=InnoDB;

CREATE TABLE diagnosa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  token VARCHAR(32) NOT NULL,
  tanggal DATETIME NOT NULL,
  pemilik VARCHAR(100) NOT NULL,
  nama_kucing VARCHAR(100) NOT NULL,
  umur VARCHAR(100) NOT NULL,
  jenis_kelamin VARCHAR(10) NOT NULL,
  gejala_dipilih TEXT NOT NULL,
  gejala_cocok TEXT NOT NULL,
  hasil VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  penanganan TEXT NOT NULL,
  aturan VARCHAR(10) NOT NULL,
  kemungkinan_lain TEXT NOT NULL,
  status VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE aktivitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  keterangan VARCHAR(100) NOT NULL,
  waktu DATETIME NOT NULL
) ENGINE=InnoDB;

-- Login awal: admin / admin123
INSERT INTO admin (id, username, password) VALUES (1, 'admin', '$2y$10$GyHA//WSXlqJgZCzS1tyM.tOOZ7rRkIPYC4/.if0IKoyrmhi7fDV.');

INSERT INTO penyakit (id, kode, nama, deskripsi, kategori, penanganan) VALUES
(1, 'P001', 'Flu Kucing', 'Infeksi saluran pernapasan ringan pada kucing.', 'Pernapasan', 'Jaga suhu tubuh dan berikan makanan bergizi. Periksakan ke dokter hewan bila tidak mau makan atau sesak napas.'),
(2, 'P002', 'Cacingan', 'Infeksi parasit pada saluran pencernaan.', 'Pencernaan', 'Bersihkan kotak pasir dan konsultasikan obat cacing ke dokter hewan.'),
(3, 'P003', 'Jamur Kulit', 'Infeksi jamur pada kulit dan bulu.', 'Kulit', 'Pisahkan dari hewan lain, cuci tangan setelah memegang, dan periksakan ke dokter hewan.'),
(4, 'P004', 'Diare', 'Gangguan pencernaan dengan kotoran cair.', 'Pencernaan', 'Pastikan air minum selalu tersedia. Periksakan bila lebih dari sehari, berdarah, atau kucing lemas.'),
(5, 'P005', 'Scabies', 'Penyakit kulit akibat tungau.', 'Kulit', 'Pisahkan dari hewan lain, cuci alas tidur, dan periksakan ke dokter hewan.'),
(6, 'P006', 'Tungau Telinga', 'Infestasi tungau di dalam telinga.', 'Telinga', 'Jangan mengorek telinga. Periksakan ke dokter hewan.'),
(7, 'P007', 'Infestasi Kutu', 'Kutu pada bulu dan kulit kucing.', 'Kulit', 'Cuci alas tidur dan tanyakan obat kutu yang aman ke dokter hewan. Jangan pakai obat kutu anjing.'),
(8, 'P008', 'Stomatitis', 'Peradangan pada rongga mulut.', 'Mulut', 'Berikan makanan lunak dan periksakan ke dokter hewan.'),
(9, 'P009', 'Konjungtivitis', 'Peradangan selaput mata.', 'Mata', 'Usap kotoran mata dengan kapas basah bersih, jangan pakai obat tetes manusia, lalu periksakan.'),
(10, 'P010', 'Panleukopenia', 'Infeksi virus yang serius dan sangat menular.', 'Virus', 'Segera bawa ke dokter hewan. Kondisi ini darurat. Pisahkan dari kucing lain.'),
(11, 'P011', 'Gangguan Saluran Kemih', 'Masalah pada kandung kemih atau saluran kencing.', 'Perkemihan', 'Segera bawa ke dokter hewan. Kucing yang tidak bisa kencing adalah kondisi darurat.'),
(12, 'P012', 'Gastroenteritis', 'Peradangan lambung dan usus.', 'Pencernaan', 'Segera bawa ke dokter hewan. Jaga agar air minum tersedia.');

INSERT INTO gejala (id, kode, nama, deskripsi, kategori) VALUES
(1, 'G001', 'Demam', 'Suhu tubuh meningkat', 'Fisik'),
(2, 'G002', 'Bersin', 'Bersin berulang', 'Pernapasan'),
(3, 'G003', 'Nafsu Makan Turun', 'Nafsu makan menurun', 'Pencernaan'),
(4, 'G004', 'Diare', 'Buang air besar cair', 'Pencernaan'),
(5, 'G005', 'Mata Berair', 'Mata mengeluarkan cairan', 'Mata'),
(6, 'G006', 'Lemas', 'Kucing kurang aktif', 'Fisik'),
(7, 'G007', 'Hidung Berlendir', 'Keluar lendir dari hidung', 'Pernapasan'),
(8, 'G008', 'Muntah', 'Memuntahkan makanan atau cairan', 'Pencernaan'),
(9, 'G009', 'Perut Buncit', 'Perut tampak membesar', 'Pencernaan'),
(10, 'G010', 'Berat Badan Turun', 'Tubuh semakin kurus', 'Fisik'),
(11, 'G011', 'Cacing pada Kotoran', 'Terlihat cacing atau telurnya di kotoran', 'Pencernaan'),
(12, 'G012', 'Bulu Rontok Melingkar', 'Kebotakan berbentuk bulat', 'Kulit'),
(13, 'G013', 'Kulit Bersisik', 'Kulit kering dan bersisik', 'Kulit'),
(14, 'G014', 'Gatal / Sering Menggaruk', 'Sering menggaruk tubuh', 'Kulit'),
(15, 'G015', 'Sering Menggaruk Telinga', 'Telinga sering digaruk', 'Telinga'),
(16, 'G016', 'Kotoran Telinga Hitam', 'Kotoran gelap di dalam telinga', 'Telinga'),
(17, 'G017', 'Sering Menggelengkan Kepala', 'Kepala sering digoyangkan', 'Telinga'),
(18, 'G018', 'Kutu Terlihat pada Bulu', 'Tampak kutu atau kotoran kutu', 'Kulit'),
(19, 'G019', 'Sariawan', 'Luka di dalam mulut', 'Mulut'),
(20, 'G020', 'Air Liur Berlebih', 'Mulut sering berliur', 'Mulut'),
(21, 'G021', 'Bau Mulut', 'Napas berbau tidak sedap', 'Mulut'),
(22, 'G022', 'Gusi Merah / Bengkak', 'Peradangan pada gusi', 'Mulut'),
(23, 'G023', 'Mata Merah', 'Selaput mata memerah', 'Mata'),
(24, 'G024', 'Kotoran Mata Kental', 'Belek kental atau lengket', 'Mata'),
(25, 'G025', 'Sulit Buang Air Kecil', 'Mengejan saat kencing', 'Perkemihan'),
(26, 'G026', 'Urine Berdarah', 'Kencing bercampur darah', 'Perkemihan'),
(27, 'G027', 'Sering Menjilat Area Kelamin', 'Menjilat area kelamin terus-menerus', 'Perkemihan'),
(28, 'G028', 'Dehidrasi', 'Gusi kering dan kulit lambat kembali', 'Fisik');

INSERT INTO aturan (id, kode, penyakit_id) VALUES
(1, 'A001', 1),
(2, 'A002', 1),
(3, 'A003', 2),
(4, 'A004', 2),
(5, 'A005', 3),
(6, 'A006', 4),
(7, 'A007', 5),
(8, 'A008', 6),
(9, 'A009', 7),
(10, 'A010', 8),
(11, 'A011', 8),
(12, 'A012', 9),
(13, 'A013', 10),
(14, 'A014', 11),
(15, 'A015', 12);

INSERT INTO aturan_detail (aturan_id, gejala_id) VALUES
(1, 1),
(1, 2),
(2, 2),
(2, 5),
(2, 7),
(3, 11),
(4, 9),
(4, 10),
(4, 3),
(5, 12),
(5, 13),
(6, 4),
(7, 14),
(7, 13),
(8, 15),
(8, 16),
(8, 17),
(9, 18),
(9, 14),
(10, 19),
(10, 20),
(10, 21),
(11, 22),
(11, 21),
(12, 23),
(12, 24),
(13, 1),
(13, 8),
(13, 4),
(13, 6),
(13, 3),
(14, 25),
(14, 26),
(15, 8),
(15, 4),
(15, 28);

-- Contoh riwayat sesuai desain
INSERT INTO diagnosa (token, tanggal, pemilik, nama_kucing, umur, jenis_kelamin, gejala_dipilih, gejala_cocok, hasil, deskripsi, penanganan, aturan, kemungkinan_lain, status) VALUES
('', '2025-06-08 10:00:00', 'Rudi Hartono', 'Mimi', '2 Tahun', 'Jantan', 'Bulu Rontok Melingkar, Kulit Bersisik', 'Bulu Rontok Melingkar, Kulit Bersisik', 'Jamur Kulit', 'Infeksi jamur pada kulit dan bulu.', 'Pisahkan dari hewan lain, cuci tangan setelah memegang, dan periksakan ke dokter hewan.', 'A005', '', 'Selesai');
INSERT INTO diagnosa (token, tanggal, pemilik, nama_kucing, umur, jenis_kelamin, gejala_dipilih, gejala_cocok, hasil, deskripsi, penanganan, aturan, kemungkinan_lain, status) VALUES
('', '2025-06-10 10:00:00', 'Ani Lestari', 'Luna', '2 Tahun', 'Jantan', 'Cacing pada Kotoran', 'Cacing pada Kotoran', 'Cacingan', 'Infeksi parasit pada saluran pencernaan.', 'Bersihkan kotak pasir dan konsultasikan obat cacing ke dokter hewan.', 'A003', '', 'Selesai');
INSERT INTO diagnosa (token, tanggal, pemilik, nama_kucing, umur, jenis_kelamin, gejala_dipilih, gejala_cocok, hasil, deskripsi, penanganan, aturan, kemungkinan_lain, status) VALUES
('', '2025-06-12 10:00:00', 'Budi Santoso', 'Momo', '2 Tahun', 'Jantan', 'Demam, Bersin', 'Demam, Bersin', 'Flu Kucing', 'Infeksi saluran pernapasan ringan pada kucing.', 'Jaga suhu tubuh dan berikan makanan bergizi. Periksakan ke dokter hewan bila tidak mau makan atau sesak napas.', 'A001', '', 'Selesai');
