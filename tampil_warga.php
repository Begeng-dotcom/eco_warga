<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT warga.*, cluster.nama_cluster 
        FROM warga 
        JOIN cluster ON warga.id_cluster = cluster.id_cluster 
        ORDER BY warga.id_warga DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga - Eco Warga</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-success">Direktori Data Warga</h5>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="tambah_warga.php" class="btn btn-success btn-sm">+ Tambah Warga Baru</a>
            <?php endif; ?>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Cluster</th>
                        <th>Nama Lengkap</th>
                        <th>Blok / Rumah</th>
                        <th>No. HP</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): $no = 1; ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nama_cluster']); ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td>Blok <?= htmlspecialchars($row['blok']) . " / No. " . htmlspecialchars($row['nomor_rumah']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp'] ?: '-'); ?></td>
                            <td>
                                <?php if ($row['status_warga'] == 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data warga.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://jsdelivr.net"></script>
</body>
</html>
