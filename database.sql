CREATE DATABASE IF NOT EXISTS gym_management;
USE gym_management;

CREATE TABLE members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    paket ENUM('Gold','Silver','Platinum') NOT NULL,
    tanggal_join DATE NOT NULL,
    status ENUM('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
    foto_profil VARCHAR(255) DEFAULT NULL,
    berat_badan DECIMAL(5,2) DEFAULT NULL,
    tinggi_badan DECIMAL(5,2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE trainers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100) DEFAULT NULL,
    no_telepon VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE member_trainer (
    id INT PRIMARY KEY AUTO_INCREMENT,
    member_id INT NOT NULL,
    trainer_id INT NOT NULL,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE CASCADE
);

CREATE TABLE presensi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    member_id INT NOT NULL,
    tanggal_kunjungan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    keterangan VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

INSERT INTO trainers (nama, spesialisasi, no_telepon) VALUES
('Andi Pratama', 'Bodybuilding & Strength Training', '081234567890'),
('Siti Rahmawati', 'Yoga & Flexibility', '081234567891'),
('Budi Santoso', 'Cardio & HIIT', '081234567892'),
('Dewi Lestari', 'Zumba & Aerobics', '081234567893');

INSERT INTO members (nama, paket, tanggal_join, status, berat_badan, tinggi_badan) VALUES
('Ahmad Fauzi', 'Gold', '2026-01-15', 'Aktif', 72.50, 175.00),
('Bella Safira', 'Platinum', '2026-03-01', 'Aktif', 58.00, 163.00),
('Charlie Wijaya', 'Silver', '2025-11-20', 'Tidak Aktif', 80.00, 170.00),
('Diana Putri', 'Gold', '2026-05-10', 'Aktif', 62.00, 165.00),
('Eko Prasetyo', 'Platinum', '2026-06-01', 'Aktif', 68.00, 172.00);

INSERT INTO member_trainer (member_id, trainer_id) VALUES
(1, 1), (1, 3),
(2, 2), (2, 4),
(3, 1),
(4, 2),
(5, 3);

INSERT INTO presensi (member_id, tanggal_kunjungan) VALUES
(1, '2026-06-01 08:30:00'), (1, '2026-06-03 09:00:00'), (1, '2026-06-05 08:45:00'),
(2, '2026-06-01 07:00:00'), (2, '2026-06-02 07:15:00'), (2, '2026-06-04 07:30:00'),
(3, '2026-05-20 10:00:00'),
(4, '2026-06-02 16:00:00'), (4, '2026-06-04 16:30:00'),
(5, '2026-06-03 06:00:00'), (5, '2026-06-05 06:15:00');
