-- ============================================================
-- WEB SISTEM INFORMASI LAUNDRY
-- Database : db_laundry
-- Acuan    : tugas_valenrevisi.xlsx (sheet 3NF)
-- Struktur : 6 tabel utama + 1 tabel teknis users untuk login
-- ============================================================
-- Keputusan data:
-- 1. Tanggal tiga transaksi mengikuti Data Universal: 24-09-2026.
-- 2. Layanan duplikat L001, L002, L003 disatukan menjadi L001.
-- 3. Berat transaksi mengikuti Data Universal / data transaksi 3NF.
-- 4. Data master yang memiliki spasi berlebih dibersihkan.
-- 5. PF006 (Tanpa Parfum) ditambahkan sebagai opsi sistem yang disepakati.
-- 6. Tidak ada tabel pembatalan, DP, cicilan, atau inventaris.

CREATE DATABASE IF NOT EXISTS db_laundry
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_laundry;

-- ------------------------------------------------------------
-- 1. TABEL PELANGGAN
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan VARCHAR(10) NOT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_telp VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. TABEL BARANG
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS barang (
    id_barang VARCHAR(10) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_barang)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. TABEL PARFUM
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS parfum (
    id_parfum VARCHAR(10) NOT NULL,
    nama_parfum VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_parfum)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. TABEL LAYANAN
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS layanan (
    id_layanan VARCHAR(10) NOT NULL,
    nama_layanan VARCHAR(100) NOT NULL,
    harga_per_kg INT UNSIGNED NOT NULL,
    PRIMARY KEY (id_layanan)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. TABEL TRANSAKSI
-- Total tidak disimpan sebagai kolom terpisah karena dihitung:
-- berat x harga_per_kg dari layanan yang dipilih.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transaksi (
    no_nota VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL,
    id_pelanggan VARCHAR(10) NOT NULL,
    id_layanan VARCHAR(10) NOT NULL,
    berat DECIMAL(5,2) UNSIGNED NOT NULL,
    id_parfum VARCHAR(10) NOT NULL,
    PRIMARY KEY (no_nota),
    KEY idx_transaksi_tanggal (tanggal),
    CONSTRAINT fk_transaksi_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transaksi_layanan
        FOREIGN KEY (id_layanan) REFERENCES layanan (id_layanan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_transaksi_parfum
        FOREIGN KEY (id_parfum) REFERENCES parfum (id_parfum)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. TABEL DETAIL TRANSAKSI
-- Primary Key gabungan: no_nota + id_barang
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_transaksi (
    no_nota VARCHAR(20) NOT NULL,
    id_barang VARCHAR(10) NOT NULL,
    qty INT UNSIGNED NOT NULL,
    PRIMARY KEY (no_nota, id_barang),
    CONSTRAINT fk_detail_transaksi_transaksi
        FOREIGN KEY (no_nota) REFERENCES transaksi (no_nota)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_detail_transaksi_barang
        FOREIGN KEY (id_barang) REFERENCES barang (id_barang)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. TABEL USERS
-- Tabel teknis tambahan untuk login Administrator.
-- Password wajib disimpan sebagai hash dari PHP password_hash().
-- Akun admin dibuat kemudian melalui proses seeder aplikasi.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id_user INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_user),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- ============================================================
-- DATA MASTER DARI SHEET 3NF
-- ============================================================

INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telp) VALUES
('P001', 'Dani Ramdao', '81198765432'),
('P002', 'Nabila', '82167890123'),
('P003', 'Salsa', '81234526689')
ON DUPLICATE KEY UPDATE
    nama_pelanggan = VALUES(nama_pelanggan),
    no_telp = VALUES(no_telp);

INSERT INTO barang (id_barang, nama_barang) VALUES
('B001', 'Baju Kaos'),
('B002', 'Celana Panjang'),
('B003', 'Celana Pendek'),
('B004', 'Kemeja'),
('B005', 'Jaket'),
('B006', 'Handuk'),
('B007', 'Sarung'),
('B008', 'Sprei'),
('B009', 'Rok')
ON DUPLICATE KEY UPDATE
    nama_barang = VALUES(nama_barang);

INSERT INTO parfum (id_parfum, nama_parfum) VALUES
('PF001', 'Lavender'),
('PF002', 'Sakura'),
('PF003', 'Mawar'),
('PF004', 'Bubblegum'),
('PF005', 'Cherry Blossom'),
('PF006', 'Tanpa Parfum')
ON DUPLICATE KEY UPDATE
    nama_parfum = VALUES(nama_parfum);

-- L002 dan L003 disatukan ke L001 karena nama dan harga identik.
INSERT INTO layanan (id_layanan, nama_layanan, harga_per_kg) VALUES
('L001', 'Cuci Kiloan Reguler', 7000)
ON DUPLICATE KEY UPDATE
    nama_layanan = VALUES(nama_layanan),
    harga_per_kg = VALUES(harga_per_kg);

-- ============================================================
-- DATA TRANSAKSI CONTOH DARI EXCEL
-- Semua tanggal mengikuti Data Universal: 24 September 2026.
-- ============================================================

INSERT INTO transaksi
    (no_nota, tanggal, id_pelanggan, id_layanan, berat, id_parfum)
VALUES
    ('INV001', '2026-09-24', 'P001', 'L001', 3.00, 'PF001'),
    ('INV002', '2026-09-24', 'P002', 'L001', 5.00, 'PF002'),
    ('INV003', '2026-09-24', 'P003', 'L001', 2.00, 'PF003')
ON DUPLICATE KEY UPDATE
    tanggal = VALUES(tanggal),
    id_pelanggan = VALUES(id_pelanggan),
    id_layanan = VALUES(id_layanan),
    berat = VALUES(berat),
    id_parfum = VALUES(id_parfum);

-- Rincian pakaian dari tabel DETAIL_TRANSAKSI pada sheet 3NF.
INSERT INTO detail_transaksi (no_nota, id_barang, qty) VALUES
-- INV001: 8 jenis pakaian
('INV001', 'B001', 5),
('INV001', 'B002', 2),
('INV001', 'B003', 2),
('INV001', 'B004', 3),
('INV001', 'B005', 1),
('INV001', 'B006', 2),
('INV001', 'B007', 1),
('INV001', 'B008', 1),
-- INV002: 8 jenis pakaian
('INV002', 'B001', 6),
('INV002', 'B002', 3),
('INV002', 'B003', 2),
('INV002', 'B004', 4),
('INV002', 'B005', 1),
('INV002', 'B006', 1),
('INV002', 'B008', 2),
('INV002', 'B009', 1),
-- INV003: 3 jenis pakaian
('INV003', 'B001', 3),
('INV003', 'B002', 2),
('INV003', 'B005', 1)
ON DUPLICATE KEY UPDATE
    qty = VALUES(qty);

-- ============================================================
-- PEMERIKSAAN DATA SETELAH IMPORT
-- Jalankan SELECT berikut untuk melihat data transaksi lengkap.
-- ============================================================
SELECT
    t.no_nota,
    t.tanggal,
    p.nama_pelanggan,
    l.nama_layanan,
    t.berat,
    l.harga_per_kg,
    (t.berat * l.harga_per_kg) AS total_transaksi,
    pf.nama_parfum
FROM transaksi AS t
JOIN pelanggan AS p ON p.id_pelanggan = t.id_pelanggan
JOIN layanan AS l ON l.id_layanan = t.id_layanan
JOIN parfum AS pf ON pf.id_parfum = t.id_parfum
ORDER BY t.tanggal, t.no_nota;
