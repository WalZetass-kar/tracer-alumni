<?php
/**
 * Script untuk update URL gambar berita menjadi URL yang valid
 * Jalankan sekali saja: http://localhost/alumni/update_images.php
 */

require_once 'config/Database.php';

$db = \Config\Database::getConnection();

// Update gambar berita dengan URL yang valid
$updates = [
    [
        'title' => 'Peresmian Gedung Baru Fakultas Teknik',
        'image' => 'https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    [
        'title' => 'Wisuda Periode Juli 2026',
        'image' => 'https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?auto=compress&cs=tinysrgb&w=800'
    ],
    [
        'title' => 'Job Fair Alumni 2026',
        'image' => 'https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800'
    ]
];

foreach ($updates as $update) {
    $stmt = $db->prepare("UPDATE `news` SET `image` = :image WHERE `title` = :title");
    $stmt->execute([
        'image' => $update['image'],
        'title' => $update['title']
    ]);
}

echo "<h2>Update Selesai!</h2>";
echo "<p>Semua gambar berita sudah diupdate dengan URL yang valid.</p>";
echo "<p><a href='admin/berita.php'>Lihat Halaman Berita Admin</a></p>";
echo "<p><a href='index.php'>Kembali ke Dashboard</a></p>";
?>
