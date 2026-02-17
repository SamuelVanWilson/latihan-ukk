<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== AMBIL DATA ANGGOTA =====
$id = $_GET['id'];
$query = "SELECT * FROM anggota WHERE id='$id'";
$result = mysqli_query($conn, $query);
$anggota = mysqli_fetch_assoc($result);

// ===== LOGIKA UPDATE =====
if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_anggota'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $kelas = $_POST['kelas'];
    
    $query = "UPDATE anggota SET 
              nis='$nis', 
              nama_anggota='$nama', 
              username='$username', 
              password='$password', 
              kelas='$kelas' 
              WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: anggota_list.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota - Admin</title>
</head>
<body>
    <h1>Edit Data Anggota</h1>
    
    <p><a href="anggota_list.php">Kembali ke Daftar Anggota</a></p>
    
    <hr>
    
    <form method="POST">
        <table>
            <tr>
                <td>NIS:</td>
                <td><input type="text" name="nis" value="<?= $anggota['nis'] ?>" required></td>
            </tr>
            <tr>
                <td>Nama Lengkap:</td>
                <td><input type="text" name="nama_anggota" value="<?= $anggota['nama_anggota'] ?>" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" value="<?= $anggota['username'] ?>" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" value="<?= $anggota['password'] ?>" required></td>
            </tr>
            <tr>
                <td>Kelas:</td>
                <td><input type="text" name="kelas" value="<?= $anggota['kelas'] ?>" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="update">Update</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
