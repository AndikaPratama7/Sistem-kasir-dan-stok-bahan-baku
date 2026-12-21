<?php
$judul = 'Bahan Baku';
include 'navbar.php';
$pj = penjualan_bahan($koneksi);
$bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku ORDER BY id");
?>
<div class="container">
<form id="fStok" action="simpan_stok.php" method="POST">
<div class="card shadow">
    <div class="card-header bg-primary text-white">Persediaan</div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light"><tr><th>Item</th><th>Stok Awal</th><th>Penjualan</th><th>Sisa Sistem</th><th>Sisa Fisik</th><th>Selisih</th></tr></thead>
            <tbody>
            <?php while ($b = mysqli_fetch_assoc($bahan)):
                $sisa = $b['stok_awal'] - $pj[$b['kode']];
                $sel  = ($b['sisa_fisik'] === null) ? null : $b['sisa_fisik'] - $sisa; ?>
            <tr>
                <td class="text-start"><?php echo $b['nama']; ?> <small class="text-muted">(<?php echo $b['satuan']; ?>)</small></td>
                <td><?php echo $b['stok_awal']; ?></td>
                <td><?php echo $pj[$b['kode']]; ?></td>
                <td class="fw-bold"><?php echo $sisa; ?></td>
                <td><input type="number" min="0" name="fisik[<?php echo $b['id']; ?>]" value="<?php echo $b['sisa_fisik']; ?>" class="form-control text-center mx-auto" style="width:110px" placeholder="isi"></td>
                <td class="fw-bold <?php echo ($sel !== null && $sel < 0) ? 'text-danger' : (($sel > 0) ? 'text-success' : ''); ?>">
                    <?php echo ($sel === null) ? '-' : (($sel > 0 ? '+' : '') . $sel); ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <p class="text-muted small">Penjualan dihitung otomatis dari kasir (1 teh = 1 sachet teh + 1 gelas, 1 susu = 1 sachet susu + 1 gelas). Isi sisa fisik hasil hitung manual.</p>
        <div class="text-end"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mSimpan">Simpan</button></div>
    </div>
</div>
</form>
</div>

<div class="modal fade" id="mSimpan" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-body"><h5>Apakah ingin menyimpan?</h5></div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
        <button class="btn btn-primary" onclick="document.getElementById('fStok').submit()">Ya</button>
    </div>
</div></div></div>
<?php include 'footer.php'; ?>
</body>
</html>
