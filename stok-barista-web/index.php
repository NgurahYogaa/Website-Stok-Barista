<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/interfaces/stockinterface.php';
require_once __DIR__ . '/models/basebarang.php';
require_once __DIR__ . '/models/barang.php';
require_once __DIR__ . '/repositories/barangrepository.php';

use App\Config\Database;
use App\Repositories\BarangRepository;

$db = new Database();
$conn = $db->connect();
$repository = new BarangRepository($conn);

$id_barang = '';
$nama_barang = '';
$kategori = '';
$satuan = '';
$stok = '';
$stok_minimum = '';
$harga_beli = '';
$mode = 'tambah';

$kategoriOptions = ['Bahan Baku', 'Peralatan', 'Bahan Pendukung'];
$satuanOptions = ['kg', 'liter', 'pcs', 'box', 'pack', 'botol'];

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $barangEdit = $repository->getById($id);

    if ($barangEdit) {
        $id_barang = $barangEdit->getIdBarang();
        $nama_barang = $barangEdit->getNamaBarang();
        $kategori = $barangEdit->getKategori();
        $satuan = $barangEdit->getSatuan();
        $stok = $barangEdit->getStok();
        $stok_minimum = $barangEdit->getStokMinimum();
        $harga_beli = $barangEdit->getHargaBeli();
        $mode = 'update';
    }
}

$dataBarang = $repository->getAll();
$totalBarang = count($dataBarang);
$totalStok = 0;
$totalNilaiStok = 0;
$jumlahStokMinimum = 0;

