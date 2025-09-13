<?php
require_once 'config.php';
requireLogin();

if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sistem Perpustakaan</title>
    <?= getGlobalCSS() ?>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚙️ Admin Panel</h1>
            <div class="nav-menu">
                <a href="dashboard.php">🏠 Dashboard</a>
                <a href="admin.php" class="active">⚙️ Admin Panel</a>
                <a href="logout.php" class="btn-danger">🚪 Keluar</a>
            </div>
        </div>
        
        <div class="content">
            <div class="card" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
                <h2>🛠️ Panel Administrasi Sistem</h2>
                <p>Kelola seluruh aspek sistem perpustakaan dari sini</p>
            </div>
            
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Statistik Sistem</h3>
                    <p><strong>Total Buku:</strong> 1,234 judul</p>
                    <p><strong>Anggota Aktif:</strong> 567 orang</p>
                    <p><strong>Buku Dipinjam:</strong> 89 buku</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">🔧</div>
                    <h3>Pengaturan Sistem</h3>
                    <p>Konfigurasi aturan peminjaman, denda, dan notifikasi</p>
                    <br><a href="#" class="btn">Pengaturan</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">💾</div>
                    <h3>Backup Data</h3>
                    <p>Backup dan restore data sistem perpustakaan</p>
                    <br><a href="#" class="btn btn-success">Backup Now</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">🔐</div>
                    <h3>Log Aktivitas</h3>
                    <p>Monitor semua aktivitas pengguna dalam sistem</p>
                    <br><a href="#" class="btn">Lihat Log</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">📧</div>
                    <h3>Kirim Notifikasi</h3>
                    <p>Broadcast pesan ke semua anggota perpustakaan</p>
                    <br><a href="#" class="btn">Kirim Pesan</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">⚠️</div>
                    <h3>Sistem Maintenance</h3>
                    <p>Mode maintenance dan update sistem</p>
                    <br><a href="#" class="btn btn-danger">Maintenance</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>