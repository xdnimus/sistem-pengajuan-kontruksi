<?php
session_start();
include 'connection.php';

// ==========================================================
// PROSES REGISTER
// ==========================================================
if (isset($_POST['register'])) {
    // 1. Tangkap Input & Amankan
    $nama     = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $role     = mysqli_real_escape_string($conn, $_POST['role']); 

    // 2. Validasi Password
    if ($password !== $confirm) {
        header("Location: index.php?error=Password konfirmasi tidak cocok!");
        exit;
    }

    // 3. Konfigurasi Tabel Berdasarkan Role
    $tables = [
        'admin' => [
            'table' => 'admin', 
            'email_col' => 'email_admin', 
            'nama_col' => 'nama_admin', 
            'pass_col' => 'password_admin'
        ],
        'tim' => [
            'table' => 'tim_proyek', 
            'email_col' => 'email_tim_proyek', 
            'nama_col' => 'nama_tim_proyek', 
            'pass_col' => 'password_tim_proyek'
        ],
        'klien' => [
            'table' => 'klien', 
            'email_col' => 'email_klien', 
            'nama_col' => 'nama_klien', 
            'pass_col' => 'password_klien'
        ]
    ];

    if (!isset($tables[$role])) {
        header("Location: index.php?error=Role tidak valid!");
        exit;
    }

    $config = $tables[$role];
    
    // 4. Cek Email Terdaftar
    $check_query = "SELECT {$config['email_col']} FROM {$config['table']} WHERE {$config['email_col']} = '$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        header("Location: index.php?error=Email sudah terdaftar, silakan login.");
        exit;
    }

    // 5. Enkripsi Password & Insert Data
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert_query = "INSERT INTO {$config['table']} ({$config['nama_col']}, {$config['email_col']}, {$config['pass_col']}) 
                     VALUES ('$nama', '$email', '$hashed_password')";
    
    // EKSEKUSI QUERY DAN REDIRECT (Perbaikan Utama Disini)
    if (mysqli_query($conn, $insert_query)) {
        // Jika Sukses -> Kirim status 'registered' ke index.php
        header("Location: index.php?status=registered");
        exit;
    } else {
        // Jika Gagal -> Kirim pesan error ke index.php
        header("Location: index.php?error=Gagal mendaftar: " . mysqli_error($conn));
        exit;
    }
}
?>