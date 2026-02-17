<?php
session_start();
include '../config.php';

// ===== CEK SESSION SISWA =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login_siswa.php");
    exit;
}

// ===== AMBIL DATA BUKU =====
$id_buku = $_GET['id'];
$query = "SELECT * FROM buku WHERE id='$id_buku' AND status_buku='tersedia'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Buku tidak tersedia!'); window.location='index.php';</script>";
    exit;
}

$buku = mysqli_fetch_assoc($result);

// ===== LOGIKA PINJAM BUKU =====
if (isset($_POST['pinjam'])) {
    $id_anggota = $_SESSION['id'];
    $tgl_pinjam = date('Y-m-d H:i:s');
    $tgl_kembali = $_POST['tgl_kembali'];
    
    // Insert transaksi baru dengan status menunggu approve
    $query = "INSERT INTO transaksi (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status_transaksi) 
              VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'menunggu_approve')";
    mysqli_query($conn, $query);
    
    echo "<script>
            alert('Permintaan peminjaman berhasil! Harap datang ke petugas perpustakaan.');
            window.location='pengembalian.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku - Siswa</title>
</head>
<body>
    <h1>Form Peminjaman Buku</h1>
    
    <p><a href="index.php">Kembali ke Dashboard</a></p>
    
    <hr>
    
    <h3>Detail Buku:</h3>
    <p><strong>Judul:</strong> <?= $buku['judul_buku'] ?></p>
    <p><strong>Pengarang:</strong> <?= $buku['pengarang'] ?></p>
    <p><strong>Penerbit:</strong> <?= $buku['penerbit'] ?></p>
    
    <hr>
    
    <form method="POST">
        <table>
            <tr>
                <td>Tanggal Rencana Pengembalian:</td>
                <td><input type="datetime-local" name="tgl_kembali" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="pinjam">Ajukan Peminjaman</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
