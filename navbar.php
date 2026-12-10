<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">🌿 Eco Warga</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link" href="tampil_cluster.php">Data Cluster</a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <a class="nav-link" href="tampil_warga.php">Data Warga</a>
        </li>
      </ul>
      <span class="navbar-text text-white me-3">
        Halo, <b><?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></b> (<?= strtoupper($_SESSION['role'] ?? ''); ?>)
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
