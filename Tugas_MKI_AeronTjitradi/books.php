<?php
require_once 'config.php';
requireLogin();

// Simulasi data buku
$books = [
    ['id' => 1, 'title' => 'Pemrograman PHP & MySQL', 'author' => 'Bunafit Nugroho', 'category' => 'Teknologi', 'status' => 'Tersedia'],
    ['id' => 2, 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'category' => 'Novel', 'status' => 'Dipinjam'],
    ['id' => 3, 'title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'category' => 'Sejarah', 'status' => 'Tersedia'],
    ['id' => 4, 'title' => 'Algoritma & Struktur Data', 'author' => 'Rinaldi Munir', 'category' => 'Teknologi', 'status' => 'Tersedia'],
    ['id' => 5, 'title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'category' => 'Filosofi', 'status' => 'Dipinjam'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Sistem Perpustakaan</title>
    <?= getGlobalCSS() ?>
    <style>
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .book-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            background: white;
            transition: transform 0.3s ease;
        }
        
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .book-status {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-available {
            background: #27ae60;
        }
        
        .status-borrowed {
            background: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Katalog Buku</h1>
            <div class="nav-menu">
                <a href="dashboard.php">🏠 Dashboard</a>
                <a href="books.php" class="active">📖 Katalog Buku</a>
                <a href="profile.php">👤 Profil</a>
                <a href="logout.php" class="btn-danger">🚪 Keluar</a>
            </div>
        </div>
        
        <div class="content">
            <h2>📖 Koleksi Buku Perpustakaan</h2>
            
            <div class="book-grid">
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <p><strong>Pengarang:</strong> <?= htmlspecialchars($book['author']) ?></p>
                        <p><strong>Kategori:</strong> <?= htmlspecialchars($book['category']) ?></p>
                        <p><strong>Status:</strong> 
                            <span class="book-status <?= $book['status'] === 'Tersedia' ? 'status-available' : 'status-borrowed' ?>">
                                <?= $book['status'] ?>
                            </span>
                        </p>
                        <br>
                        <?php if ($book['status'] === 'Tersedia'): ?>
                            <a href="#" class="btn btn-success">📚 Pinjam Buku</a>
                        <?php else: ?>
                            <a href="#" class="btn" style="opacity: 0.6; cursor: not-allowed;">⏳ Sedang Dipinjam</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>