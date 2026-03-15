<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== LOGIKA REGISTRASI =====
$error = "";
$success = "";

if (isset($_POST['Tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_anggota'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $kelas = $_POST['kelas'];
    
    // Cek username sudah ada atau belum
    $query_cek = "SELECT * FROM anggota WHERE username='$username'";
    $result_cek = mysqli_query($conn, $query_cek);
    
    if (mysqli_num_rows($result_cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Insert anggota baru
        $query = "INSERT INTO anggota (nis, nama_anggota, username, password, kelas) 
                  VALUES ('$nis', '$nama', '$username', '$password', '$kelas')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Berhasil menambahkan anggota baru!";
            header("Location: anggota_list.php");
            exit;
        } else {
            $error = "Registrasi gagal!";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota - Admin</title>
</head>
<body>
    <h1>Tambah Data Anggota</h1>
    
    <p><a href="anggota_list.php">Kembali ke Daftar Anggota</a></p>
    
    <hr>
    
    <form method="POST">
        <table>
            <tr>
                <td>NIS:</td>
                <td><input type="text" name="nis" value="" required></td>
            </tr>
            <tr>
                <td>Nama Lengkap:</td>
                <td><input type="text" name="nama_anggota" value="" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" value="" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" value="" required></td>
            </tr>
            <tr>
                <td>Kelas:</td>
                <td><input type="text" name="kelas" value="" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="Tambah">Tambah</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
