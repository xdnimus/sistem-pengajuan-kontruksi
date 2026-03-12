<?php
session_start();
include '../connection.php';

$order_id = $_GET['order_id'] ?? '';
$status = $_GET['status'] ?? '';
$va = $_GET['va'] ?? '';

if ($order_id && $status) {
    // Update status transaksi jadi success/pending/failure
    $query = "UPDATE transaksi SET 
              status_transaksi = '$status', 
              nomor_va = '$va', 
              waktu_transaksi = NOW() 
              WHERE order_id = '$order_id'";
    
    mysqli_query($conn, $query);
    
    header("Location: pembayaran_klien.php");
} else {
    echo "Data tidak valid.";
}
?>