-- Jalankan file ini di phpMyAdmin (XAMPP) untuk membuat database awal
-- Cara: buka phpMyAdmin > New > beri nama "pln_monitoring" > tab Import > pilih file ini

CREATE DATABASE IF NOT EXISTS pln_monitoring;
USE pln_monitoring;

CREATE TABLE driver (
    id_driver INT AUTO_INCREMENT PRIMARY KEY,
    nama_driver VARCHAR(100) NOT NULL,
    unit_kerja VARCHAR(50),
    no_sim VARCHAR(30),
    jenis_sim ENUM('SIM A', 'SIM B1', 'SIM B2'),
    tgl_berlaku_sim DATE,
    status_driver ENUM('Aktif', 'Cuti', 'Sakit', 'Nonaktif') DEFAULT 'Aktif',
    dokumen_sim VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kendaraan (
    id_kendaraan INT AUTO_INCREMENT PRIMARY KEY,
    plat_nomor VARCHAR(15) NOT NULL UNIQUE,
    jenis_kendaraan VARCHAR(50),
    unit_kerja VARCHAR(50),
    status_kendaraan ENUM('Aktif', 'Servis', 'Rusak', 'Nonaktif') DEFAULT 'Aktif',
    tgl_berlaku_stnk DATE,
    tgl_berlaku_kir DATE,
    id_driver_tetap INT NULL,
    dokumen_stnk VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_driver_tetap) REFERENCES driver(id_driver) ON DELETE SET NULL
);

-- Contoh data awal (opsional, boleh dihapus)
INSERT INTO driver (nama_driver, unit_kerja, no_sim, jenis_sim, tgl_berlaku_sim, status_driver) VALUES
('Andi', 'Rayon Palembang', '1234567890', 'SIM A', '2027-07-20', 'Aktif'),
('Adil', 'Rayon Jambi', '2345678901', 'SIM B1', '2026-08-01', 'Cuti'),
('Yana', 'Rayon Bengkulu', '3456789012', 'SIM A', '2028-01-15', 'Aktif');

INSERT INTO kendaraan (plat_nomor, jenis_kendaraan, unit_kerja, status_kendaraan, tgl_berlaku_stnk, tgl_berlaku_kir, id_driver_tetap) VALUES
('BG 1134 AAG', 'Mobil Dinas', 'Rayon Palembang', 'Aktif', '2026-07-12', '2026-12-01', 1),
('BG 1917 AAF', 'Mobil Dinas', 'Rayon Jambi', 'Servis', '2027-03-10', '2027-03-10', 2),
('BG 1908 AAF', 'Pickup', 'Rayon Bengkulu', 'Aktif', '2027-05-05', '2027-05-05', 3);
