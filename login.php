<?php
session_start();
include 'koneksi.php';
$pesan_error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
    $data  = mysqli_fetch_assoc($hasil);

    // Password boleh tersimpan biasa atau hasil password_hash()
    if ($data && ($data['password'] === $password || password_verify($password, $data['password']))) {
        $_SESSION['status_login'] = true;
        $_SESSION['nama_admin']   = $data['nama_admin'];
        header("Location: kasir.php");
        exit;
    } else {
        $pesan_error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Teh & Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <?php if ($pesan_error != ""): ?>
                <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
            <?php endif; ?>
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center"><h4>Login Kasir</h4></div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required placeholder="Masukkan username...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Masukkan password...">
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
