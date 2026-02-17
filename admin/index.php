<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ===== AMBIL DATA BUKU =====
$query = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Perpustakaan</title>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, <?= $_SESSION['nama'] ?>!</p>
    
    <p>
        <a href="buku_add.php">Tambah Buku Baru</a> | 
        <a href="transaksi_list.php">Lihat Transaksi</a> | 
        <a href="anggota_list.php">Kelola Anggota</a> | 
        <a href="../logout.php">Logout</a>
    </p>
    
    <hr>
    
    <h2>Daftar Semua Buku</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        
        <?php while ($buku = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $buku['id'] ?></td>
            <td><?= $buku['judul_buku'] ?></td>
            <td><?= $buku['pengarang'] ?></td>
            <td><?= $buku['penerbit'] ?></td>
            <td><?= $buku['tahun_terbit'] ?></td>
            <td><?= $buku['status_buku'] ?></td>
            <td>
                <a href="buku_edit.php?id=<?= $buku['id'] ?>">Edit</a> |
                <a href="buku_delete.php?id=<?= $buku['id'] ?>" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
