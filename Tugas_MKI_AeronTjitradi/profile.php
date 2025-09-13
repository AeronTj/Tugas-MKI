<?php
require_once 'config.php';
requireLogin();

$user = $_SESSION['user'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Sistem Perpustakaan</title>
    <?= getGlobalCSS() ?>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Profil Pengguna</h1>
            <div class="nav-menu">
                <a href="dashboard.php">🏠 Dashboard</a>
                <a href="books.php">📖 Katalog Buku</a>
                <a href="profile.php" class="active">👤 Profil</a>
                <a href="logout.php" class="btn-danger">🚪 Keluar</a>
            </div>
        </div>
        
        <div class="content">
            <div class="card">
                <h2>📋 Informasi Profil</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div>
                        <p><strong>Nama Lengkap:</strong><br><?= htmlspecialchars($user['name']) ?></p>
                    </div>
                    <div>
                        <p><strong>Username:</strong><br><?= htmlspecialchars($username) ?></p>
                    </div>
                    <div>
                        <p><strong>Email:</strong><br><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    <div>
                        <p><strong>Role:</strong><br><?= $user['role'] === 'admin' ? 'Administrator' : 'Pengguna' ?></p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Statistik Peminjaman</h3>
                    <p><strong>Total Buku Dipinjam:</strong> 15 buku</p>
                    <p><strong>Buku Aktif:</strong> 3 buku</p>
                    <p><strong>Terlambat:</strong> 0 buku</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">⚙️</div>
                    <h3>Pengaturan Akun</h3>
                    <p>Ubah password dan preferensi notifikasi</p>
                    <br><a href="#" class="btn">Edit Profil</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
