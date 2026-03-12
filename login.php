<?php
session_start();
include 'connection.php';

// ==========================================================
// PROSES LOGIN
// ==========================================================
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // Konfigurasi Mapping Tabel & Kolom
    $config = [];
    
    // Perhatikan: Pastikan value di HTML <option value="..."> sama dengan pengecekan di bawah ini
    if ($role === 'admin') {
        $config = [
            'table'     => 'admin',
            'id_col'    => 'id_admin',
            'name_col'  => 'nama_admin',
            'email_col' => 'email_admin',
            'pass_col'  => 'password_admin',
            'dashboard' => 'admin/dashboard_admin.php'
        ];
    } elseif ($role === 'klien') {
        $config = [
            'table'     => 'klien',
            'id_col'    => 'klien_id',
            'name_col'  => 'nama_klien',
            'email_col' => 'email_klien',
            'pass_col'  => 'password_klien',
            'dashboard' => 'klien/dashboard_klien.php'
        ];
    } elseif ($role === 'tim' || $role === 'tim_proyek') { 
        // Note: Saya tambahkan 'tim' ATAU 'tim_proyek' untuk jaga-jaga jika value HTML Anda 'tim'
        $config = [
            'table'     => 'tim_proyek',
            'id_col'    => 'id_tim',
            'name_col'  => 'nama_tim_proyek',
            'email_col' => 'email_tim_proyek',
            'pass_col'  => 'password_tim_proyek',
            'dashboard' => 'tim_proyek/dashboard_tim.php'
        ];
    } else {
        // Debugging jika Role tidak dikenali
        die("<h3>ERROR ROLE:</h3> Role yang dikirim dari HTML adalah: <b>" . $role . "</b>. <br>Tidak ada kondisi IF yang cocok di PHP.");
    }

    // Query Login
    $query = "SELECT * FROM " . $config['table'] . " WHERE " . $config['email_col'] . " = '$email'";

    // ==========================================================
    // AREA DEBUGGING (Cek Output di Layar)
    // ==========================================================
    echo "<div style='background-color: #f8d7da; padding: 20px; border: 1px solid #f5c6cb; color: #721c24; font-family: Arial, sans-serif;'>";
    echo "<h3>🛠️ MODE DEBUGGING AKTIF</h3>";
    echo "<p><strong>1. Role yang diterima:</strong> " . $role . "</p>";
    echo "<p><strong>2. Tabel yang dicek:</strong> " . $config['table'] . "</p>";
    echo "<p><strong>3. Kolom Email yang dicari:</strong> " . $config['email_col'] . "</p>";
    echo "<p><strong>4. Email yang diinput:</strong> " . $email . "</p>";
    echo "<p><strong>5. Query SQL:</strong> <br><code style='background: #fff; padding: 5px; display:block;'>" . $query . "</code></p>";
    echo "<hr>";
    
    // Cek koneksi database
    if (!$conn) {
        echo "<p><strong>Status Koneksi DB:</strong> ❌ GAGAL (" . mysqli_connect_error() . ")</p>";
    } else {
        echo "<p><strong>Status Koneksi DB:</strong> ✅ Berhasil</p>";
    }

    // Cek hasil query langsung di sini
    $test_result = mysqli_query($conn, $query);
    $jumlah_data = mysqli_num_rows($test_result);
    
    echo "<p><strong>Hasil Pencarian Data:</strong> " . $jumlah_data . " data ditemukan.</p>";
    
    if ($jumlah_data == 0) {
        echo "<p>👉 <em>Artinya: Email tidak ada di tabel tersebut, atau salah ketik.</em></p>";
    } else {
        echo "<p>👉 <em>Artinya: Email DITEMUKAN! Masalahnya mungkin di password.</em></p>";
        $data_user = mysqli_fetch_assoc($test_result);
        echo "<p><strong>Hash Password di DB:</strong> " . $data_user[$config['pass_col']] . "</p>";
        echo "<p><strong>Password yang Anda ketik:</strong> " . $password . "</p>";
        
        $verify = password_verify($password, $data_user[$config['pass_col']]);
        echo "<p><strong>Hasil Cek Password:</strong> " . ($verify ? "✅ COCOK" : "❌ TIDAK COCOK") . "</p>";
    }

    echo "</div>";
    // die(); // Matikan script agar tidak redirect
    // ==========================================================
    // AKHIR DEBUGGING
    // ==========================================================

    $result = mysqli_query($conn, $query);

    // Cek apakah email ditemukan
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi Password Hash
        if (password_verify($password, $row[$config['pass_col']])) {
            $_SESSION['user_id'] = $row[$config['id_col']];
            $_SESSION['name']    = $row[$config['name_col']];
            $_SESSION['role']    = $role;
                
            
            if ($role === 'tim' || $role === 'tim_proyek') {
                $_SESSION['id_tim'] = $row['id_tim']; 
            } else {
                $_SESSION['id_tim'] = null; 
            }

            // Redirect ke Dashboard (Tidak perlu notif di sini karena pindah halaman)
            header("Location: " . $config['dashboard']);
            exit;
        } else {
            // Password Salah -> Kirim error ke index.php
            header("Location: index.php?error=Password yang Anda masukkan salah!");
            exit;
        }
    } else {
        // Email Tidak Ditemukan -> Kirim error ke index.php
        header("Location: index.php?error=Email tidak terdaftar!");
        exit;
    }
}
?>