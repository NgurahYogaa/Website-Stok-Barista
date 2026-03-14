<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../interfaces/stockinterface.php';
require_once __DIR__ . '/../models/basebarang.php';
require_once __DIR__ . '/../models/barang.php';
require_once __DIR__ . '/../repositories/barangrepository.php';

use App\Config\Database;
use App\Repositories\BarangRepository;

$db = new Database();
$conn = $db->connect();
$repository = new BarangRepository($conn);

$id = (int) ($_GET['id'] ?? 0);

if ($repository->delete($id)) {
    header("Location: ../index.php?pesan=sukses_hapus");
} else {
    header("Location: ../index.php?pesan=gagal");
}
exit;