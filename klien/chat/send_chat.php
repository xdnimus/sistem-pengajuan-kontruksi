<?php
session_start();
include '../../connection.php';

// Pastikan yang akses adalah Klien
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $klien_id = $_SESSION['user_id'];
    
    // Ambil data JSON dari Javascript
    $data = json_decode(file_get_contents('php://input'), true);
    $pesan = mysqli_real_escape_string($conn, $data['pesan']);

    if (!empty($pesan)) {
        // Simpan pesan dengan pengirim = 'klien'
        $query = "INSERT INTO chat (klien_id, pengirim, pesan) VALUES ('$klien_id', 'klien', '$pesan')";
        mysqli_query($conn, $query);
    }
}
?>