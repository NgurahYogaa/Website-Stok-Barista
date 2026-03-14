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

$nama_barang = trim($_POST['nama_barang'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$satuan = trim($_POST['satuan'] ?? '');
$stok = (int) ($_POST['stok'] ?? 0);
$stok_minimum = (int) ($_POST['stok_minimum'] ?? 0);
$harga_beli = (float) ($_POST['harga_beli'] ?? 0);

$barang = new Barang(
    null,
    $nama_barang,
    $kategori,
    $satuan,
    $stok,
    $stok_minimum,
    $harga_beli
);

if ($repository->insert($barang)) {
    header("Location: ../index.php?pesan=sukses_tambah");
} else {
    header("Location: ../index.php?pesan=gagal");
}
exit;