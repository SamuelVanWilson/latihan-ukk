<?php
session_start();
include 'config.php';

// ===== LOGIKA REGISTRASI =====
$error = "";
$success = "";

if (isset($_POST['register'])) {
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
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Anggota - Perpustakaan</title>
</head>
<body>
    <h1>Registrasi Anggota Perpustakaan</h1>
    
    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <p style="color: green;"><?= $success ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <table>
            <tr>
                <td>NIS:</td>
                <td><input type="text" name="nis" required></td>
            </tr>
            <tr>
                <td>Nama Lengkap:</td>
                <td><input type="text" name="nama_anggota" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td>Kelas:</td>
                <td><input type="text" name="kelas" placeholder="XII RPL 1" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="register">Daftar</button>
                </td>
            </tr>
        </table>
    </form>
    
    <p>Sudah punya akun? <a href="login_siswa.php">Login di sini</a></p>
</body>
</html>
