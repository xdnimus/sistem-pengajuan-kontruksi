<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Upload</title>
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
include '../connection.php'; // Sesuaikan path ini

$id_tim_pengupload = isset($_SESSION['id_tim']) ? $_SESSION['id_tim'] : 'NULL';

// --- FUNGSI NOTIFIKASI MODERN CUSTOM (TANPA SWEETALERT) ---
function showNotification($type, $title, $message, $redirectUrl = null) {
    // Tentukan warna dan ikon berdasarkan tipe status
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

    // Output HTML Modal Modern
    echo "
    <div class='fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4 animate-fade-in'>
        <div class='bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-100'>
            <div class='p-8 text-center'>
                <div class='mx-auto flex items-center justify-center h-20 w-20 rounded-full $iconBg mb-6 animate-bounce-short'>
                    <i class='fa-solid $iconClass text-4xl $iconColor'></i>
                </div>
                
                <h3 class='text-2xl font-bold text-gray-800 mb-2'>$title</h3>
                <p class='text-gray-500 text-sm mb-8 leading-relaxed'>$message</p>
                
                <button onclick=\"$action\" class='w-full py-3.5 px-6 text-white font-bold rounded-xl shadow-lg transition transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-opacity-50 $btnClass'>
                    Mengerti
                </button>
            </div>
        </div>
    </div>
    ";
    exit; // Hentikan script setelah menampilkan notifikasi
}

// 1. Cek Login & Role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    showNotification('error', 'Akses Ditolak', 'Anda tidak memiliki izin untuk mengakses halaman ini.', '../index.php');
}

// 2. Cek apakah tombol submit ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Tangkap ID
    $id_pengajuan = isset($_POST['id_pengajuan']) ? mysqli_real_escape_string($conn, $_POST['id_pengajuan']) : '';

    // Validasi: Pastikan Proyek Dipilih
    if (empty($id_pengajuan)) {
        showNotification('error', 'Data Belum Lengkap', 'Harap pilih proyek terlebih dahulu dari daftar dropdown!');
    }

    // Validasi: Pastikan ID Pengajuan Valid di Database
    $checkQuery = "SELECT id_pengajuan FROM pengajuan WHERE id_pengajuan = '$id_pengajuan'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) === 0) {
        showNotification('error', 'Tidak Ditemukan', 'Proyek tidak ditemukan dalam database!');
    }

    // Siapkan Variabel File
    $file_desain = $_FILES['file_desain'];
    $file_rab = $_FILES['file_rab'];

    // --- FUNGSI UPLOAD ---
    function uploadFile($fileInfo, $targetDir, $allowedTypes, $prefix) {
        if ($fileInfo['error'] !== 0) {
            return ['status' => false, 'msg' => 'Tidak ada file yang dipilih atau terjadi error upload.'];
        }

        $fileName = $fileInfo['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedTypes)) {
            return ['status' => false, 'msg' => 'Tipe file tidak valid! (' . $fileName . ')'];
        }

        if ($fileInfo['size'] > 10000000) {
            return ['status' => false, 'msg' => 'Ukuran file terlalu besar (Max 10MB).'];
        }

        $newFileName = $prefix . '_' . uniqid() . '.' . $fileExt;
        $targetPath = $targetDir . $newFileName;

        if (move_uploaded_file($fileInfo['tmp_name'], $targetPath)) {
            return ['status' => true, 'fileName' => $newFileName];
        } else {
            return ['status' => false, 'msg' => 'Gagal memindahkan file ke folder uploads.'];
        }
    }

    // --- 1. PROSES UPLOAD DESAIN ---
    if (!is_dir('../uploads/desain')) mkdir('../uploads/desain', 0777, true);
    
    $uploadDesain = uploadFile($file_desain, '../uploads/desain/', ['jpg', 'jpeg', 'png', 'pdf'], 'Desain');
    
    if (!$uploadDesain['status']) {
        showNotification('error', 'Gagal Upload Desain', $uploadDesain['msg']);
    }

    // --- 2. PROSES UPLOAD RAB ---
    if (!is_dir('../uploads/rab')) mkdir('../uploads/rab', 0777, true);

    $uploadRAB = uploadFile($file_rab, '../uploads/rab/', ['pdf', 'xls', 'xlsx'], 'RAB');

    if (!$uploadRAB['status']) {
        // Hapus file desain jika RAB gagal
        if(file_exists('../uploads/desain/' . $uploadDesain['fileName'])) {
            unlink('../uploads/desain/' . $uploadDesain['fileName']);
        }
        showNotification('error', 'Gagal Upload RAB', $uploadRAB['msg']);
    }

    // --- 3. SIMPAN KE DATABASE ---
    $nama_file_desain = $uploadDesain['fileName'];
    $nama_file_rab = $uploadRAB['fileName'];

    $query = "INSERT INTO dokumen_proyek (id_pengajuan, file_desain, file_rab,id_tim) 
              VALUES ('$id_pengajuan', '$nama_file_desain', '$nama_file_rab','$id_tim_pengupload')";

    if (mysqli_query($conn, $query)) {
        
        // --- NOTIFIKASI SUKSES MODERN ---
        showNotification('success', 'Berhasil Disimpan!', 'Dokumen Desain dan RAB berhasil diupload ke sistem.', 'input_data_tim.php');

    } else {
        // Hapus file jika database gagal
        if(file_exists('../uploads/desain/' . $nama_file_desain)) unlink('../uploads/desain/' . $nama_file_desain);
        if(file_exists('../uploads/rab/' . $nama_file_rab)) unlink('../uploads/rab/' . $nama_file_rab);
        
        showNotification('error', 'Database Error', 'Terjadi kesalahan sistem: ' . mysqli_error($conn));
    }

} else {
    header("Location: input_data_tim.php");
}
?>

</body>
</html>