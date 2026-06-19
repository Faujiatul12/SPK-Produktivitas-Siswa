CREATE DATABASE IF NOT EXISTS spk_hybrid;
USE spk_hybrid;

CREATE TABLE IF NOT EXISTS kriteria (
    id_kriteria VARCHAR(5) PRIMARY KEY,
    nama_kriteria VARCHAR(50) NOT NULL,
    bobot DOUBLE NOT NULL,
    tipe ENUM('benefit', 'cost') DEFAULT 'benefit'
);

INSERT INTO kriteria (id_kriteria, nama_kriteria, bobot, tipe) VALUES
('C1', 'Nilai Academic', 0.4543, 'benefit'),
('C2', 'Persentase Kehadiran', 0.2218, 'benefit'),
('C3', 'Nilai Tugas', 0.1725, 'benefit'),
('C4', 'Skor Keaktifan', 0.0868, 'benefit'),
('C5', 'Tren Skor', 0.0645, 'benefit')
ON DUPLICATE KEY UPDATE bobot=VALUES(bobot);

CREATE TABLE IF NOT EXISTS model_topsis (
    id_kriteria VARCHAR(5) PRIMARY KEY,
    pembagi_euclidean DOUBLE NOT NULL,
    solusi_ideal_positif DOUBLE NOT NULL,
    solusi_ideal_negatif DOUBLE NOT NULL,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS status_model (
    id INT PRIMARY KEY DEFAULT 1,
    is_trained TINYINT(1) DEFAULT 0,
    tanggal_training DATETIME NULL,
    jumlah_sampel INT DEFAULT 0
);
INSERT INTO status_model (id, is_trained) VALUES (1, 0) ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(20) NOT NULL
);
INSERT INTO kelas (id_kelas, nama_kelas) VALUES (1, 'TKJ2') ON DUPLICATE KEY UPDATE nama_kelas=VALUES(nama_kelas);

CREATE TABLE IF NOT EXISTS siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT,
    nama_siswa VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS nilai_siswa (
    id_nilai INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT UNIQUE,
    C1 DOUBLE NOT NULL,
    C2 DOUBLE NOT NULL,
    C3 DOUBLE NOT NULL,
    C4 DOUBLE NOT NULL,
    C5 DOUBLE NOT NULL,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS hasil_spk (
    id_siswa INT PRIMARY KEY,
    nilai_v DOUBLE NOT NULL,
    ranking INT NOT NULL,
    cluster_label VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE
);