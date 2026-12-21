<?php
include 'cek_login.php';
if (isset($_POST['fisik']) && is_array($_POST['fisik'])) {
    foreach ($_POST['fisik'] as $id => $nilai) {
        $id = (int)$id;
        $set = ($nilai === '') ? "NULL" : "'" . max(0, (int)$nilai) . "'";
        mysqli_query($koneksi, "UPDATE bahan_baku SET sisa_fisik = $set WHERE id = '$id'");
    }
}
echo "<script>alert('Data stok tersimpan!'); window.location='bahan_baku.php';</script>";
?>
