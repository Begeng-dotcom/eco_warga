<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$clusters = $conn->query("SELECT id_cluster, nama_cluster FROM cluster WHERE status = 'aktif' ORDER BY nama_cluster ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cluster     = $_POST['id_cluster'];
    $nama_lengkap   = $_POST['nama_lengkap'];
    $blok           = $_POST['blok'];
    $nomor_rumah    = $_POST['nomor_rumah'];
    $no_hp          = $_POST['no_hp'];
    $alamat_lengkap = $_POST['alamat_lengkap'];
    $status_warga   = $_POST['status_warga'];

    $stmt = $conn->prepare("INSERT INTO warga (id_cluster, nama_lengkap, blok, nomor_rumah, no_hp, alamat_lengkap, status_warga) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id_cluster, $nama_lengkap, $blok, $nomor_rumah, $no_hp, $alamat_lengkap, $status_warga);

    try {
        if ($stmt->execute()) {
            $success = "Data warga berhasil ditambahkan!";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $error = "Gagal: Rumah dengan blok dan nomor tersebut sudah terdaftar di cluster ini!";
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
    <title>Tambah Warga - Eco Warga</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-success">Tambah Data Warga</h5>
                    <a href="tampil_warga.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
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
                            <label class="form-label">Pilih Cluster</label>
                            <select name="id_cluster" class="form-select" required>
                                <option value="">-- Pilih Cluster --</option>
                                <?php while($c = $clusters->fetch_assoc()): ?>
                                    <option value="<?= $c['id_cluster']; ?>"><?= htmlspecialchars($c['nama_cluster']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap Warga</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blok</label>
                                <input type="text" name="blok" class="form-control" placeholder="Contoh: A1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Rumah</label>
                                <input type="text" name="nomor_rumah" class="form-control" placeholder="Contoh: 12" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Warga</label>
                            <select name="status_warga" class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Simpan Data Warga</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://jsdelivr.net"></script>
</body>
</html>
