<?php
include 'cek_login.php';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$proses = mysqli_query($koneksi, "UPDATE pesanan SET status = 'selesai' WHERE id = '$id' AND closing_id IS NULL");
if ($proses) {
    echo "<script>alert('Pesanan #$id selesai.'); window.location='kasir.php';</script>";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>
