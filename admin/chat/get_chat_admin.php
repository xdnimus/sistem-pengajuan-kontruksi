<?php
session_start();
// Mundur 2 langkah untuk ke connection.php
include '../../connection.php'; 

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) exit;

$klien_id = $_GET['id'];

// Tandai pesan dari klien ini sebagai "sudah dibaca"
mysqli_query($conn, "UPDATE chat SET status_baca = 1 WHERE klien_id = '$klien_id' AND pengirim = 'klien'");

// Ambil chat
$query = "SELECT * FROM chat WHERE klien_id = '$klien_id' ORDER BY waktu ASC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // JIKA PENGIRIM = ADMIN (SAYA) -> KANAN, BIRU
        if ($row['pengirim'] == 'admin') {
            echo '<div class="bg-alkasva-blue text-white p-3 rounded-lg rounded-br-none text-sm ml-auto max-w-xs shadow-sm break-words mb-2">
                    ' . htmlspecialchars($row['pesan']) . '
                    <div class="text-[10px] text-blue-200 mt-1 text-right">' . date('H:i', strtotime($row['waktu'])) . '</div>
                  </div>';
        } 
        // JIKA PENGIRIM = KLIEN (LAWAN) -> KIRI, ABU-ABU
        else {
            echo '<div class="bg-gray-100 text-gray-800 p-3 rounded-lg rounded-tl-none text-sm mr-auto max-w-xs shadow-sm break-words mb-2 border border-gray-200">
                    ' . htmlspecialchars($row['pesan']) . '
                    <div class="text-[10px] text-gray-400 mt-1">' . date('H:i', strtotime($row['waktu'])) . '</div>
                  </div>';
        }
    }
} else {
    echo '<div class="text-center text-gray-400 text-xs mt-4">Belum ada riwayat chat.</div>';
}
?>