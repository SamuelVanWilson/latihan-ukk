<?php
session_start();
include '../config.php';

// ===== CEK SESSION SISWA =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login_siswa.php");
    exit;
}

$id_anggota = $_SESSION['id'];
$query = "SELECT t.*, b.judul_buku, b.pengarang 
          FROM transaksi t
          JOIN buku b ON t.id_buku = b.id
          WHERE t.id_anggota='$id_anggota'
          ORDER BY t.id DESC";
$result = mysqli_query($conn, $query);
"SELECT t.*, b.judul_buku, b.pengarang
FROM transaksi t
JOIN buku b ON t.id_buku = b.id
WHERE t.id_buku='$id'"
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman - Siswa</title>
</head>
<body>
    <h1>Riwayat Peminjaman Buku</h1>
    
    <p><a href="index.php">Kembali ke Dashboard</a></p>
    
    <hr>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
        
        <?php while ($transaksi = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $transaksi['id'] ?></td>
            <td><?= $transaksi['judul_buku'] ?></td>
            <td><?= $transaksi['pengarang'] ?></td>
            <td><?= $transaksi['tgl_pinjam'] ?></td>
            <td><?= $transaksi['tgl_kembali'] ?? '-' ?></td>
            <td><?= $transaksi['status'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <p><em>Catatan: Hanya admin yang dapat memproses pengembalian buku.</em></p>
</body>
</html>
