<?php
session_start();
include '../connection.php'; // Pastikan path ke file koneksi benar

// Ambil data yang dikirim oleh JavaScript melalui URL
$order_id = $_GET['order_id'] ?? '';
$status   = $_GET['status'] ?? '';
$va_number = $_GET['va_number'] ?? '';

if (!empty($order_id) && !empty($status)) {
    // Keamanan: Pastikan hanya status tertentu yang diizinkan
    $allowed_status = ['success', 'pending', 'failure'];
    
    if (in_array($status, $allowed_status)) {
        // Jalankan Query Update
        $query = "UPDATE transaksi SET 
          status_transaksi = '$status', 
          nomor_va = '$va_number',
          waktu_transaksi = NOW() 
          WHERE order_id = '$order_id'";
        
        if (mysqli_query($conn, $query)) {
            header("Location: pembayaran_klien.php?update=success");
            exit();
        } else {
            echo "Error database: " . mysqli_error($conn);
        }
    } else {
        echo "Status tidak valid.";
    }
} else {
    // Jika diakses langsung tanpa data, kembalikan ke dashboard
    header("Location: pembayaran_klien.php");
}
?>