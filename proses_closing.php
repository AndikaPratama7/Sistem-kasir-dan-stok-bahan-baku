<?php
include 'cek_login.php';
if (!isset($_POST['tunai_real']) || $_POST['tunai_real'] === '') {
    echo "<script>alert('Uang tunai real wajib diisi!'); window.location='closing.php';</script>";
    exit;
}
$real = max(0, (int)$_POST['tunai_real']);

$antri = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pesanan WHERE status = 'antri'"));
if ($antri > 0) {
    echo "<script>alert('Masih ada pesanan di antrian!'); window.location='closing.php';</script>";
    exit;
}

$s = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COALESCE(SUM(CASE WHEN metode = 'Tunai' THEN total END), 0) AS tunai,
    COALESCE(SUM(CASE WHEN metode = 'QRIS' THEN total END), 0) AS qris
    FROM pesanan WHERE status = 'selesai' AND closing_id IS NULL"));
$cup = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(i.jumlah), 0) AS c FROM pesanan_item i
    JOIN pesanan p ON p.id = i.pesanan_id WHERE p.status = 'selesai' AND p.closing_id IS NULL"))['c'];
$pj = penjualan_bahan($koneksi);   // hitung SEBELUM pesanan ditandai closing
$tunai = (int)$s['tunai']; $qris = (int)$s['qris']; $total = $tunai + $qris;

$simpan = mysqli_query($koneksi, "INSERT INTO closing (waktu, tunai_sistem, tunai_real, qris, total_uang, total_cup)
    VALUES (NOW(), '$tunai', '$real', '$qris', '$total', '$cup')");

if ($simpan) {
    $cid = mysqli_insert_id($koneksi);
    // Stok awal besok = sisa fisik (bila diisi), kalau kosong pakai sisa sistem
    $bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku");
    while ($b = mysqli_fetch_assoc($bahan)) {
        $baru = ($b['sisa_fisik'] !== null) ? (int)$b['sisa_fisik'] : $b['stok_awal'] - $pj[$b['kode']];
        mysqli_query($koneksi, "UPDATE bahan_baku SET stok_awal = '$baru', sisa_fisik = NULL WHERE id = '" . $b['id'] . "'");
    }
    mysqli_query($koneksi, "UPDATE pesanan SET closing_id = '$cid' WHERE closing_id IS NULL");
    echo "<script>alert('Closing berhasil disimpan!'); window.location='kasir.php';</script>";
} else {
    echo "Gagal closing: " . mysqli_error($koneksi);
}
?>
