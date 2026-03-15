<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== AMBIL DATA ANGGOTA =====
$query = "SELECT * FROM anggota ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Anggota - Admin</title>
</head>
<body>
    <h1>Daftar Anggota Perpustakaan</h1>
    
    <p><a href="index.php">Kembali ke Dashboard</a></p>
    <p><a href="anggota_add.php">Tambah Anggota Baru</a></p>
    
    <hr>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
        
        <?php while ($anggota = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $anggota['id'] ?></td>
            <td><?= $anggota['nis'] ?></td>
            <td><?= $anggota['nama_anggota'] ?></td>
            <td><?= $anggota['username'] ?></td>
            <td><?= $anggota['kelas'] ?></td>
            <td>
                <a href="anggota_edit.php?id=<?= $anggota['id'] ?>">Edit</a> |
                <a href="anggota_delete.php?id=<?= $anggota['id'] ?>" 
                   onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
