<?php
session_start();
include '../../connection.php';

if (!isset($_SESSION['user_id'])) exit;
$klien_id = $_SESSION['user_id'];

// Ambil chat urut dari yang lama ke baru
$query = "SELECT * FROM chat WHERE klien_id = '$klien_id' ORDER BY waktu ASC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // JIKA PENGIRIM = KLIEN (Kanan, Biru)
        if ($row['pengirim'] == 'klien') {
            echo '<div class="bg-alkasva-blue text-white p-3 rounded-lg rounded-br-none text-sm ml-auto max-w-xs shadow-sm break-words mb-2">
                    ' . htmlspecialchars($row['pesan']) . '
                    <div class="text-[10px] text-blue-200 mt-1 text-right">' . date('H:i', strtotime($row['waktu'])) . '</div>
                  </div>';
        } 
        // JIKA PENGIRIM = ADMIN (Kiri, Abu-abu)
        else {
            echo '<div class="bg-gray-100 text-gray-800 p-3 rounded-lg rounded-tl-none text-sm mr-auto max-w-xs shadow-sm break-words mb-2 border border-gray-200">
                    <span class="text-[10px] font-bold text-alkasva-blue block mb-1">Admin</span>
                    ' . htmlspecialchars($row['pesan']) . '
                    <div class="text-[10px] text-gray-400 mt-1">' . date('H:i', strtotime($row['waktu'])) . '</div>
                  </div>';
        }
    }
} else {
    echo '<div class="text-center text-gray-400 text-xs mt-4">Belum ada pesan. Sapa admin sekarang!</div>';
}
?>