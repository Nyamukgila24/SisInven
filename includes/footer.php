</div><!-- /.container -->

<footer class="text-center text-muted small py-4">
  Sistem Manajemen Inventaris Barang &copy; <?= date('Y') ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="modalPilihHalaman" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pilih Halaman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="gridHalaman" class="d-flex flex-wrap gap-2 justify-content-center"></div>
      </div>
    </div>
  </div>
</div>

<script>
function bukaModalHalaman(start, end, halamanSekarang, queryDasar) {
  const container = document.getElementById('gridHalaman');
  container.innerHTML = ''; 

  for (let i = start; i <= end; i++) {
    const classWarna = (i === halamanSekarang) ? 'btn-primary' : 'btn-outline-secondary';
    
    const btn = document.createElement('a');
    btn.href = '?halaman=' + i + queryDasar;
    btn.className = 'btn ' + classWarna;
    btn.textContent = i;
    btn.style.width = '45px'; 
    
    container.appendChild(btn);
  }
  new bootstrap.Modal(document.getElementById('modalPilihHalaman')).show();
}
</script>

<div class="modal fade" id="modalKonfirmasiGlobal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="mb-3 text-warning">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                </div>
                <h5 class="mb-2" id="konfirmasiJudul">Konfirmasi</h5>
                <p class="text-muted mb-4" id="konfirmasiPesan">Apakah Anda yakin?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="btnKonfirmasiYa">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSuksesGlobal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="success-checkmark mb-3">
                    <div class="check-icon">
                        <span class="icon-line line-tip"></span>
                        <span class="icon-line line-long"></span>
                        <div class="icon-circle"></div>
                        <div class="icon-fix"></div>
                    </div>
                </div>
                <h4 class="mb-2 text-dark font-weight-bold" id="suksesJudul">Berhasil</h4>
                <p class="text-muted mb-0" id="suksesPesan">Data berhasil diproses.</p>
            </div>
        </div>
    </div>
</div>

<script>

let _konfirmasiCallback = null;

function showKonfirmasi(judul, pesan, tombolText, callback) {
    document.getElementById('konfirmasiJudul').innerText = judul;
    document.getElementById('konfirmasiPesan').innerText = pesan;
    document.getElementById('btnKonfirmasiYa').innerText = tombolText || 'Ya, Lanjutkan';
    
    _konfirmasiCallback = callback;
    
    let modal = new bootstrap.Modal(document.getElementById('modalKonfirmasiGlobal'));
    modal.show();
}

document.getElementById('btnKonfirmasiYa').addEventListener('click', function() {
    let modalEl = document.getElementById('modalKonfirmasiGlobal');
    let modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();
    
    if (typeof _konfirmasiCallback === 'function') {
        _konfirmasiCallback();
    }
});

function showSukses(judul, pesan, redirectUrl = null) {
    document.getElementById('suksesJudul').innerText = judul;
    document.getElementById('suksesPesan').innerText = pesan;
    
    let modal = new bootstrap.Modal(document.getElementById('modalSuksesGlobal'));
    modal.show();
    
    if (redirectUrl) {
        setTimeout(function() {
            window.location.href = redirectUrl;
        }, 2000);
    }
}

function konfirmasiLogout(e) {
    e.preventDefault();
    showKonfirmasi(
        'Konfirmasi Logout',
        'Apakah Anda yakin ingin keluar dari sistem?',
        'Ya, Logout',
        function() {
            window.location.href = '<?= $base ?>/logout.php?status=logout';
        }
    );
}

document.addEventListener('DOMContentLoaded', function() {
    var toastElList = [].slice.call(document.querySelectorAll('.toast'));
    var toastList = toastElList.map(function(toastEl) {
        return new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000 // Hilang dalam 4 detik
        });
    });
    toastList.forEach(toast => toast.show());
});
</script>
</body>
</html>