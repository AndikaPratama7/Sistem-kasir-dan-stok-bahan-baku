<?php
$judul = 'Kasir';
include 'navbar.php';
// Antrian: pesanan yang sudah dibayar tapi belum diberikan ke pelanggan
$antri = mysqli_query($koneksi, "SELECT p.id, p.metode,
    GROUP_CONCAT(CONCAT(UPPER(LEFT(i.menu,1)), SUBSTRING(i.menu,2), ' x', i.jumlah) SEPARATOR ', ') AS isi
    FROM pesanan p JOIN pesanan_item i ON i.pesanan_id = p.id
    WHERE p.status = 'antri' GROUP BY p.id ORDER BY p.id");
?>
<div class="container-fluid px-4">
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Pilih Menu</div>
            <div class="card-body"><div class="row g-3">
                <?php foreach ($MENU as $k => $m): ?>
                <div class="col-6 col-md-4">
                    <button class="btn btn-outline-primary w-100 py-4" onclick="bukaItem('<?php echo $k; ?>')">
                        <span class="d-block fs-5 fw-bold"><?php echo $m['nama']; ?></span><?php echo rp($m['harga']); ?>
                    </button>
                </div>
                <?php endforeach; ?>
            </div></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow mb-3">
            <div class="card-header">Daftar Pesanan</div>
            <div class="card-body">
                <div id="keranjang"></div>
                <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span id="total"></span></div>
                <button id="bBayar" class="btn btn-primary w-100 mt-3" onclick="bukaBayar()">Bayar Sekarang</button>
            </div>
        </div>
        <div class="card shadow">
            <div class="card-header">Antrian Pesanan</div>
            <div class="card-body">
                <?php if (mysqli_num_rows($antri) == 0): ?><div class="text-muted">Belum ada antrian.</div><?php endif; ?>
                <?php while ($a = mysqli_fetch_assoc($antri)): ?>
                <form action="selesai_pesanan.php" method="POST" class="d-flex justify-content-between align-items-center border-bottom py-2"
                      onsubmit="return confirm('Pesanan #<?php echo $a['id']; ?> sudah diberikan ke pelanggan?')">
                    <span><b>#<?php echo $a['id']; ?></b> <?php echo $a['isi']; ?> <small class="text-muted">(<?php echo $a['metode']; ?>)</small></span>
                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                    <button class="btn btn-success btn-sm">Selesai</button>
                </form>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Pop up jumlah pesanan -->
<div class="modal fade" id="mItem" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="iNama"></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <label class="form-label">Jumlah</label>
        <div class="input-group mb-3">
            <button class="btn btn-outline-secondary" onclick="ubah(-1)">&minus;</button>
            <input type="number" id="iQty" class="form-control text-center" min="1" value="1" oninput="hit()">
            <button class="btn btn-outline-secondary" onclick="ubah(1)">+</button>
        </div>
        <div class="d-flex justify-content-between fw-bold"><span>Subtotal</span><span id="iSub"></span></div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-outline-danger me-auto" onclick="hapusItem()">Hapus</button>
        <button class="btn btn-primary" onclick="simpanItem()">Simpan</button>
    </div>
</div></div></div>

<!-- Pop up pembayaran -->
<div class="modal fade" id="mBayar" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Pembayaran</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <div class="fs-3 fw-bold mb-3" id="pTotal"></div>
        <div id="sPilih" class="d-grid gap-2">
            <button class="btn btn-primary" onclick="pilih('Tunai')">Tunai</button>
            <button class="btn btn-primary" onclick="pilih('QRIS')">QRIS</button>
        </div>
        <div id="sTunai" class="d-none">
            <div class="text-muted mb-2">Uang dari pelanggan</div>
            <div class="row g-2 mb-3">
                <?php foreach ([5000, 10000, 20000, 50000, 100000] as $u): ?>
                <div class="col-4"><button class="btn btn-outline-secondary w-100" onclick="uang(<?php echo $u; ?>)"><?php echo number_format($u, 0, ',', '.'); ?></button></div>
                <?php endforeach; ?>
                <div class="col-4"><button class="btn btn-outline-secondary w-100" onclick="uang(tot())">Uang pas</button></div>
            </div>
            <div id="kem" class="fs-5 mb-3"></div>
            <div class="d-flex justify-content-between">
                <button class="btn btn-secondary" onclick="pilih('')">Kembali</button>
                <button id="bTunai" class="btn btn-primary" onclick="kirim('Tunai')">Terima uang</button>
            </div>
        </div>
        <div id="sQris" class="d-none text-center">
            <div id="qr" class="mx-auto mb-2" style="width:220px;background:#fff;padding:10px"></div>
            <div class="text-muted mb-3">Contoh QR untuk simulasi. Minta pelanggan memindai, lalu konfirmasi.</div>
            <div class="d-flex justify-content-between">
                <button class="btn btn-secondary" onclick="pilih('')">Kembali</button>
                <button class="btn btn-primary" onclick="kirim('QRIS')">Pembayaran diterima</button>
            </div>
        </div>
    </div>
</div></div></div>

<form id="fBayar" action="proses_bayar.php" method="POST">
    <input type="hidden" name="teh" id="fTeh"><input type="hidden" name="susu" id="fSusu">
    <input type="hidden" name="metode" id="fMetode"><input type="hidden" name="bayar" id="fBayarVal">
</form>

<?php include 'footer.php'; ?>
<script>
const M = <?php echo json_encode($MENU); ?>;
let C = {teh: 0, susu: 0}, cur = '', bayar = 0;
const $ = s => document.querySelector(s);
const mo = id => bootstrap.Modal.getOrCreateInstance($(id));
const rp = n => 'Rp ' + n.toLocaleString('id-ID');
const tot = () => Object.keys(C).reduce((a, k) => a + C[k] * M[k].harga, 0);
const qv = () => Math.max(1, parseInt($('#iQty').value) || 1);

function render() {
    let h = '';
    for (const k in C) if (C[k] > 0)
        h += `<div class="d-flex justify-content-between border-bottom py-2" role="button" onclick="bukaItem('${k}')"><span>${M[k].nama} &times; ${C[k]}</span><b>${rp(C[k] * M[k].harga)}</b></div>`;
    $('#keranjang').innerHTML = h || '<div class="text-muted">Belum ada pesanan. Pilih menu di sebelah kiri.</div>';
    $('#total').textContent = rp(tot());
    $('#bBayar').disabled = tot() == 0;
}
function bukaItem(k) { cur = k; $('#iNama').textContent = M[k].nama; $('#iQty').value = C[k] || 1; hit(); mo('#mItem').show(); }
function ubah(d) { $('#iQty').value = Math.max(1, qv() + d); hit(); }
function hit() { $('#iSub').textContent = rp(qv() * M[cur].harga); }
function simpanItem() { C[cur] = qv(); mo('#mItem').hide(); render(); }
function hapusItem() { C[cur] = 0; mo('#mItem').hide(); render(); }

function bukaBayar() { $('#pTotal').textContent = rp(tot()); pilih(''); mo('#mBayar').show(); }
function pilih(m) {
    $('#sPilih').classList.toggle('d-none', m != '');
    $('#sTunai').classList.toggle('d-none', m != 'Tunai');
    $('#sQris').classList.toggle('d-none', m != 'QRIS');
    if (m == 'QRIS') $('#qr').innerHTML = qr();
    uang(0);
}
function uang(v) {
    bayar = v; const k = v - tot();
    $('#kem').innerHTML = v ? (k >= 0 ? 'Kembalian: <b class="text-success">' + rp(k) + '</b>' : 'Kurang: <b class="text-danger">' + rp(-k) + '</b>') : '';
    $('#bTunai').disabled = !(v && k >= 0);
}
function kirim(m) {
    $('#fMetode').value = m; $('#fBayarVal').value = m == 'QRIS' ? tot() : bayar;
    $('#fTeh').value = C.teh; $('#fSusu').value = C.susu; $('#fBayar').submit();
}
function qr() { // QR contoh (simulasi)
    let s = 7, N = 25, c = '', r = () => (s = (s * 9301 + 49297) % 233280) / 233280;
    for (let y = 0; y < N; y++) for (let x = 0; x < N; x++) {
        const f = x < 7 && y < 7 || x > N - 8 && y < 7 || x < 7 && y > N - 8; let on;
        if (f) { const a = x < 7 ? x : x - (N - 7), b = y < 7 ? y : y - (N - 7); on = a == 0 || a == 6 || b == 0 || b == 6 || (a > 1 && a < 5 && b > 1 && b < 5); }
        else on = r() > .5;
        if (on) c += `<rect x="${x}" y="${y}" width="1" height="1"/>`;
    }
    return `<svg viewBox="-1 -1 ${N + 2} ${N + 2}" width="100%" fill="#000">${c}</svg>`;
}
render();
</script>
</body>
</html>
