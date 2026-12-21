<?php
$judul = 'Closing';
$warna = 'danger';
include 'navbar.php';

$antri = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pesanan WHERE status = 'antri'"));
$s = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COALESCE(SUM(CASE WHEN metode = 'Tunai' THEN total END), 0) AS tunai,
    COALESCE(SUM(CASE WHEN metode = 'QRIS' THEN total END), 0) AS qris
    FROM pesanan WHERE status = 'selesai' AND closing_id IS NULL"));
$cup = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(i.jumlah), 0) AS c FROM pesanan_item i
    JOIN pesanan p ON p.id = i.pesanan_id WHERE p.status = 'selesai' AND p.closing_id IS NULL"))['c'];
$pj = penjualan_bahan($koneksi);
$bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku ORDER BY id");
?>
<div class="container">
<div class="card shadow border-danger">
    <div class="card-header bg-danger text-white">Closing Hari Ini</div>
    <div class="card-body">
        <?php if ($antri > 0): ?>
            <div class="alert alert-danger">Masih ada <?php echo $antri; ?> pesanan di antrian. Selesaikan dulu di halaman Kasir sebelum closing.</div>
        <?php endif; ?>
        <div class="row mb-3">
            <div class="col-md-3"><div class="text-muted">Total uang tunai</div><div class="fs-4 fw-bold"><?php echo rp($s['tunai']); ?></div></div>
            <div class="col-md-3"><div class="text-muted">Uang QRIS</div><div class="fs-4 fw-bold"><?php echo rp($s['qris']); ?></div></div>
            <div class="col-md-3"><div class="text-muted">Total uang</div><div class="fs-4 fw-bold"><?php echo rp($s['tunai'] + $s['qris']); ?></div></div>
            <div class="col-md-3"><div class="text-muted">Cup terjual</div><div class="fs-4 fw-bold"><?php echo $cup; ?> cup</div></div>
        </div>

        <form id="fClose" action="proses_closing.php" method="POST">
            <div class="mb-3" style="max-width:420px">
                <label class="form-label fw-bold">Uang tunai real (hitung uang di laci)</label>
                <input type="number" min="0" name="tunai_real" id="real" class="form-control" required placeholder="Wajib diisi">
                <div class="mt-2">Selisih dengan total uang tunai: <b id="sel">-</b></div>
            </div>
        </form>

        <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light"><tr><th>Item</th><th>Stok Awal</th><th>Penjualan</th><th>Sisa Sistem</th><th>Sisa Fisik</th><th>Selisih</th><th>Stok Awal Besok</th></tr></thead>
            <tbody>
            <?php while ($b = mysqli_fetch_assoc($bahan)):
                $sisa = $b['stok_awal'] - $pj[$b['kode']];
                $sel  = ($b['sisa_fisik'] === null) ? null : $b['sisa_fisik'] - $sisa;
                $besok = ($b['sisa_fisik'] === null) ? $sisa : $b['sisa_fisik']; ?>
            <tr>
                <td class="text-start"><?php echo $b['nama']; ?></td><td><?php echo $b['stok_awal']; ?></td><td><?php echo $pj[$b['kode']]; ?></td>
                <td><?php echo $sisa; ?></td><td><?php echo ($b['sisa_fisik'] === null) ? '-' : $b['sisa_fisik']; ?></td>
                <td class="<?php echo ($sel !== null && $sel < 0) ? 'text-danger' : (($sel > 0) ? 'text-success' : ''); ?>"><?php echo ($sel === null) ? '-' : (($sel > 0 ? '+' : '') . $sel); ?></td>
                <td class="fw-bold"><?php echo $besok; ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <p class="text-muted small">Isi sisa fisik di halaman Bahan Baku (dan simpan) sebelum closing. Bila kosong, stok awal besok memakai sisa sistem.</p>
        <div class="text-end"><button class="btn btn-danger" id="bOke" <?php echo ($antri > 0) ? 'disabled' : ''; ?> onclick="oke()">Oke</button></div>
    </div>
</div>
</div>

<div class="modal fade" id="mClose" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-body"><h5 class="text-danger">Apakah ingin menyimpan?</h5>
        <div>Penjualan hari ini ditutup dan stok awal besok diperbarui.</div></div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
        <button class="btn btn-danger" onclick="document.getElementById('fClose').submit()">Ya</button>
    </div>
</div></div></div>
<?php include 'footer.php'; ?>
<script>
const tunaiSistem = <?php echo (int)$s['tunai']; ?>;
const real = document.getElementById('real');
real.addEventListener('input', function () {
    const el = document.getElementById('sel');
    if (real.value === '') { el.textContent = '-'; return; }
    const k = parseInt(real.value) - tunaiSistem;
    el.textContent = (k > 0 ? '+' : k < 0 ? '-' : '') + 'Rp ' + Math.abs(k).toLocaleString('id-ID');
    el.className = k < 0 ? 'text-danger' : k > 0 ? 'text-success' : '';
});
function oke() {
    if (real.value === '') { alert('Uang tunai real wajib diisi!'); real.focus(); return; }
    new bootstrap.Modal(document.getElementById('mClose')).show();
}
</script>
</body>
</html>
