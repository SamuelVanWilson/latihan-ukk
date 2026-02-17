<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ===== AMBIL DATA BUKU BERDASARKAN ID =====
$id = $_GET['id'];
$query = "SELECT * FROM buku WHERE id='$id'";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

// ===== LOGIKA UPDATE BUKU =====
$sukses = "";

if (isset($_POST['update'])) {
    $judul = $_POST['judul_buku'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    
    $query = "UPDATE buku SET 
              judul_buku='$judul', 
              pengarang='$pengarang', 
              penerbit='$penerbit', 
              tahun_terbit='$tahun' 
              WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        $sukses = "Buku berhasil diupdate!";
        // Refresh data
        $result = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
        $buku = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku - Admin</title>
</head>
<body>
    <h1>Edit Buku</h1>
    
    <p><a href="index.php">Kembali ke Dashboard</a></p>
    
    <?php if ($sukses): ?>
        <p style="color: green;"><?= $sukses ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <table>
            <tr>
                <td>Judul Buku:</td>
                <td><input type="text" name="judul_buku" value="<?= $buku['judul_buku'] ?>" required></td>
            </tr>
            <tr>
                <td>Pengarang:</td>
                <td><input type="text" name="pengarang" value="<?= $buku['pengarang'] ?>" required></td>
            </tr>
            <tr>
                <td>Penerbit:</td>
                <td><input type="text" name="penerbit" value="<?= $buku['penerbit'] ?>" required></td>
            </tr>
            <tr>
                <td>Tahun Terbit:</td>
                <td><input type="number" name="tahun_terbit" value="<?= $buku['tahun_terbit'] ?>" min="1900" max="2100" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="update">Update Buku</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
