<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$role     = $_SESSION['role'];
$id_user  = $_SESSION['id_user'];
$id_warga = $_SESSION['id_warga'];

// Proses aktivasi akun jika admin menekan tombol aktifkan
if ($role === 'admin' && isset($_GET['aktifkan_id'])) {
    $target_id = intval($_GET['aktifkan_id']);
    $stmt = $conn->prepare("UPDATE users SET status_akun = 'aktif' WHERE id_user = ?");
    $stmt->bind_param("i", $target_id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}

// Ambil data statistik untuk Admin
if ($role === 'admin') {
    $total_warga      = $conn->query("SELECT COUNT(*) as total FROM warga")->fetch_assoc()['total'];
    $akun_aktif       = $conn->query("SELECT COUNT(*) as total FROM users WHERE status_akun = 'aktif'")->fetch_assoc()['total'];
    $warga_belum_akun = $conn->query("SELECT COUNT(*) as total FROM warga LEFT JOIN users ON warga.id_warga = users.id_warga WHERE users.id_user IS NULL")->fetch_assoc()['total'];
    
    $daftar_users = $conn->query("SELECT users.*, warga.nama_lengkap, warga.blok, warga.nomor_rumah 
                                  FROM users 
                                  LEFT JOIN warga ON users.id_warga = warga.id_warga 
                                  ORDER BY users.id_user DESC");
} else {
    // Ambil data profil lengkap untuk Warga yang sedang login
    $stmt = $conn->prepare("SELECT warga.*, cluster.nama_cluster, users.email, users.status_akun 
                            FROM users 
                            LEFT JOIN warga ON users.id_warga = warga.id_warga 
                            LEFT JOIN cluster ON warga.id_cluster = cluster.id_cluster 
                            WHERE users.id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $profil = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Eco Warga</title>
       <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f3f7f4; margin: 0; padding: 0; color: #333; }
        
        /* Navbar Hijau - Menu Kiri & Logout di Pojok Kanan */
        nav { background-color: #198754; color: white; padding: 14px 24px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        nav .container { max-width: 100%; padding: 0; display: flex; justify-content: space-between; align-items: center; }
        .navbar-collapse { display: flex; justify-content: space-between; align-items: center; flex-grow: 1; margin-left: 24px; }
        .navbar-toggler { display: none; }
        nav a { color: white; text-decoration: none; margin-right: 16px; font-weight: 500; }
        nav ul { list-style: none; display: flex; margin: 0; padding: 0; }
        .btn-outline-light { border: 1px solid rgba(255,255,255,0.75); padding: 6px 14px; border-radius: 8px; margin-right: 0; margin-left: 12px; font-size: 14px; }
        .btn-outline-light:hover { background-color: white; color: #198754; }
        
        /* Wadah Utama Kartu di Tengah */
        .container { max-width: 480px; margin: 0 auto; padding: 0 16px 40px 16px; }
        
        /* Kartu Modern */
        .card-modern { background: white; border-radius: 18px; padding: 22px; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .eco-gradient { background: linear-gradient(135deg, #2ecc71 0%, #16a085 100%); color: white; text-align: center; }
        
        /* Profil & Avatar */
        .d-flex { display: flex; align-items: center; }
        .avatar-circle { width: 60px; height: 60px; background-color: #e8f8f0; color: #16a085; font-size: 26px; font-weight: bold; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 16px; flex-shrink: 0; }
        .badge-aktif { display: inline-block; background: #e8f8f0; color: #16a085; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-top: 4px; }
        
        /* Kotak Info Cluster & Blok */
        .row.bg-light { display: flex; background-color: #f8f9fa; border-radius: 12px; padding: 12px; margin-top: 16px; text-align: center; }
        .col-6 { width: 50%; }
        .border-end { border-right: 1px solid #dee2e6; }
        .text-success { color: #198754; font-weight: bold; }
        
        /* Kotak QR Putih */
        .bg-white.rounded-4 { background: white; padding: 16px; border-radius: 16px; width: 170px; margin: 16px auto 0 auto; color: #222; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        
        /* Menu Bawah */
        .overflow-hidden { padding: 0; overflow: hidden; }
        .menu-item { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #333; font-weight: 500; }
        .menu-item:hover { background-color: #f8fcf9; color: #16a085; }
        .menu-item:last-child { border-bottom: none; color: #dc3545; }
    </style>

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container pb-5">

<?php if ($role === 'admin'): ?>
    <div class="p-4 mb-4 eco-gradient rounded-4 shadow-sm">
        <h3 class="fw-bold mb-1">Dashboard Admin Eco Warga</h3>
        <p class="mb-0 opacity-75">Pantau statistik warga, kelola status akun, dan data lingkungan.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-modern p-3">
                <span class="text-muted small fw-semibold">TOTAL WARGA</span>
                <h2 class="fw-bold text-success mt-1 mb-0"><?= $total_warga; ?> <small class="fs-6 text-muted fw-normal">Orang</small></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern p-3">
                <span class="text-muted small fw-semibold">AKUN AKTIF</span>
                <h2 class="fw-bold text-primary mt-1 mb-0"><?= $akun_aktif; ?> <small class="fs-6 text-muted fw-normal">Akun</small></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern p-3">
                <span class="text-muted small fw-semibold">WARGA BELUM PUNYA AKUN</span>
                <h2 class="fw-bold text-warning mt-1 mb-0"><?= $warga_belum_akun; ?> <small class="fs-6 text-muted fw-normal">Warga</small></h2>
            </div>
        </div>
    </div>

    <div class="card card-modern">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-success mb-0">Pengelolaan Akun Pengguna</h5>
            <div>
                <a href="tampil_cluster.php" class="btn btn-outline-success btn-sm">Data Cluster</a>
                <a href="tampil_warga.php" class="btn btn-success btn-sm">Data Warga</a>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Username</th>
                        <th>Nama Warga & Rumah</th>
                        <th>Role</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $daftar_users->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($u['username']); ?><br><small class="text-muted"><?= htmlspecialchars($u['email']); ?></small></td>
                        <td>
                            <?php if ($u['nama_lengkap']): ?>
                                <?= htmlspecialchars($u['nama_lengkap']); ?> <span class="badge bg-light text-dark border">Blok <?= $u['blok'] . "/" . $u['nomor_rumah']; ?></span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Akun Pengurus / Admin</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-info text-dark"><?= strtoupper($u['role']); ?></span></td>
                        <td>
                            <?php if ($u['status_akun'] === 'aktif'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= ucfirst($u['status_akun']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['status_akun'] !== 'aktif'): ?>
                                <a href="?aktifkan_id=<?= $u['id_user']; ?>" class="btn btn-sm btn-success">Aktifkan</a>
                            <?php else: ?>
                                <span class="text-muted small">✓ Terverifikasi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php else: ?>
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-modern p-4 mb-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-3">
                        <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($profil['nama_lengkap'] ?? $_SESSION['username']); ?></h5>
                        <small class="text-muted"><?= htmlspecialchars($profil['email'] ?? '-'); ?></small><br>
                        <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">
                            ● Akun <?= ucfirst($profil['status_akun'] ?? 'aktif'); ?>
                        </span>
                    </div>
                </div>

                <div class="row g-2 text-center bg-light rounded-3 p-2">
                    <div class="col-6 border-end">
                        <small class="text-muted d-block">Cluster</small>
                        <span class="fw-semibold text-success"><?= htmlspecialchars($profil['nama_cluster'] ?? '-'); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Blok / Nomor</small>
                        <span class="fw-semibold">Blok <?= htmlspecialchars(($profil['blok'] ?? '-') . " / " . ($profil['nomor_rumah'] ?? '-')); ?></span>
                    </div>
                </div>
            </div>

            <div class="card card-modern eco-gradient p-4 text-center mb-3">
                <h6 class="fw-bold mb-1">QR Identitas Eco Warga</h6>
                <small class="opacity-75 mb-3">Tunjukkan QR ini saat setor bank sampah atau verifikasi gerbang</small>
                <div class="bg-white p-3 rounded-4 mx-auto shadow-sm" style="width: 170px;">
                    <?php
$kode_warga = 'EW-' . str_pad($id_warga ?? $id_user, 4, '0', STR_PAD_LEFT);
?>

<svg width="120" height="120" viewBox="0 0 100 100" fill="#111">
    <rect x="10" y="10" width="25" height="25" fill="none" stroke="#111" stroke-width="5"/>
    <rect x="17" y="17" width="11" height="11"/>
    <rect x="65" y="10" width="25" height="25" fill="none" stroke="#111" stroke-width="5"/>
    <rect x="72" y="17" width="11" height="11"/>
    <rect x="10" y="65" width="25" height="25" fill="none" stroke="#111" stroke-width="5"/>
    <rect x="17" y="72" width="11" height="11"/>
    <rect x="45" y="12" width="8" height="8"/><rect x="45" y="28" width="8" height="16"/>
    <rect x="12" y="45" width="16" height="8"/><rect x="36" y="45" width="16" height="8"/>
    <rect x="60" y="45" width="12" height="8"/><rect x="80" y="45" width="10" height="16"/>
    <rect x="45" y="62" width="8" height="14"/><rect x="60" y="68" width="16" height="8"/>
    <rect x="45" y="84" width="22" height="8"/><rect x="76" y="80" width="14" height="12"/>
</svg>

                    <div class="text-dark fw-bold small mt-2">ID: EW-<?= str_pad($id_warga ?? $id_user, 4, '0', STR_PAD_LEFT); ?></div>
                </div>
            </div>

           
<div class="card card-modern overflow-hidden">
    <a href="tampil_warga.php" class="menu-item">
        <span>👥 Data Warga</span>
        <span>›</span>
    </a>

    <a href="profil.php" class="menu-item">
        <span>👤 Profil Saya</span>
        <span>›</span>
    </a>

    <a href="logout.php" class="menu-item">
        <span>🚪 Keluar dari Akun</span>
        <span>›</span>
    </a>
</div>

        </div>
    </div>
</div>

<?php endif; ?>

</div>

</body>
</html>