foreach ($dataBarang as $barang) {
    $totalStok += $barang->getStok();
    $totalNilaiStok += $barang->hitungNilaiStok();

    if ($barang->getStok() <= $barang->getStokMinimum()) {
        $jumlahStokMinimum++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang Barista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container py-4">

    <div class="card p-4 mb-4 hero-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="mb-1">STOK BARANG BARISTA</h1>
                <p class="text-muted mb-0">
                    Sistem manajemen stok barang untuk input, update, dan monitoring persediaan
                </p>
            </div>
            <div class="text-md-end">
                <span class="badge badge-aman">Aplikasi Aktif</span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 summary-card">
                <h2 class="mb-2">Total Barang</h2>
                <p class="text-muted mb-2">Jumlah jenis barang yang tersimpan</p>
                <h3 class="fw-bold mb-0"><?= $totalBarang; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 summary-card">
                <h2 class="mb-2">Total Stok</h2>
                <p class="text-muted mb-2">Akumulasi seluruh stok barang</p>
                <h3 class="fw-bold mb-0"><?= $totalStok; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 summary-card">
                <h2 class="mb-2">Stok Minimum</h2>
                <p class="text-muted mb-2">Jumlah barang yang perlu perhatian</p>
                <h3 class="fw-bold mb-0"><?= $jumlahStokMinimum; ?></h3>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] === 'sukses_tambah'): ?>
            <div class="alert alert-success">Data barang berhasil ditambahkan.</div>
        <?php elseif ($_GET['pesan'] === 'sukses_update'): ?>
            <div class="alert alert-success">Data barang berhasil diperbarui.</div>
        <?php elseif ($_GET['pesan'] === 'sukses_hapus'): ?>
            <div class="alert alert-success">Data barang berhasil dihapus.</div>
        <?php else: ?>
            <div class="alert alert-danger">Terjadi kesalahan saat memproses data.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row g-4 main-section align-items-start">
        <div class="col-lg-3">
            <div class="card p-4 form-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h2 class="mb-0"><?= ($mode === 'update') ? 'Edit Barang' : 'Tambah Barang'; ?></h2>
                    <?php if ($mode === 'update'): ?>
                        <span class="badge badge-minimum">Mode Edit</span>
                    <?php else: ?>
                        <span class="badge badge-aman">Mode Tambah</span>
                    <?php endif; ?>
                </div>

                <form action="<?= ($mode === 'update') ? 'actions/update.php' : 'actions/simpan.php'; ?>" method="POST">
                    <?php if ($mode === 'update'): ?>
                        <input type="hidden" name="id_barang" value="<?= htmlspecialchars((string) $id_barang); ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control"
                            placeholder="Masukkan nama barang"
                            value="<?= htmlspecialchars((string) $nama_barang); ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($kategoriOptions as $itemKategori): ?>
                                <option value="<?= $itemKategori; ?>" <?= ($kategori === $itemKategori) ? 'selected' : ''; ?>>
                                    <?= $itemKategori; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Satuan</label>
                        <select name="satuan" class="form-select" required>
                            <option value="">Pilih Satuan</option>
                            <?php foreach ($satuanOptions as $itemSatuan): ?>
                                <option value="<?= $itemSatuan; ?>" <?= ($satuan === $itemSatuan) ? 'selected' : ''; ?>>
                                    <?= $itemSatuan; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Stok</label>
                            <input
                                type="number"
                                name="stok"
                                class="form-control"
                                placeholder="0"
                                value="<?= htmlspecialchars((string) $stok); ?>"
                                min="0"
                                required
                            >
                        </div>

                        <div class="col-6">
                            <label class="form-label">Stok Minimum</label>
                            <input
                                type="number"
                                name="stok_minimum"
                                class="form-control"
                                placeholder="0"
                                value="<?= htmlspecialchars((string) $stok_minimum); ?>"
                                min="0"
                                required
                            >
                        </div>
                    </div>

                    <div class="mt-3 mb-4">
                        <label class="form-label">Harga Beli</label>
                        <input
                            type="number"
                            name="harga_beli"
                            class="form-control"
                            placeholder="Masukkan harga beli"
                            value="<?= htmlspecialchars((string) $harga_beli); ?>"
                            min="0"
                            required
                        >
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?= ($mode === 'update') ? 'Update Data' : 'Simpan Data'; ?>
                        </button>
                        <a href="index.php" class="btn btn-secondary">Reset Form</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card p-4 table-card">
                <div class="table-card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
                    <div>
                        <h2 class="mb-1">Daftar Barang</h2>
                        <p class="text-muted mb-0">Menampilkan seluruh data stok barang yang tersedia</p>
                    </div>
                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 table-tools">
                        <div class="search-box">
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari nama/kategori/satuan...">
                        </div>
                        <span class="badge badge-aman total-badge">
                            Total Nilai Stok: Rp <?= number_format($totalNilaiStok, 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>

                <div class="table-scroll-area">
                    <div class="table-responsive custom-table-wrapper">
                        <table class="table table-bordered align-middle custom-table" id="barangTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Satuan</th>
                                    <th>Stok</th>
                                    <th>Stok Min.</th>
                                    <th>Harga</th>
                                    <th>Nilai Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (count($dataBarang) > 0): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dataBarang as $barang): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $barang->getIdBarang(); ?></td>
                                        <td><?= htmlspecialchars($barang->getNamaBarang()); ?></td>
                                        <td><?= htmlspecialchars($barang->getKategori()); ?></td>
                                        <td><?= htmlspecialchars($barang->getSatuan()); ?></td>
                                        <td><?= $barang->getStok(); ?></td>
                                        <td><?= $barang->getStokMinimum(); ?></td>
                                        <td>Rp <?= number_format($barang->getHargaBeli(), 0, ',', '.'); ?></td>
                                        <td>Rp <?= number_format($barang->hitungNilaiStok(), 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge <?= $barang->getBadgeClass(); ?>">
                                                <?= $barang->getStatus(); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="aksi-buttons">
                                                <a href="index.php?edit=<?= $barang->getIdBarang(); ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="actions/hapus.php?id=<?= $barang->getIdBarang(); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center">Data barang belum tersedia.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="noDataMessage" class="text-center mt-3 d-none">
                    <span class="badge badge-minimum">Data yang dicari tidak ditemukan</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('barangTable');
    const rows = table.querySelectorAll('tbody tr');
    const noDataMessage = document.getElementById('noDataMessage');

    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const text = row.innerText.toLowerCase();

            if (text.includes(keyword)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (visibleCount === 0 && rows.length > 0) {
            noDataMessage.classList.remove('d-none');
        } else {
            noDataMessage.classList.add('d-none');
        }
    });
</script>
</body>
</html>