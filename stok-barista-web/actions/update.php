<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../interfaces/stockinterface.php';
require_once __DIR__ . '/../models/basebarang.php';
require_once __DIR__ . '/../models/barang.php';
require_once __DIR__ . '/../repositories/barangrepository.php';

use App\Config\Database;
use App\Models\Barang;
use App\Repositories\BarangRepository;

$db = new Database();
$conn = $db->connect();
$repository = new BarangRepository($conn);

$id_barang = (int) ($_POST['id_barang'] ?? 0);
$nama_barang = trim($_POST['nama_barang'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$satuan = trim($_POST['satuan'] ?? '');
$stok = (int) ($_POST['stok'] ?? 0);
$stok_minimum = (int) ($_POST['stok_minimum'] ?? 0);
$harga_beli = (float) ($_POST['harga_beli'] ?? 0);

$barang = new Barang(
    $id_barang,
    $nama_barang,
    $kategori,
    $satuan,
    $stok,
    $stok_minimum,
    $harga_beli
);

if ($repository->update($barang)) {
    header("Location: ../index.php?pesan=sukses_update");
} else {
    header("Location: ../index.php?pesan=gagal");
}
exit;