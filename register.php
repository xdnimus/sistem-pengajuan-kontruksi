<?php
session_start();
include 'connection.php';

// ==========================================================
// PROSES REGISTER (FINAL FIX)
// ==========================================================
if (isset($_POST['register'])) {
    // 1. Tangkap Input & Amankan
    $nama     = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Pastikan menangkap no_hp, jika tidak ada set kosong
    $no_hp    = isset($_POST['no_hp']) ? mysqli_real_escape_string($conn, $_POST['no_hp']) : '';
    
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
            'pass_col' => 'password_klien',
            'hp_col'   => 'no_hp' // Definisi kolom HP untuk Klien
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

    // 5. Enkripsi Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. LOGIKA INSERT (BAGIAN INI YANG SEBELUMNYA SALAH)
    // Kita harus membedakan query karena tabel 'admin' & 'tim' TIDAK PUNYA kolom no_hp.
    
    if ($role == 'klien') {
        // KHUSUS KLIEN: Masukkan No HP
        $insert_query = "INSERT INTO {$config['table']} 
                        ({$config['nama_col']}, {$config['email_col']}, {$config['hp_col']}, {$config['pass_col']}) 
                        VALUES 
                        ('$nama', '$email', '$no_hp', '$hashed_password')";
    } else {
        // KHUSUS ADMIN & TIM: JANGAN masukkan No HP (karena kolomnya tidak ada)
        $insert_query = "INSERT INTO {$config['table']} 
                        ({$config['nama_col']}, {$config['email_col']}, {$config['pass_col']}) 
                        VALUES 
                        ('$nama', '$email', '$hashed_password')";
    }
    
    // 7. EKSEKUSI QUERY
    if (mysqli_query($conn, $insert_query)) {
        header("Location: index.php?status=registered");
        exit;
    } else {
        // Tampilkan error spesifik database agar ketahuan jika ada kolom yang salah
        header("Location: index.php?error=Gagal mendaftar: " . mysqli_error($conn));
        exit;
    }
}
?>