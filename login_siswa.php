<?php
session_start();
include 'config.php';

// ===== LOGIKA LOGIN =====
$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Login sebagai Siswa
    $query = "SELECT * FROM anggota WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['login'] = true;
        $_SESSION['role'] = 'siswa';
        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama_anggota'];
        $_SESSION['kelas'] = $data['kelas'];
        header("Location: siswa/index.php");
        exit;
    } else {
        $error = "Username atau password siswa salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Perpustakaan</title>
</head>
<body>
    <h1>Login Perpustakaan</h1>
    
    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <table>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
        </table>
        <a href="login_admin.php">Login Sebagai Admin</a>
    </form>
    
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</body>
</html>
