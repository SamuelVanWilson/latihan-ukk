<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ===== LOGIKA HAPUS BUKU =====
$id = $_GET['id'];

$query = "DELETE FROM buku WHERE id='$id'";
mysqli_query($conn, $query);

// Redirect kembali ke dashboard
header("Location: index.php");
exit;
?>
