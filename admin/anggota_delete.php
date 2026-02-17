<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== HAPUS ANGGOTA =====
$id = $_GET['id'];
$query = "DELETE FROM anggota WHERE id='$id'";
mysqli_query($conn, $query);

header("Location: anggota_list.php");
exit;
?>
