<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_id = trim($_POST['login_id']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id_user, id_warga, username, password_hash, role, status_akun FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 1. Cek apakah status akun aktif
        if ($user['status_akun'] !== 'aktif') {
            $error = "Akun kamu sedang berstatus '" . $user['status_akun'] . "'. Hubungi admin untuk aktivasi.";
        } 
        // 2. Verifikasi password_hash
        elseif (password_verify($password, $user['password_hash'])) {
            // Update kolom last_login ke waktu sekarang
            $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id_user = ?");
            $update->bind_param("i", $user['id_user']);
            $update->execute();
            $update->close();

            // Simpan session
            $_SESSION['id_user']  = $user['id_user'];
            $_SESSION['id_warga'] = $user['id_warga'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password yang kamu masukkan salah!";
        }
    } else {
        $error = "Username atau Email tidak ditemukan!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eco Warga</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 400px;">
    <h3 class="text-center fw-bold text-success mb-1">🌿 Eco Warga</h3>
    <p class="text-center text-muted mb-4">Silakan masuk ke akun Anda</p>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger py-2"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Username atau Email</label>
            <input type="text" name="login_id" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Masuk</button>
    </form>

    <div class="text-center mt-3">
        <small>Belum punya akun? <a href="register.php" class="text-success fw-semibold">Daftar di sini</a></small>
    </div>
</div>

</body>
</html>
