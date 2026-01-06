<?php
session_start();
include '../../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $klien_id = $data['klien_id'];
    $pesan = mysqli_real_escape_string($conn, $data['pesan']);

    if (!empty($pesan)) {
        // Simpan sebagai 'admin'
        $query = "INSERT INTO chat (klien_id, pengirim, pesan, status_baca) VALUES ('$klien_id', 'admin', '$pesan', 0)";
        mysqli_query($conn, $query);
    }
}
?>