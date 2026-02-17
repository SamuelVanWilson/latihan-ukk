<?php
session_start();
include '../config.php';

// ===== CEK SESSION SISWA =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

// ===== AMBIL BUKU YANG TERSEDIA =====
$query = "SELECT * FROM buku WHERE status_buku='tersedia' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa - Perpustakaan</title>
</head>
<body>
    <h1>Dashboard Siswa</h1>
    <p>Selamat datang, <?= $_SESSION['nama'] ?> (<?= $_SESSION['kelas'] ?>)</p>
    
    <p>
        <a href="pengembalian.php">Buku Saya</a> | 
        <a href="../logout.php">Logout</a>
    </p>
    
    <hr>
    
    <h2>Daftar Buku Tersedia</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Aksi</th>
        </tr>
        
        <?php while ($buku = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $buku['id'] ?></td>
            <td><?= $buku['judul_buku'] ?></td>
            <td><?= $buku['pengarang'] ?></td>
            <td><?= $buku['penerbit'] ?></td>
            <td><?= $buku['tahun_terbit'] ?></td>
            <td>
                <a href="pinjam.php?id=<?= $buku['id'] ?>" onclick="return confirm('Pinjam buku ini?')">Pinjam</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
