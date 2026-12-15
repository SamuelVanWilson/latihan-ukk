<?php
session_start();
include '../config.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

$query = "SELECT t.*, a.nama_anggota, a.kelas, b.judul_buku 
          FROM transaksi t
          JOIN anggota a ON t.id_anggota = a.id
          JOIN buku b ON t.id_buku = b.id
          ORDER BY t.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Transaksi - Admin</title>
</head>
<body>
    <h1>Daftar Transaksi Peminjaman</h1>
    
    <p><a href="index.php">Kembali ke Dashboard</a></p>
    
    <hr>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        
        <?php while ($transaksi = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $transaksi['id'] ?></td>
            <td><?= $transaksi['nama_anggota'] ?></td>
            <td><?= $transaksi['kelas'] ?></td>
            <td><?= $transaksi['judul_buku'] ?></td>
            <td><?= $transaksi['tgl_pinjam'] ?></td>
            <td><?= $transaksi['tgl_kembali'] ?? '-' ?></td>
            <td><?= $transaksi['status'] ?></td>
            <td>
                <?php if ($transaksi['status'] == 'menunggu disetujui'): ?>
                    <a href="approve_pinjam.php?id=<?= $transaksi['id'] ?>&aksi=setuju" 
                       onclick="return confirm('Setujui peminjaman ini?')">Setujui</a> | 
                    <a href="approve_pinjam.php?id=<?= $transaksi['id'] ?>&aksi=tolak" 
                       onclick="return confirm('Tolak peminjaman ini?')">Tolak</a>
                <?php elseif ($transaksi['status'] == 'dipinjam'): ?>
                    <a href="proses_pengembalian.php?id=<?= $transaksi['id'] ?>" 
                       onclick="return confirm('Proses pengembalian buku ini?')">Kembalikan</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
