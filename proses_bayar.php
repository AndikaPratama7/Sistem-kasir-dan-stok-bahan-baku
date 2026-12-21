<?php
include 'cek_login.php';
if (!isset($_POST['metode'])) { header("Location: kasir.php"); exit; }

$metode = ($_POST['metode'] == 'QRIS') ? 'QRIS' : 'Tunai';
$jml = ['teh' => max(0, (int)$_POST['teh']), 'susu' => max(0, (int)$_POST['susu'])];

// Total dihitung ulang di server (tidak percaya angka dari browser)
$total = 0;
foreach ($jml as $k => $j) { $total += $j * $MENU[$k]['harga']; }
$bayar = ($metode == 'QRIS') ? $total : (int)$_POST['bayar'];

if ($total <= 0 || $bayar < $total) {
    echo "<script>alert('Pesanan kosong atau uang kurang!'); window.location='kasir.php';</script>";
    exit;
}

$simpan = mysqli_query($koneksi, "INSERT INTO pesanan (total, metode, uang_dibayar, status, waktu)
    VALUES ('$total', '$metode', '$bayar', 'antri', NOW())");

if ($simpan) {
    $id = mysqli_insert_id($koneksi);
    foreach ($jml as $k => $j) {
        if ($j > 0) {
            $h = $MENU[$k]['harga'];
            mysqli_query($koneksi, "INSERT INTO pesanan_item (pesanan_id, menu, jumlah, harga) VALUES ('$id', '$k', '$j', '$h')");
        }
    }
    echo "<script>alert('Pembayaran diterima! Pesanan masuk antrian.'); window.location='kasir.php';</script>";
} else {
    echo "Gagal menyimpan pesanan: " . mysqli_error($koneksi);
}
?>
