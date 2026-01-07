<?php
// 1. Izinkan error reporting untuk debugging (PENTING!)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pastikan header JSON selalu terkirim, bahkan jika ada error
header('Content-Type: application/json');

try {
    session_start();

    // 2. Cek Path Autoload Composer
    $autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';
    if (!file_exists($autoloadPath)) {
        throw new Exception('Library Midtrans belum terinstall. Cek folder vendor.');
    }
    require_once $autoloadPath;

    // 3. FIX: Koneksi Database (Gunakan connection.php)
    $connectionPath = dirname(__DIR__) . '/connection.php';
    if (!file_exists($connectionPath)) {
        throw new Exception('File connection.php tidak ditemukan di: ' . $connectionPath);
    }
    include $connectionPath; // <--- SUDAH DIPERBAIKI

    // 4. Konfigurasi Midtrans
    // Pastikan Server Key ini BENAR dari dashboard Sandbox
    \Midtrans\Config::$serverKey = 'SB-Mid-server-gzMOmkD-EGd-6EVay3-gg-Ex'; 
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    // 5. Terima Data JSON
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        throw new Exception('Data JSON kosong atau tidak valid');
    }

    // 6. Ambil Data Session
    if(!isset($_SESSION['user_id'])) {
        throw new Exception("Sesi login habis. Silakan login ulang.");
    }
    
    $id_pengajuan = $data['id_pengajuan'];
    $amount = (int) $data['amount'];
    $tipe = $data['tipe'];
    $nama_klien = $_SESSION['name'] ?? 'Klien Alkasva';
    $email_klien = $_SESSION['email'] ?? 'test@example.com'; // Pastikan email ada
    $id_klien = $_SESSION['user_id'];

    // 7. Buat Order ID Unik
    // Format: TRX-IDPROYEK-TIMESTAMP-RANDOM
    $order_id = "TRX-" . $id_pengajuan . "-" . time() . "-" . rand(100, 999);

      // 8. Parameter Midtrans (Update: Tambahkan bank transfer jika ingin VA spesifik)
    $params = [
        'transaction_details' => [
            'order_id' => $order_id,
            'gross_amount' => $amount,
        ],
        'customer_details' => [
            'first_name' => $nama_klien,
            'email' => $email_klien,
        ],
        'enabled_payments' => ['bank_transfer', 'gopay', 'shopeepay'], // Opsional: Batasi metode
        'item_details' => [
            [
                'id' => 'ITEM-' . $id_pengajuan,
                'price' => $amount,
                'quantity' => 1,
                'name' => substr($tipe . " (#" . $id_pengajuan . ")", 0, 50)
            ]
        ]
    ];

    // 9. Request Token ke Midtrans
    $snapToken = \Midtrans\Snap::getSnapToken($params);

    // 10. Simpan Transaksi ke Database (Tambahkan kolom nomor_va meskipun kosong di awal)
    $query = "INSERT INTO transaksi (order_id, id_pengajuan, klien_id, gross_amount, tipe_pembayaran, status_transaksi, snap_token, nomor_va)
          VALUES ('$order_id', '$id_pengajuan', '$id_klien', '$amount', '$tipe', 'pending', '$snapToken', '')";
    
    if(!mysqli_query($conn, $query)) {
        throw new Exception("Database Error: " . mysqli_error($conn));
    }

    // 11. Kirim Response Sukses
    echo json_encode(['token' => $snapToken, 'order_id' => $order_id]);

} catch (Exception $e) {
    // Tangkap error apa saja dan kirim sebagai JSON
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>