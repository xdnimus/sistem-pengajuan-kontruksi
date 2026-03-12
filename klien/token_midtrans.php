<?php
// Izinkan Error Reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

try {
    session_start();
    require_once dirname(__DIR__) . '/vendor/autoload.php';
    include dirname(__DIR__) . '/connection.php';

    // Konfigurasi Midtrans
    \Midtrans\Config::$serverKey = 'SB-Mid-server-gzMOmkD-EGd-6EVay3-gg-Ex'; 
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) throw new Exception('Data kosong');

    // Ambil Data
    $order_id = $data['order_id']; // Order ID dari database (INV-...)
    $amount = (int) $data['amount'];
    $tipe = $data['tipe'];
    
    // Validasi Cek apakah Order ID ada di database dan milik klien ini
    $id_klien = $_SESSION['user_id'];
    $cek = mysqli_query($conn, "SELECT * FROM transaksi WHERE order_id = '$order_id' AND klien_id = '$id_klien'");
    if(mysqli_num_rows($cek) == 0) {
        throw new Exception("Tagihan tidak ditemukan.");
    }

    // Parameter Midtrans
    $params = [
        'transaction_details' => [
            'order_id' => $order_id, // Gunakan Order ID yang sama!
            'gross_amount' => $amount,
        ],
        'customer_details' => [
            'first_name' => $_SESSION['name'],
            'email' => 'client@example.com', // Sesuaikan
        ],
        'item_details' => [[
            'id' => 'ITEM1',
            'price' => $amount,
            'quantity' => 1,
            'name' => substr($tipe, 0, 50)
        ]]
    ];

    // Minta Token Baru
    $snapToken = \Midtrans\Snap::getSnapToken($params);

    // UPDATE Tabel Transaksi (Simpan Tokennya saja)
    $query = "UPDATE transaksi SET snap_token = '$snapToken' WHERE order_id = '$order_id'";
    mysqli_query($conn, $query);

    echo json_encode(['token' => $snapToken]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>