CREATE DATABASE IF NOT EXISTS db_stok_barista;
USE db_stok_barista;

DROP TABLE IF EXISTS barang;

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    stok INT NOT NULL,
    stok_minimum INT NOT NULL,
    harga_beli DOUBLE NOT NULL
);

INSERT INTO barang (nama_barang, kategori, satuan, stok, stok_minimum, harga_beli) VALUES
('Biji Kopi Arabika', 'Bahan Baku', 'kg', 10, 3, 120000),
('Biji Kopi Robusta', 'Bahan Baku', 'kg', 4, 3, 95000),
('Biji Kopi House Blend', 'Bahan Baku', 'kg', 3, 3, 110000),
('Biji Kopi Decaf', 'Bahan Baku', 'kg', 2, 2, 140000),
('Kopi Cold Brew Blend', 'Bahan Baku', 'kg', 5, 2, 125000),

('Susu Full Cream', 'Bahan Baku', 'liter', 12, 5, 18000),
('Susu Oat', 'Bahan Baku', 'liter', 3, 3, 32000),
('Susu Almond', 'Bahan Baku', 'liter', 2, 2, 35000),
('Whipping Cream', 'Bahan Baku', 'liter', 2, 2, 42000),

('Sirup Vanilla', 'Bahan Pendukung', 'botol', 6, 2, 45000),
('Sirup Caramel', 'Bahan Pendukung', 'botol', 2, 2, 47000),
('Sirup Hazelnut', 'Bahan Pendukung', 'botol', 1, 2, 49000),
('Sirup Gula Aren', 'Bahan Pendukung', 'botol', 5, 3, 38000),
('Saus Cokelat', 'Bahan Pendukung', 'botol', 2, 2, 43000),
('Saus Caramel', 'Bahan Pendukung', 'botol', 1, 2, 44000),

('Gula Pasir', 'Bahan Baku', 'kg', 18, 5, 15000),
('Gula Aren Bubuk', 'Bahan Baku', 'kg', 4, 3, 28000),
('Cokelat Bubuk', 'Bahan Baku', 'kg', 3, 2, 85000),
('Matcha Powder', 'Bahan Baku', 'kg', 2, 2, 150000),
('Bubuk Taro', 'Bahan Baku', 'kg', 4, 2, 65000),
('Bubuk Red Velvet', 'Bahan Baku', 'kg', 2, 2, 70000),

('Teh Earl Grey', 'Bahan Baku', 'box', 8, 2, 52000),
('Teh Chamomile', 'Bahan Baku', 'box', 2, 2, 58000),

('Air Mineral Galon', 'Bahan Baku', 'pcs', 6, 2, 19000),
('Es Batu', 'Bahan Baku', 'bag', 2, 2, 10000),
('Topping Boba', 'Bahan Baku', 'kg', 3, 2, 40000),
('Topping Jelly', 'Bahan Baku', 'kg', 2, 2, 36000),

('Cup 12 Oz', 'Bahan Pendukung', 'pack', 14, 5, 22000),
('Cup 16 Oz', 'Bahan Pendukung', 'pack', 5, 5, 25000),
('Lid Cup 12/16 Oz', 'Bahan Pendukung', 'pack', 4, 5, 18000),
('Sedotan Kertas', 'Bahan Pendukung', 'pack', 7, 4, 12000),
('Tisu Servis', 'Bahan Pendukung', 'pack', 3, 3, 14000),
('Plastik Take Away', 'Bahan Pendukung', 'pack', 2, 2, 17000),
('Sarung Tangan Plastik', 'Bahan Pendukung', 'box', 4, 3, 27000),
('Filter Paper V60', 'Bahan Pendukung', 'box', 2, 2, 38000),
('Mesin Kasir Roll Paper', 'Bahan Pendukung', 'pack', 3, 2, 28000),
('Espresso Cleaner', 'Bahan Pendukung', 'botol', 1, 1, 95000),
('Sabun Cuci Peralatan', 'Bahan Pendukung', 'botol', 2, 2, 22000),

('Milk Pitcher', 'Peralatan', 'pcs', 6, 2, 75000),
('Tamper Espresso', 'Peralatan', 'pcs', 2, 1, 180000),
('Knock Box', 'Peralatan', 'pcs', 1, 1, 210000),
('Portafilter', 'Peralatan', 'pcs', 3, 2, 350000),
('Shot Glass', 'Peralatan', 'pcs', 8, 4, 25000),
('Digital Scale', 'Peralatan', 'pcs', 2, 1, 160000),
('Termometer Susu', 'Peralatan', 'pcs', 3, 2, 45000),
('Cleaning Brush Grinder', 'Peralatan', 'pcs', 2, 2, 30000),
('Apron Barista', 'Peralatan', 'pcs', 5, 3, 85000),
('Kain Lap Bar', 'Peralatan', 'pcs', 4, 3, 12000),
('French Press', 'Peralatan', 'pcs', 2, 1, 140000),
('Dripper V60', 'Peralatan', 'pcs', 2, 1, 95000);