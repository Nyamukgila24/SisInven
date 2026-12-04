<?php
require_once __DIR__ . '/../includes/functions.php';
wajibLogin();
$pdo = getKoneksi();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $id = $_POST['id'] ?: null;
        $kategoriId = $_POST['kategori_id'];
        $nama = trim($_POST['nama_subkategori']);

        if ($nama === '' || $kategoriId === '') {
            setFlash('gagal', 'Semua kolom wajib diisi.');
        } else {
            try {
                if ($id) {
                    $pdo->prepare('UPDATE subkategori SET kategori_id=?, nama_subkategori=? WHERE id=?')->execute([$kategoriId, $nama, $id]);
                    setFlash('sukses', 'Subkategori berhasil diperbarui.');
                } else {
                    $kodeBaru = nextKodeSubkategori($pdo, $kategoriId);
                    $pdo->prepare('INSERT INTO subkategori (kategori_id, kode_subkategori, nama_subkategori) VALUES (?, ?, ?)')->execute([$kategoriId, $kodeBaru, $nama]);
                    setFlash('sukses', 'Subkategori baru berhasil ditambahkan.');
                }
            } catch (PDOException $e) {
                setFlash('gagal', 'Gagal menyimpan data.');
            }
        }
    }

    if ($aksi === 'hapus') {
        $id = $_POST['id'];
        if (masterMasihDipakai($pdo, 'subkategori_id', $id)) {
            setFlash('gagal', 'Subkategori tidak bisa dihapus karena masih dipakai oleh barang.');
        } else {
            $pdo->prepare('DELETE FROM subkategori WHERE id=?')->execute([$id]);
            setFlash('sukses', 'Subkategori berhasil dihapus.');
        }
    }

    header('Location: subkategori.php');
    exit;
}

$daftar = $pdo->query('
    SELECT s.*, k.nama_kategori 
    FROM subkategori s 
    JOIN kategori k ON k.id = s.kategori_id 
    ORDER BY k.nama_kategori, s.kode_subkategori
')->fetchAll();
$kategoriList = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();

$judulHalaman = 'Master Subkategori';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Master Subkategori</h5>
        <small class="text-muted">Kelola data subkategori barang. Kode dibuat otomatis.</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="bukaTambah()">
        <i class="bi bi-plus-lg"></i> Tambah Subkategori
    </button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Kode</th>
                    <th>Nama Subkategori</th>
                    <th width="120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftar as $row): ?>
                    <tr>
                        <td><?= amankan($row['nama_kategori']) ?></td>
                        <td><span class="badge bg-secondary"><?= amankan($row['kode_subkategori']) ?></span></td>
                        <td><?= amankan($row['nama_subkategori']) ?></td>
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
                <h5 class="modal-title" id="fJudul">Tambah Subkategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kategori Induk</label>
                    <select name="kategori_id" id="fKategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriList as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= amankan($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Subkategori</label>
                    <input type="text" class="form-control" name="nama_subkategori" id="fNama" required>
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
    document.getElementById('fJudul').innerText = 'Tambah Subkategori';
    document.getElementById('fId').value = '';
    document.getElementById('fKategori').value = '';
    document.getElementById('fNama').value = '';
}
function bukaEdit(row) {
    document.getElementById('fJudul').innerText = 'Edit Subkategori';
    document.getElementById('fId').value = row.id;
    document.getElementById('fKategori').value = row.kategori_id;
    document.getElementById('fNama').value = row.nama_subkategori;
    new bootstrap.Modal(document.getElementById('modalForm')).show();
}
function hapus(id) {
    showKonfirmasi('Hapus Subkategori', 'Apakah Anda yakin ingin menghapus subkategori ini?', 'Ya, Hapus', function() {
        document.getElementById('hId').value = id;
        document.getElementById('formHapus').submit();
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>