<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Laporan Progress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body>

<?php
session_start();
include '../connection.php'; // Sesuaikan path koneksi Anda
$id_tim_pengupload = isset($_SESSION['id_tim']) ? $_SESSION['id_tim'] : 'NULL';
// --- FUNGSI NOTIFIKASI MODERN CUSTOM (TANPA SWEETALERT) ---
function showNotification($type, $title, $message, $redirectUrl = null) {
    // Tentukan warna dan ikon berdasarkan status
    if ($type == 'success') {
        $iconBg = 'bg-green-100';
        $iconColor = 'text-green-600';
        $iconClass = 'fa-check';
        $btnClass = 'bg-green-600 hover:bg-green-700 shadow-green-200';
    } else { // error / warning
        $iconBg = 'bg-red-100';
        $iconColor = 'text-red-600';
        $iconClass = 'fa-xmark';
        $btnClass = 'bg-red-600 hover:bg-red-700 shadow-red-200';
    }

    // Tentukan aksi tombol (Redirect atau Back)
    $action = $redirectUrl ? "window.location.href='$redirectUrl'" : "window.history.back()";

    // Output HTML Modal
    echo "
    <div class='fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4 animate-fade-in'>
        <div class='bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-100'>
            <div class='p-8 text-center'>
                <div class='mx-auto flex items-center justify-center h-20 w-20 rounded-full $iconBg mb-6'>
                    <i class='fa-solid $iconClass text-4xl $iconColor'></i>
                </div>
                
                <h3 class='text-2xl font-bold text-gray-800 mb-2'>$title</h3>
                <p class='text-gray-500 text-sm mb-8 leading-relaxed'>$message</p>
                
                <button onclick=\"$action\" class='w-full py-3.5 px-6 text-white font-bold rounded-xl shadow-lg transition transform hover:scale-[1.02] focus:outline-none $btnClass'>
                    Mengerti
                </button>
            </div>
        </div>
    </div>
    ";
    exit; // Hentikan script agar tidak lanjut
}

// 1. Cek Login
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    showNotification('error', 'Akses Ditolak', 'Anda tidak memiliki izin akses.', '../index.php');
}

// 2. Cek Method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil Data Input
    $id_pengajuan = mysqli_real_escape_string($conn, $_POST['id_pengajuan']);
    $minggu_ke = mysqli_real_escape_string($conn, $_POST['minggu_ke']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $status_pekerjaan = mysqli_real_escape_string($conn, $_POST['status_progress']);
    $persen = (int) $_POST['persen'];

    // Validasi Input Wajib
    if (empty($id_pengajuan) || empty($minggu_ke) || empty($tanggal)) {
        showNotification('error', 'Data Tidak Lengkap', 'Harap lengkapi semua form yang tersedia!');
    }

    // --- PROSES UPLOAD FILE BUKTI ---
    $file_bukti = $_FILES['file_pendukung'];
    $nama_file_baru = "";

    // Cek apakah ada file yang diupload
    if ($file_bukti['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $fileName = $file_bukti['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowed)) {
            showNotification('error', 'Format Salah', 'Format file tidak valid! Gunakan JPG, PNG, atau PDF.');
        }

        if ($file_bukti['size'] > 5000000) { // 5MB
            showNotification('error', 'File Terlalu Besar', 'Ukuran file maksimal adalah 5MB.');
        }

        // Buat nama unik: Bukti_Minggu4_ID123_random.jpg
        $nama_file_baru = "Bukti_" . str_replace(' ', '', $minggu_ke) . "_ID" . $id_pengajuan . "_" . uniqid() . "." . $fileExt;
        
        // Pastikan folder ada
        if (!is_dir('../uploads/progress')) mkdir('../uploads/progress', 0777, true);
        
        // Pindahkan file
        if (!move_uploaded_file($file_bukti['tmp_name'], '../uploads/progress/' . $nama_file_baru)) {
            showNotification('error', 'Gagal Upload', 'Terjadi kesalahan saat memindahkan file ke server.');
        }

    } else {
        // Jika file wajib diupload tapi tidak ada
        showNotification('error', 'File Kosong', 'Wajib upload foto/bukti lapangan!');
    }

    // --- SIMPAN KE DATABASE ---
    

    if (isset($_SESSION['id_tim']) && !empty($_SESSION['id_tim'])) {
        // Jika ada, kita bungkus angkanya dengan tanda kutip untuk SQL. Contoh hasil: '5'
        $id_tim_sql = "'" . mysqli_real_escape_string($conn, $_SESSION['id_tim']) . "'";
    } else {
        // Jika tidak ada, kita set text NULL (tanpa tanda kutip). Contoh hasil: NULL
        $id_tim_sql = "NULL";
    }

            $query = "INSERT INTO progress_proyek 
              (id_pengajuan, minggu_ke, tanggal_laporan, status_pekerjaan, persentase, file_bukti, id_tim) 
              VALUES 
              ('$id_pengajuan', '$minggu_ke', '$tanggal', '$status_pekerjaan', '$persen', '$nama_file_baru', $id_tim_sql)";

    if (mysqli_query($conn, $query)) {
        
        // --- LOGIKA TAMBAHAN: UPDATE STATUS PENGAJUAN JIKA 100% ---
        if ($persen == 100) {
            $update_status = "UPDATE pengajuan SET status_pengajuan = 'Selesai' WHERE id_pengajuan = '$id_pengajuan'";
            mysqli_query($conn, $update_status);
        }

        // --- SUKSES ---
        showNotification('success', 'Berhasil Disimpan!', 'Laporan Progress mingguan berhasil diperbarui.', 'input_data_tim.php');
        
    } else {
        // --- GAGAL (Hapus file agar server bersih) ---
        if (file_exists('../uploads/progress/' . $nama_file_baru)) {
            unlink('../uploads/progress/' . $nama_file_baru);
        }
        showNotification('error', 'Database Error', 'Gagal menyimpan data: ' . mysqli_error($conn));
    }

} else {
    header("Location: input_data_tim.php");
}
?>

</body>
</html>