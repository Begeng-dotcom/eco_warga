<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_cluster = $_POST['nama_cluster'];
    $alamat       = $_POST['alamat'];
    $status       = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO cluster (nama_cluster, alamat, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_cluster, $alamat, $status);

    if ($stmt->execute()) {
        $success = "Data cluster berhasil ditambahkan!";
    } else {
        $error = "Gagal menyimpan: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Cluster - Eco Warga</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-success">Tambah Data Cluster</h5>
                    <a href="tampil_cluster.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?= $success; ?></div>
                    <?php endif; ?>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama Cluster</label>
                            <input type="text" name="nama_cluster" class="form-control" placeholder="Contoh: Cluster Montana" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Simpan Cluster</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://jsdelivr.net"></script>
</body>
</html>
