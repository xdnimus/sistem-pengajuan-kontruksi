<?php
session_start();
include '../connection.php'; // Sesuaikan path ini dengan file koneksi Anda (misal: ../connection.php)

// 1. Cek Login & Role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    echo "<script>alert('Akses Ditolak!'); window.location='../index.php';</script>";
    exit;
}

// 2. Cek apakah tombol submit ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- PERBAIKAN DI SINI ---
    // Kita tangkap 'id_pengajuan' (angka ID), BUKAN 'nama_proyek' (teks).
    $id_pengajuan = isset($_POST['id_pengajuan']) ? mysqli_real_escape_string($conn, $_POST['id_pengajuan']) : '';

    // Validasi: Pastikan Proyek Dipilih
    if (empty($id_pengajuan)) {
        echo "<script>alert('Harap pilih proyek terlebih dahulu dari daftar dropdown!'); window.history.back();</script>";
        exit;
    }

    // Siapkan Variabel File
    $file_desain = $_FILES['file_desain'];
    $file_rab = $_FILES['file_rab'];

    // --- FUNGSI UPLOAD ---
    function uploadFile($fileInfo, $targetDir, $allowedTypes, $prefix) {
        // Cek Error Upload
        if ($fileInfo['error'] !== 0) {
            return ['status' => false, 'msg' => 'Tidak ada file yang dipilih atau terjadi error upload.'];
        }

        // Cek Ekstensi
        $fileName = $fileInfo['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedTypes)) {
            return ['status' => false, 'msg' => 'Tipe file tidak valid! (' . $fileName . ')'];
        }

        // Cek Ukuran (Max 10MB)
        if ($fileInfo['size'] > 10000000) {
            return ['status' => false, 'msg' => 'Ukuran file terlalu besar (Max 10MB).'];
        }

        // Generate Nama File Unik
        $newFileName = $prefix . '_' . uniqid() . '.' . $fileExt;
        $targetPath = $targetDir . $newFileName;

        // Pindahkan File
        if (move_uploaded_file($fileInfo['tmp_name'], $targetPath)) {
            return ['status' => true, 'fileName' => $newFileName];
        } else {
            return ['status' => false, 'msg' => 'Gagal memindahkan file ke folder uploads.'];
        }
    }

    // --- 1. PROSES UPLOAD DESAIN ---
    // Pastikan folder ada
    if (!is_dir('../uploads/desain')) mkdir('../uploads/desain', 0777, true);
    
    $uploadDesain = uploadFile($file_desain, '../uploads/desain/', ['jpg', 'jpeg', 'png', 'pdf'], 'Desain');
    
    if (!$uploadDesain['status']) {
        echo "<script>alert('Gagal Upload Desain: " . $uploadDesain['msg'] . "'); window.history.back();</script>";
        exit;
    }

    // --- 2. PROSES UPLOAD RAB ---
    // Pastikan folder ada
    if (!is_dir('../uploads/rab')) mkdir('../uploads/rab', 0777, true);

    $uploadRAB = uploadFile($file_rab, '../uploads/rab/', ['pdf', 'xls', 'xlsx'], 'RAB');

    if (!$uploadRAB['status']) {
        // Jika RAB gagal, hapus file desain yang sudah terlanjur di-upload agar tidak nyampah
        unlink('../uploads/desain/' . $uploadDesain['fileName']);
        
        echo "<script>alert('Gagal Upload RAB: " . $uploadRAB['msg'] . "'); window.history.back();</script>";
        exit;
    }

    // --- 3. SIMPAN KE DATABASE ---
    $nama_file_desain = $uploadDesain['fileName'];
    $nama_file_rab = $uploadRAB['fileName'];

    // PERBAIKAN QUERY: Menggunakan kolom 'id_pengajuan', bukan 'nama_proyek'
    $query = "INSERT INTO dokumen_proyek (id_pengajuan, file_desain, file_rab) 
              VALUES ('$id_pengajuan', '$nama_file_desain', '$nama_file_rab')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Dokumen Berhasil Disimpan!'); 
                window.location='input_data_tim.php';
              </script>";
    } else {
        // Hapus file jika database gagal
        unlink('../uploads/desain/' . $nama_file_desain);
        unlink('../uploads/rab/' . $nama_file_rab);
        
        echo "<script>
                alert('Database Error: " . mysqli_error($conn) . "'); 
                window.history.back();
              </script>";
    }

} else {
    // Jika akses langsung tanpa POST
    header("Location: input_data_tim.php");
}
?>