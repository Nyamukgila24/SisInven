<?php
require_once __DIR__ . '/../includes/functions.php';
wajibLogin();
$pdo = getKoneksi();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id = $_POST['id'] ?: null;
        $nama = trim($_POST['nama_kategori']);
        $kode = trim($_POST['kode_kategori']);

        if ($nama === '' || $kode === '') {
            setFlash('gagal', 'Semua kolom wajib diisi.');
        } else {
            try {
                if ($id) {
                    $pdo->prepare('UPDATE kategori SET nama_kategori=?, kode_kategori=? WHERE id=?')->execute([$nama, $kode, $id]);
                    setFlash('sukses', 'Kategori berhasil diperbarui.');
                } else {
                    $pdo->prepare('INSERT INTO kategori (nama_kategori, kode_kategori) VALUES (?, ?)')->execute([$nama, $kode]);
                    setFlash('sukses', 'Kategori baru berhasil ditambahkan.');
                }
            } catch (PDOException $e) {
                setFlash('gagal', 'Gagal menyimpan. Kemungkinan kode sudah dipakai.');
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = $_POST['id'];
        if (masterMasihDipakai($pdo, 'kategori_id', $id)) {
            setFlash('gagal', 'Kategori tidak bisa dihapus karena masih dipakai oleh barang.');
        } else {
            $pdo->prepare('DELETE FROM kategori WHERE id=?')->execute([$id]);
            setFlash('sukses', 'Kategori berhasil dihapus.');
        }
    }

    header('Location: kategori.php');
    exit;
}

$daftar = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$judulHalaman = 'Master Kategori';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Master Kategori</h5>
        <small class="text-muted">Kelola data kategori barang.</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="bukaTambah()">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th width="120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftar as $row): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= amankan($row['kode_kategori']) ?></span></td>
                        <td><?= amankan($row['nama_kategori']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick='bukaEdit(<?= json_encode($row) ?>)' title="Edit"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="hapus(<?= (int)$row['id'] ?>)" title="Hapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" id="fId">
            <div class="modal-header">
                <h5 class="modal-title" id="fJudul">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Kategori</label>
                    <input type="number" class="form-control" name="kode_kategori" id="fKode" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" name="nama_kategori" id="fNama" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<form method="post" id="formHapus" class="d-none">
    <input type="hidden" name="aksi" value="hapus">
    <input type="hidden" name="id" id="hId">
</form>

<script>
function bukaTambah() {
    document.getElementById('fJudul').innerText = 'Tambah Kategori';
    document.getElementById('fId').value = '';
    document.getElementById('fKode').value = '';
    document.getElementById('fNama').value = '';
}
function bukaEdit(row) {
    document.getElementById('fJudul').innerText = 'Edit Kategori';
    document.getElementById('fId').value = row.id;
    document.getElementById('fKode').value = row.kode_kategori;
    document.getElementById('fNama').value = row.nama_kategori;
    new bootstrap.Modal(document.getElementById('modalForm')).show();
}
function hapus(id) {
    showKonfirmasi('Hapus Kategori', 'Apakah Anda yakin ingin menghapus kategori ini? Pastikan tidak sedang dipakai oleh barang.', 'Ya, Hapus', function() {
        document.getElementById('hId').value = id;
        document.getElementById('formHapus').submit();
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>