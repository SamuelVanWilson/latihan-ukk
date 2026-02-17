<?php
session_start();
include '../config.php';

// ===== CEK SESSION ADMIN =====
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit;
}

// ===== LOGIKA APPROVE/REJECT =====
if (isset($_GET['aksi'])) {
    $id_transaksi = $_GET['id'];
    $aksi = $_GET['aksi'];
    
    if ($aksi == 'setuju') {
        // Ambil id_buku dari transaksi
        $query = "SELECT id_buku FROM transaksi WHERE id='$id_transaksi'";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);
        $id_buku = $data['id_buku'];
        
        // Update status transaksi menjadi dipinjam
        $query1 = "UPDATE transaksi SET status_transaksi='dipinjam' WHERE id='$id_transaksi'";
        mysqli_query($conn, $query1);
        
        // Update status buku menjadi dipinjam
        $query2 = "UPDATE buku SET status_buku='tidak tersedia' WHERE id='$id_buku'";
        mysqli_query($conn, $query2);
        
        header("Location: transaksi_list.php");
        exit;
    } 
    elseif ($aksi == 'tolak') {
        // Update status transaksi menjadi ditolak
        $query = "UPDATE transaksi SET status_transaksi='ditolak' WHERE id='$id_transaksi'";
        mysqli_query($conn, $query);
        
        header("Location: transaksi_list.php");
        exit;
    }
}
?>
