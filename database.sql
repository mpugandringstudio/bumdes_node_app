-- SQL Schema for BUMDes Digital Management System

-- 1. Table Armada (Master Kendaraan)
CREATE TABLE armada (
    id VARCHAR(36) PRIMARY KEY,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL, -- 'Tanki CPO', 'Bak Terbuka', 'Double Cabin'
    max_capacity INT NOT NULL, -- In Kg
    service_date DATE,
    tax_date DATE,
    status VARCHAR(20) DEFAULT 'Available' -- 'Available', 'Maintenance', 'On Road'
);

-- 2. Table Surat Jalan (Logistik)
CREATE TABLE surat_jalan (
    id VARCHAR(36) PRIMARY KEY,
    armada_id VARCHAR(36) REFERENCES armada(id),
    driver_name VARCHAR(100) NOT NULL,
    load_type VARCHAR(50) NOT NULL, -- 'CPO', 'Limbah Pabrik', 'Jangkos', 'Kernel'
    weight_bruto DECIMAL(15, 2) NOT NULL,
    weight_tara DECIMAL(15, 2) NOT NULL,
    weight_netto DECIMAL(15, 2) NOT NULL,
    destination TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'In Transit', -- 'In Transit', 'Completed'
    delivery_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table Booking (Peminjaman Unit)
CREATE TABLE booking (
    id VARCHAR(36) PRIMARY KEY,
    vehicle_id VARCHAR(36) REFERENCES armada(id),
    user_id VARCHAR(36),
    user_name VARCHAR(100),
    start_date TIMESTAMP NOT NULL,
    end_date TIMESTAMP NOT NULL,
    purpose TEXT
);

-- 4. Table Warehouse Stock (Inventaris)
CREATE TABLE warehouse_stock (
    id VARCHAR(36) PRIMARY KEY,
    product_type VARCHAR(50) NOT NULL UNIQUE, -- 'Bungkil Sawit', 'Beras'
    current_stock DECIMAL(15, 2) DEFAULT 0,
    min_stock DECIMAL(15, 2) DEFAULT 0
);

-- 5. Table Inventory Logs (Arus Barang)
CREATE TABLE inventory_logs (
    id VARCHAR(36) PRIMARY KEY,
    product_type VARCHAR(50) NOT NULL,
    type VARCHAR(10) NOT NULL, -- 'IN', 'OUT'
    quantity DECIMAL(15, 2) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Table BRILink Transactions
CREATE TABLE brilink_transactions (
    id VARCHAR(36) PRIMARY KEY,
    type VARCHAR(100) NOT NULL, -- 'Tarik Tunai', 'Transfer', 'Pembayaran Tagihan/Token'
    amount DECIMAL(15, 2) NOT NULL,
    admin_fee DECIMAL(15, 2) DEFAULT 0,
    total DECIMAL(15, 2) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'Success'
);

-- 7. Table BRILink Summary (Keseimbangan Kas)
CREATE TABLE brilink_summary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cash_balance DECIMAL(15, 2) DEFAULT 0,
    bank_balance DECIMAL(15, 2) DEFAULT 0,
    last_recon_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data Injection (Optional)
INSERT INTO warehouse_stock (id, product_type, current_stock, min_stock) VALUES 
('s1', 'Bungkil Sawit', 450.5, 50.0),
('s2', 'Beras', 1200.0, 200.0),
('s3', 'Pupuk NPK', 15.0, 10.0);

INSERT INTO armada (id, plate_number, type, max_capacity, tax_date, status) VALUES 
('a1', 'BA 1234 XY', 'Tanki CPO', 10000, '2024-12-31', 'Available'),
('a2', 'BA 5678 ZY', 'Double Cabin', 1500, '2024-10-15', 'Available'),
('a3', 'BA 9012 AY', 'Bak Terbuka', 4000, '2025-01-20', 'Maintenance');

INSERT INTO brilink_summary (cash_balance, bank_balance) VALUES (25000000, 150000000);

-- 8. Table Users
CREATE TABLE users (
    id VARCHAR(36) PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL, -- 'Admin', 'Operator Gudang', 'Operator Armada', 'Kasir BRILink'
    status VARCHAR(20) DEFAULT 'Active', -- 'Active', 'Inactive'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin account (password: admin123)
INSERT INTO users (id, username, password, full_name, role, status) 
VALUES (UUID(), 'admin', '$2y$10$O4Dl00WUHN63R4U2lt8Hv.PVg9OMymyIuiMPNbjAJRjvqRXCybb42', 'Super Admin', 'Admin', 'Active');

-- 9. Table Master Pekerja (Untuk Autofill)
CREATE TABLE master_pekerja (
    id VARCHAR(36) PRIMARY KEY,
    nama_pekerja VARCHAR(100) NOT NULL UNIQUE,
    status_unit VARCHAR(50),
    status_spk VARCHAR(50)
);

-- 10. Table Formula Values (Parameter Kalkulasi)
CREATE TABLE formula_value (
    formula_key VARCHAR(50) PRIMARY KEY,
    formula_value DECIMAL(15, 2) NOT NULL,
    description TEXT
);

INSERT INTO formula_value (formula_key, formula_value, description) VALUES 
('trip_hk_dtcpo', 100000.00, 'Fee per Trip HK CPO'),
('trip_insentip_dtcpo', 50000.00, 'Fee per Trip Insentif CPO'),
('persenpph_dtcpo', 2.00, 'Persentase PPh CPO'),
('kontrak_dtcpo', 10.00, 'Persentase Kontrak BUMDes CPO'),
('rpu_dtlimbah', 150000.00, 'Nominal Realisasi Pemakaian Unit DT Limbah (Per Hari)'),
('kontrak_dtlimbah', 15.00, 'Persentase Kontrak BUMDes DT Limbah'),
('rpu_dtjangkos', 150000.00, 'Nominal Realisasi Pemakaian Unit DT Jangkos (Per Hari)'),
('kontrak_dtjangkos', 15.00, 'Persentase Kontrak BUMDes DT Jangkos'),
('rpu_dtkernel', 150000.00, 'Nominal Realisasi Pemakaian Unit DT Kernel (Per Hari)'),
('kontrak_dtkernel', 15.00, 'Persentase Kontrak BUMDes DT Kernel');

-- 12. Table Pemasukan Fee Unit (Consolidated: Limbah, Jangkos, Kernel)
CREATE TABLE pemasukan_fee_unit (
    id VARCHAR(36) PRIMARY KEY,
    unit_type VARCHAR(20) NOT NULL, -- 'LIMBAH', 'JANGKOS', 'KERNEL'
    dibayarkan VARCHAR(100),
    status_unit VARCHAR(50),
    status_spk VARCHAR(50),
    bulan INT,
    tahun INT,
    hari_kerja DECIMAL(15, 2),
    hari_lembur DECIMAL(15, 2),
    total_tonase DECIMAL(15, 2),
    pph DECIMAL(15, 2),
    nilai DECIMAL(15, 2),
    nilai_kontrak_bumdes DECIMAL(15, 2),
    keterangan VARCHAR(50),
    user_created VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_deleted VARCHAR(100),
    date_deleted DATETIME
);

-- 13. Table Pemasukan Fee Rental Kecil (Consolidated AD & WSB)
CREATE TABLE pemasukan_fee_rental (
    id VARCHAR(36) PRIMARY KEY,
    rental_type VARCHAR(10) NOT NULL, -- 'AD' or 'WSB'
    nama_pekerja VARCHAR(100),
    status_unit VARCHAR(50),
    status_spk VARCHAR(50),
    bulan INT,
    tahun INT,
    dibayarkan VARCHAR(100),
    nomor_ba VARCHAR(100),
    harga_per_kg DECIMAL(15, 2),
    volume DECIMAL(15, 2),
    fee_spk DECIMAL(15, 2),
    keterangan VARCHAR(50),
    user_created VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_deleted VARCHAR(100),
    date_deleted DATETIME
);
