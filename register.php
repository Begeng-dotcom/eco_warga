<?php
require 'koneksi.php';

$warga_list = $conn->query("SELECT id_warga, nama_lengkap, blok, nomor_rumah FROM warga ORDER BY nama_lengkap ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username    = trim($_POST['username']);
    $email       = trim($_POST['email']);
    $password    = $_POST['password'];
    $role        = $_POST['role'];
    $id_warga    = !empty($_POST['id_warga']) ? $_POST['id_warga'] : null;
    $status_akun = 'aktif';

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (id_warga, username, email, password_hash, role, status_akun) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $id_warga, $username, $email, $hashed_password, $role, $status_akun);

    try {
        if ($stmt->execute()) {
            $success = "Registrasi berhasil! Silakan <a href='login.php' class='alert-link'>Login di sini</a>.";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $error = "Gagal: Username, Email, atau Data Warga tersebut sudah terdaftar!";
        } else {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Eco Warga</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">

<div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 460px;">
    <h3 class="text-center fw-bold text-success mb-1">🌿 Eco Warga</h3>
    <p class="text-center text-muted mb-4">Buat akun baru untuk mengakses sistem</p>

    <?php if (isset($success)): ?>
        <div class="alert alert-success py-2"><?= $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger py-2"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Role / Peran</label>
            <select name="role" class="form-select" required>
                <option value="warga">Warga</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Hubungkan Data Warga <small class="text-muted">(Kosongkan jika Admin)</small></label>
            <select name="id_warga" class="form-select">
                <option value="">-- Tidak Terhubung / Khusus Admin --</option>
                <?php while($w = $warga_list->fetch_assoc()): ?>
                    <option value="<?= $w['id_warga']; ?>">
                        <?= htmlspecialchars($w['nama_lengkap']) . " (Blok " . $w['blok'] . "/" . $w['nomor_rumah'] . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Daftar Akun</button>
    </form>

    <div class="text-center mt-3">
        <small>Sudah punya akun? <a href="login.php" class="text-success fw-semibold">Login di sini</a></small>
    </div>
</div>

</body>
</html>
