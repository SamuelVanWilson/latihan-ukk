<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== LOGIKA PENGEMBALIAN BUKU =====
$id_transaksi = $_GET['id'];
$tgl_kembali = date('Y-m-d H:i:s');

// Ambil id_buku dari transaksi
$query = "SELECT id_buku FROM transaksi WHERE id='$id_transaksi'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$id_buku = $data['id_buku'];

// Update status transaksi menjadi dikembalikan
$query1 = "UPDATE transaksi SET 
           tgl_kembali='$tgl_kembali', 
           status_transaksi='dikembalikan' 
           WHERE id='$id_transaksi'";
mysqli_query($conn, $query1);

// Update status buku menjadi tersedia
$query2 = "UPDATE buku SET status_buku='tersedia' WHERE id='$id_buku'";
mysqli_query($conn, $query2);

header("Location: transaksi_list.php");
exit;
?>
