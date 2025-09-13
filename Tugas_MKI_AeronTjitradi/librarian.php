<?php
require_once 'config.php';
requireLogin();

if (!isLibrarian()) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Panel - Sistem Perpustakaan</title>
    <?= getGlobalCSS() ?>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Panel Pustakawan</h1>
            <div class="nav-menu">
                <a href="dashboard.php">🏠 Dashboard</a>
                <a href="librarian.php" class="active">📚 Librarian Panel</a>
                <a href="logout.php" class="btn-danger">🚪 Keluar</a>
            </div>
        </div>
        
        <div class="content">
            <div class="card" style="background: linear-gradient(135deg, #8e44ad, #9b59b6); color: white;">
                <h2>📚 Panel Pengelolaan Perpustakaan</h2>
                <p>Kelola operasional harian perpustakaan dengan efisien</p>
            </div>
            
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-icon">📈</div>
                    <h3>Aktivitas Hari Ini</h3>
                    <p><strong>Buku Dipinjam:</strong> 12 buku</p>
                    <p><strong>Buku Dikembalikan:</strong> 8 buku</p>
                    <p><strong>Anggota Baru:</strong> 3 orang</p>
                    <p><strong>Reservasi:</strong> 5 buku</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">🔄</div>
                    <h3>Quick Actions</h3>
                    <p>Aksi cepat untuk aktivitas sehari-hari</p>
                    <br>
                    <a href="#" class="btn btn-success">📚 Pinjam Buku</a>
                    <a href="#" class="btn">↩️ Terima Kembali</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">⚠️</div>
                    <h3>Peringatan Sistem</h3>
                    <p><strong>Buku Terlambat:</strong> 7 buku</p>
                    <p><strong>Buku Hampir Hilang:</strong> 2 buku</p>
                    <p><strong>Stok Menipis:</strong> 5 judul</p>
                    <br><a href="#" class="btn btn-danger">Lihat Detail</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">📋</div>
                    <h3>Tugas Pending</h3>
                    <p>• Katalog 15 buku baru</p>
                    <p>• Verifikasi 8 anggota baru</p>
                    <p>• Update 3 data buku</p>
                    <br><a href="#" class="btn">Lihat Semua</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">👥</div>
                    <h3>Anggota Aktif</h3>
                    <p>Monitor aktivitas anggota perpustakaan</p>
                    <br><a href="#" class="btn">Kelola Anggota</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Laporan Bulanan</h3>
                    <p>Generate laporan untuk keperluan administrasi</p>
                    <br><a href="#" class="btn">Buat Laporan</a>
                </div>
            </div>
            
            <div class="card" style="margin-top: 30px;">
                <h3>📋 Daftar Buku Populer Bulan Ini</h3>
                <div style="overflow-x: auto; margin-top: 15px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Judul Buku</th>
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Pengarang</th>
                                <th style="padding: 10px; text-align: center; border-bottom: 1px solid #ddd;">Dipinjam</th>
                                <th style="padding: 10px; text-align: center; border-bottom: 1px solid #ddd;">Tersedia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Pemrograman PHP & MySQL</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Bunafit Nugroho</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">15x</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">3</td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Laskar Pelangi</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Andrea Hirata</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">12x</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">1</td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Filosofi Teras</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;">Henry Manampiring</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">10x</td>
                                <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">2</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>