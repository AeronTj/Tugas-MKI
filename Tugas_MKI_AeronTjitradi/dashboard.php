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
    <title>Dashboard - Sistem Perpustakaan Digital</title>
    <?= getGlobalCSS() ?>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Dashboard Perpustakaan</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="active">🏠 Dashboard</a>
                <?php if (isAdmin()): ?>
                    <a href="admin.php">⚙️ Admin Panel</a>
                <?php elseif (isLibrarian()): ?>
                    <a href="librarian.php">📚 Librarian Panel</a>
                <?php else: ?>
                    <a href="books.php">📖 Katalog Buku</a>
                    <a href="profile.php">👤 Profil</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-danger">🚪 Keluar</a>
            </div>
        </div>
        
        <div class="content">
            <div class="card" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white;">
                <h2>Selamat datang, <?= htmlspecialchars($user['name']) ?>! 👋</h2>
                <p>Role: <?php 
                    if ($user['role'] === 'admin') echo '👑 Administrator';
                    elseif ($user['role'] === 'librarian') echo '📚 Pustakawan';
                    else echo '👤 Pengguna';
                ?></p>
                <p>Email: <?= htmlspecialchars($user['email']) ?></p>
            </div>
            
            <?php if (isAdmin()): ?>
                <!-- Admin Dashboard -->
                <h2>📊 Menu Administrator</h2>
                <div class="dashboard-grid">
                    <div class="card">
                        <div class="card-icon">📚</div>
                        <h3>Kelola Buku</h3>
                        <p>Tambah, edit, hapus, dan organisasi koleksi buku perpustakaan</p>
                        <br><a href="books_admin.php" class="btn">Kelola Buku</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">👥</div>
                        <h3>Kelola Anggota</h3>
                        <p>Manajemen data anggota perpustakaan dan verifikasi keanggotaan</p>
                        <br><a href="members.php" class="btn">Kelola Anggota</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">📋</div>
                        <h3>Transaksi Peminjaman</h3>
                        <p>Monitor aktivitas peminjaman, pengembalian, dan denda</p>
                        <br><a href="transactions.php" class="btn">Lihat Transaksi</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">📈</div>
                        <h3>Laporan Statistik</h3>
                        <p>Analisis data dan generate laporan kinerja perpustakaan</p>
                        <br><a href="reports.php" class="btn">Buat Laporan</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- User Dashboard -->
                <h2>📖 Menu Pengguna</h2>
                <div class="dashboard-grid">
                    <div class="card">
                        <div class="card-icon">🔍</div>
                        <h3>Cari Buku</h3>
                        <p>Temukan buku berdasarkan judul, pengarang, atau kategori</p>
                        <br><a href="search.php" class="btn">Mulai Pencarian</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">📚</div>
                        <h3>Katalog Buku</h3>
                        <p>Jelajahi seluruh koleksi buku yang tersedia di perpustakaan</p>
                        <br><a href="books.php" class="btn">Lihat Katalog</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">📖</div>
                        <h3>Peminjaman Saya</h3>
                        <p>Lihat status buku yang sedang dipinjam dan riwayat</p>
                        <br><a href="my_loans.php" class="btn">Cek Peminjaman</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">❤️</div>
                        <h3>Wishlist</h3>
                        <p>Simpan daftar buku yang ingin dipinjam di kemudian hari</p>
                        <br><a href="wishlist.php" class="btn">Lihat Wishlist</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add interactive card effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(function(card) {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>