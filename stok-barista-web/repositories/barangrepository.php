<?php
namespace App\Repositories;

use App\Models\Barang;
use mysqli;

class BarangRepository
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $result = $this->conn->query("SELECT * FROM barang ORDER BY id_barang ASC");
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = new Barang(
                (int) $row['id_barang'],
                $row['nama_barang'],
                $row['kategori'],
                $row['satuan'],
                (int) $row['stok'],
                (int) $row['stok_minimum'],
                (float) $row['harga_beli']
            );
        }

        return $data;
    }

    public function getById(int $id): ?Barang
    {
        $stmt = $this->conn->prepare("SELECT * FROM barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            return null;
        }

        return new Barang(
            (int) $row['id_barang'],
            $row['nama_barang'],
            $row['kategori'],
            $row['satuan'],
            (int) $row['stok'],
            (int) $row['stok_minimum'],
            (float) $row['harga_beli']
        );
    }

    public function insert(Barang $barang): bool
    {
        $stmt = $this->conn->prepare("
            INSERT INTO barang (nama_barang, kategori, satuan, stok, stok_minimum, harga_beli)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $nama = $barang->getNamaBarang();
        $kategori = $barang->getKategori();
        $satuan = $barang->getSatuan();
        $stok = $barang->getStok();
        $stokMinimum = $barang->getStokMinimum();
        $hargaBeli = $barang->getHargaBeli();

        $stmt->bind_param("sssiid", $nama, $kategori, $satuan, $stok, $stokMinimum, $hargaBeli);
        return $stmt->execute();
    }

    public function update(Barang $barang): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE barang
            SET nama_barang = ?, kategori = ?, satuan = ?, stok = ?, stok_minimum = ?, harga_beli = ?
            WHERE id_barang = ?
        ");

        $nama = $barang->getNamaBarang();
        $kategori = $barang->getKategori();
        $satuan = $barang->getSatuan();
        $stok = $barang->getStok();
        $stokMinimum = $barang->getStokMinimum();
        $hargaBeli = $barang->getHargaBeli();
        $id = $barang->getIdBarang();

        $stmt->bind_param("sssiidi", $nama, $kategori, $satuan, $stok, $stokMinimum, $hargaBeli, $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}