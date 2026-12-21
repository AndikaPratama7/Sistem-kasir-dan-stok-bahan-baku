<?php
$judul = 'Penjualan';
include 'navbar.php';
// Hanya pesanan yang sudah selesai dan belum di-closing
$q = mysqli_query($koneksi, "SELECT p.id, p.metode, p.total, SUM(i.jumlah) AS cup,
    GROUP_CONCAT(CONCAT(UPPER(LEFT(i.menu,1)), SUBSTRING(i.menu,2), ' x', i.jumlah) SEPARATOR ', ') AS isi
    FROM pesanan p JOIN pesanan_item i ON i.pesanan_id = p.id
    WHERE p.status = 'selesai' AND p.closing_id IS NULL GROUP BY p.id ORDER BY p.id DESC");
$baris = []; $uang = 0; $cup = 0;
while ($r = mysqli_fetch_assoc($q)) { $baris[] = $r; $uang += $r['total']; $cup += $r['cup']; }
?>
<div class="container">
    <div class="row g-3 mb-3">
        <div class="col-md-6"><div class="card shadow text-center"><div class="card-body">
            <div class="text-muted">Uang didapat hari ini</div><div class="display-6 fw-bold text-success"><?php echo rp($uang); ?></div>
        </div></div></div>
        <div class="col-md-6"><div class="card shadow text-center"><div class="card-body">
            <div class="text-muted">Total cup terjual</div><div class="display-6 fw-bold"><?php echo $cup; ?> cup</div>
        </div></div></div>
    </div>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">Pesanan yang Laku</div>
        <div class="card-body"><div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center"><tr><th>Pesanan</th><th>Pembayaran</th><th>Rincian</th><th>Cup</th><th>Total Harga</th></tr></thead>
                <tbody>
                <?php if (count($baris) == 0): ?><tr><td colspan="5" class="text-center text-muted">Belum ada pesanan yang selesai.</td></tr><?php endif; ?>
                <?php foreach ($baris as $r): ?>
                <tr><td class="text-center">#<?php echo $r['id']; ?></td><td class="text-center"><?php echo $r['metode']; ?></td>
                    <td><?php echo $r['isi']; ?></td><td class="text-center"><?php echo $r['cup']; ?></td><td><?php echo rp($r['total']); ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
