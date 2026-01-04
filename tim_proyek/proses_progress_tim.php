<?php
session_start();
include '../connection.php'; // Sesuaikan path koneksi

// 1. Cek Login
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    echo "<script>alert('Akses Ditolak!'); window.location='../index.php';</script>";
    exit;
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
        echo "<script>alert('Harap lengkapi semua data form!'); window.history.back();</script>";
        exit;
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
            echo "<script>alert('Format file tidak valid! Gunakan JPG, PNG, atau PDF.'); window.history.back();</script>";
            exit;
        }

        if ($file_bukti['size'] > 5000000) { // 5MB
            echo "<script>alert('Ukuran file terlalu besar (Max 5MB).'); window.history.back();</script>";
            exit;
        }

        // Buat nama unik: Bukti_Minggu4_ID123_random.jpg
        $nama_file_baru = "Bukti_" . str_replace(' ', '', $minggu_ke) . "_ID" . $id_pengajuan . "_" . uniqid() . "." . $fileExt;
        
        // Pastikan folder ada
        if (!is_dir('../uploads/progress')) mkdir('../uploads/progress', 0777, true);
        
        // Pindahkan file
        move_uploaded_file($file_bukti['tmp_name'], '../uploads/progress/' . $nama_file_baru);
    } else {
        echo "<script>alert('Wajib upload foto/bukti lapangan!'); window.history.back();</script>";
        exit;
    }

    // --- SIMPAN KE DATABASE ---
    $query = "INSERT INTO progress_proyek (id_pengajuan, minggu_ke, tanggal_laporan, status_pekerjaan, persentase, file_bukti) 
              VALUES ('$id_pengajuan', '$minggu_ke', '$tanggal', '$status_pekerjaan', '$persen', '$nama_file_baru')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Laporan Progress Berhasil Disimpan!'); 
                window.location='input_data_tim.php';
              </script>";
    } else {
        // Hapus file jika gagal insert db
        if (file_exists('../uploads/progress/' . $nama_file_baru)) {
            unlink('../uploads/progress/' . $nama_file_baru);
        }
        echo "<script>
                alert('Database Error: " . mysqli_error($conn) . "'); 
                window.history.back();
              </script>";
    }

} else {
    header("Location: input_data_tim.php");
}
?>