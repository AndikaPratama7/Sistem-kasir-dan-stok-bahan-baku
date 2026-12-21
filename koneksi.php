<?php
// Konfigurasi Database (default XAMPP)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kasir";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Daftar menu & harga
$MENU = [
    'teh'  => ['nama' => 'Teh',  'harga' => 3000],
    'susu' => ['nama' => 'Susu', 'harga' => 5000],
];
// Bahan baku yang terpakai tiap 1 gelas (sesuai kolom kode di tabel bahan_baku)
$RESEP = [
    'teh'  => ['TEH', 'GELAS'],
    'susu' => ['SUSU', 'GELAS'],
];

function rp($n) {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

// Menghitung bahan baku terpakai dari pesanan yang belum di-closing
function penjualan_bahan($koneksi) {
    global $RESEP;
    $p = ['TEH' => 0, 'SUSU' => 0, 'GELAS' => 0];
    $q = mysqli_query($koneksi, "SELECT i.menu, SUM(i.jumlah) AS j FROM pesanan_item i
        JOIN pesanan p ON p.id = i.pesanan_id WHERE p.closing_id IS NULL GROUP BY i.menu");
    while ($r = mysqli_fetch_assoc($q)) {
        foreach ($RESEP[$r['menu']] as $kode) { $p[$kode] += $r['j']; }
    }
    return $p;
}
?>
