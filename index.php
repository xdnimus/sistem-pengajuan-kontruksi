<?php
session_start();
include 'connection.php'; // Pastikan koneksi database tersedia

// LOGIKA TRACKING (SIMPLE ID)
$track_data = null;
$track_error = null;
$show_track_modal = false;

if (isset($_GET['track_code'])) {
    $input_raw = $_GET['track_code'];
    
    // HANYA AMBIL ANGKA SAJA (Abaikan huruf PRJ, #, dll)
    $clean_id = intval(preg_replace('/[^0-9]/', '', $input_raw));

    if ($clean_id > 0) {
        // Cari data pakai ID asli
        $query_track = "SELECT p.*, k.nama_klien 
                        FROM pengajuan p 
                        JOIN klien k ON p.klien_id = k.klien_id 
                        WHERE p.id_pengajuan = '$clean_id'";
        
        $result_track = mysqli_query($conn, $query_track);

        if (mysqli_num_rows($result_track) > 0) {
            $track_data = mysqli_fetch_assoc($result_track);
            $show_track_modal = true;
        } else {
            $track_error = "Proyek dengan ID #PRJ-" . str_pad($clean_id, 5, "0", STR_PAD_LEFT) . " tidak ditemukan.";
            $show_track_modal = true;
        }
    } else {
        $track_error = "Format kode salah.";
        $show_track_modal = true;
    }
}

// Simulasi Data Proyek (Biasanya ini dari Database MySQL)
$projects = [
    [
        "title" => "Desain Interior Rumah Modern",
        "image" => "img/desain1.jpeg",
        "desc" => "Desain yang mengutamakan kesederhanaan dan fungsionalitas."
    ],
    [
        "title" => "Desain Interior RS AZMURA",
        "image" => "img/desain2.jpeg",
        "desc" => "Transformasi fasad dan interior untuk kenyamanan pasien."
    ],
    [
        "title" => "Desain Interior Kantor Bapelkes Sumatera Selatan",
        "image" => "img/desain3.jpeg",
        "desc" => "Desain yang menggabungkan elemen alami dan modern."
    ],
    [
        "title" => "Desain Interior Cafe Cozy",
        "image" => "img/desain4.jpeg",
        "desc" => "Suasana hangat dengan pencahayaan lembut dan furnitur kayu."
    ],
    [
        "title" => "Desain Interior Toko Retail",
        "image" => "img/desain5.jpeg",
        "desc" => "Layout yang memaksimalkan ruang dan menonjolkan produk."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV. Alkasva - Smart Management</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: {
                            blue: '#1a237e',
                            purple: '#7c3aed',
                            teal: '#14b8a6',
                            amber: '#f59e0b',
                            rose: '#ec4899'
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans text-gray-800 antialiased">

    <nav class="fixed w-full z-50 top-0 bg-gradient-to-r from-alkasva-blue via-alkasva-purple to-alkasva-teal shadow-lg py-4 md:-mb-5">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="#" class="text-3xl font-bold text-white flex items-center gap-2 cursor-default">
            <img src="img/logo.png" alt="Alkasva Logo" class="h-10 w-auto brightness-0 invert">
            <span class="text-lg">Alkasva</span>
            </a>

            <div class="hidden md:flex space-x-8 text-sm font-medium text-white">
                <a href="#home" class="hover:text-alkasva-blue transition">Home</a>
                <a href="#about" class="hover:text-alkasva-blue transition">About</a>
                <a href="#contact" class="hover:text-alkasva-blue transition">Contact Us</a>
            </div>

            <div class="flex items-center gap-4">
                <a onclick="openLoginModal(); switchMode('register')" class="cursor-pointer text-sm font-bold text-white hover:text-alkasva-blue transition">Sign Up</a>
                <a onclick="openLoginModal()" class="cursor-pointer px-6 py-2 text-sm font-semibold border-2 border-white rounded-full hover:bg-white hover:text-alkasva-blue transition duration-300">
                    Log In
                </a>
            </div>
        </div>
    </nav>

    <section id="home" class="pt-40 md:pt-28 pb-5 text-center px-4 bg-gradient-to-b from-alkasva-blue/10 via-alkasva-purple/5 to-white">
        <div class="container mx-auto max-w-4xl">
            <h1 class="text-4xl md:text-5xl font-bold text-alkasva-blue mb-10 leading-tight md:mt-4">
                Building Better Through<br>
                <span class="bg-gradient-to-r from-alkasva-purple to-alkasva-teal bg-clip-text text-transparent">Smart Management.</span>
            </h1>

            <form action="index.php" method="GET" class="bg-gradient-to-r from-alkasva-purple to-alkasva-teal p-4 sm:p-6 rounded-xl inline-block w-full max-w-2xl shadow-xl mx-auto transform transition hover:scale-[1.02]">
                <label class="block text-left text-sm font-bold text-white mb-2 ml-1">
                    <i class="fa-solid fa-location-dot mr-1"></i> Lacak Proyek Anda
                </label>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-2">
                    <input type="text" 
                           name="track_code"
                           placeholder="#PRJ-00001" 
                           required
                           class="flex-1 px-4 py-3 outline-none text-gray-700 bg-white rounded-lg shadow-inner font-mono font-semibold uppercase focus:ring-2 focus:ring-alkasva-amber"
                    >
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-alkasva-blue text-white font-bold rounded-lg hover:bg-blue-900 transition shadow-lg flex items-center justify-center gap-2">
                         Lacak <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>

            <p class="mt-10  text-sm font-bold text-alkasva-blue tracking-wide uppercase">
                Transparansi Proyek dalam Satu Platform Terintegrasi.
            </p>
        </div>
    </section>

    <section id="projects" class="pt-2 pb-10 px-4 bg-gradient-to-b from-white to-alkasva-purple/5 ">
    <div class="container mx-auto">
        
        <div class="relative flex items-center justify-center w-full max-w-7xl mx-auto px-4 md:px-12">
            
            <button id="prevBtn" class="flex absolute left-0 z-20 w-10 h-10 md:w-12 md:h-12 border-2 border-alkasva-purple rounded-full items-center justify-center bg-white text-alkasva-purple hover:bg-alkasva-purple hover:text-white transition shadow-lg opacity-50 cursor-not-allowed" onclick="moveSlider(-1)" disabled>
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="w-full overflow-hidden rounded-lg"> 
                <div id="sliderTrack" class="flex transition-transform duration-500 ease-in-out">
                    
                    <?php foreach($projects as $project): ?>
                    <div class="w-full md:w-1/3 flex-shrink-0 flex-grow-0 px-3">
                        
                        <div class="group relative bg-gradient-to-br from-alkasva-teal/20 to-alkasva-purple/20 h-64 rounded-lg overflow-hidden cursor-pointer shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-alkasva-teal/30">
                            
                            <img src="<?= $project['image'] ?>" alt="<?= $project['title'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                            
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 group-hover:bg-gradient-to-t from-alkasva-blue/90 to-alkasva-purple/70 transition duration-300 z-10 opacity-0 group-hover:opacity-100">
                                <span class="font-semibold text-lg text-center text-white px-2"><?= $project['title'] ?></span>
                                <span class="text-xs mt-2 text-alkasva-amber text-center px-4"><?= $project['desc'] ?></span>
                            </div>
                            
                            <div class="absolute bottom-0 left-0 w-full bg-white/80 p-2 text-center group-hover:opacity-0 transition">
                                <span class="text-sm font-bold text-gray-800"><?= $project['title'] ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>

            <button id="nextBtn" class="flex absolute right-0 z-20 w-10 h-10 md:w-12 md:h-12 border-2 border-alkasva-purple rounded-full items-center justify-center bg-white text-alkasva-purple hover:bg-alkasva-purple hover:text-white transition shadow-lg" onclick="moveSlider(1)">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

        </div>

    </div>
</section>

<script>
    let currentIndex = 0;
    const totalProjects = <?= count($projects); ?>; 
    
    function getItemsPerView() {
        return window.innerWidth >= 768 ? 3 : 1;
    }
    
    let itemsPerView = getItemsPerView();
    let maxIndex = totalProjects - itemsPerView;

    const track = document.getElementById('sliderTrack');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    function moveSlider(direction) {
        currentIndex += direction;

        // Validasi batas
        if (currentIndex < 0) {
            currentIndex = 0;
        } else if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
        }

        updateSliderPosition();
        updateButtonState();
    }

    function updateSliderPosition() {
        const percentage = (100 / itemsPerView) * currentIndex;
        track.style.transform = `translateX(-${percentage}%)`;
    }

    function updateButtonState() {
        // Tombol Prev
        if (currentIndex === 0) {
            prevBtn.classList.add('opacity-50', 'cursor-not-allowed');
            prevBtn.disabled = true;
        } else {
            prevBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            prevBtn.disabled = false;
        }

        // Tombol Next
        if (currentIndex >= maxIndex) {
            nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
            nextBtn.disabled = true;
        } else {
            nextBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            nextBtn.disabled = false;
        }
    }

    // Tangani saat ukuran layar berubah (rotasi HP atau resize browser)
    window.addEventListener('resize', () => {
        const newItemsPerView = getItemsPerView();
        if (newItemsPerView !== itemsPerView) {
            itemsPerView = newItemsPerView;
            maxIndex = totalProjects - itemsPerView;
            
            // Sesuaikan currentIndex agar tidak melebihi maxIndex baru
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
            
            updateSliderPosition();
            updateButtonState();
        }
    });

    // Jalankan saat load
    updateButtonState();
</script>

    <section id="" class="bg-gradient-to-r from-alkasva-teal to-alkasva-purple py-6 md:py-8">
        <div class="container mx-auto px-4 flex flex-wrap justify-center gap-6 md:gap-12 text-sm font-medium text-white">
            <div class="flex items-center gap-2 hover:text-alkasva-blue transition">
                <i class="fa-solid fa-phone"></i> +62 (711) 346-3245
            </div>
            <div class="flex items-center gap-2 hover:text-alkasva-blue transition">
                <i class="fa-solid fa-envelope"></i> support@alkasva.com
            </div>
            <div class="flex items-center gap-2 hover:text-alkasva-blue transition">
                <i class="fa-brands fa-instagram"></i> alkasva_
            </div>
        </div>
    </section>

    <section id="about" class="py-20 px-4 bg-gradient-to-b from-white to-alkasva-purple/10">
        <div class="container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
                
                <div class="md:col-span-5 flex flex-col items-center">
                    <div class="w-full max-w-sm">
                        <div class="font-bold text-alkasva-blue text-xl mb-4 flex items-center justify-left gap-2">
                            <i class="fa-solid fa-location-dot "></i> Location
                        </div>
                        <div class="w-full bg-gradient-to-br from-alkasva-teal/20 to-alkasva-purple/20 rounded-lg overflow-hidden shadow-lg border-2 border-alkasva-teal/30">
                           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d483.88739813113824!2d104.74173007290464!3d-2.950026726308142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b742e26585001%3A0x760adbbec28b8345!2sJl.%20H.%20Sanusi%2C%20Kota%20Palembang%2C%20Sumatera%20Selatan!5e0!3m2!1sid!2sid!4v1766078536444!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    </div>

                <div class="md:col-span-7">
                    <h2 class="text-4xl font-bold bg-gradient-to-r from-alkasva-blue to-alkasva-purple bg-clip-text text-transparent md:text-left text-center mb-4 ">About Us</h2>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        CV. Alkasva adalah perusahaan yang bergerak di bidang perencanaan arsitektur, 
                        desain interior, dan pengawasan konstruksi di Kota Palembang. Perusahaan ini 
                        telah menangani berbagai proyek pemerintah dan swasta, dengan komitmen pada 
                        profesionalitas, ketepatan waktu, dan komunikasi yang transparan. Dengan dukungan 
                        tim yang kompeten dan penggunaan teknologi modern, CV. Alkasva terus berupaya 
                        menjadi penyedia layanan konsultansi konstruksi yang andal dan inovatif.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple py-4 text-center text-sm text-white">
        &copy; Cv.Alkasva <?= date('Y'); ?>. All rights reserved
    </footer>
    </footer>

     <!-- Modal untuk (Login/Register) -->

    <div id="authModal" class="fixed inset-0 z-[100] hidden">
        
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

        <div class="relative flex items-center justify-center min-h-screen px-4">
            
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-8 md:p-10 relative transform transition-all scale-95 opacity-0" id="modalContent">
                
                <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-800 transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <div id="loginView">
                    <h2 class="text-3xl font-bold text-center text-black tracking-widest mb-2 uppercase">Login</h2>
                    <div class="w-full h-px bg-black mx-auto mb-8"></div>

                    <form action="login.php" method="POST" class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-regular fa-envelope text-gray-500 text-lg"></i>
                                </div>
                                <input type="email" name="email" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="email@contoh.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-lock text-gray-500 text-lg"></i>
                                </div>
                                <input type="password" name="password" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="******">
                            </div>
                        </div>
                        <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Choose a Role</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-gear text-gray-500 text-lg"></i>
                            </div>
                            <select name="role" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition">
                                <option value="" disabled selected>Choose a Role</option>
                                <option value="admin">Admin</option>
                                <option value="klien">Client</option> 
                                <option value="tim_proyek">Project Tim</option> 
                            </select>
                        </div>
                    </div>

                        <div class="text-center pt-4">
                            <button type="submit" name="login" class="bg-alkasva-blue text-white font-bold py-2 px-12 rounded shadow hover:bg-alkasva-blue/80 transition duration-300 uppercase tracking-wide">
                                Login
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 text-center text-sm font-semibold text-gray-600">
                        don't have an account? 
                        <button onclick="switchMode('register')" class="text-black font-bold hover:underline">Register</button>
                    </div>
                </div>

                <div id="registerView" class="hidden">
                <h2 class="text-3xl font-bold text-center text-black tracking-widest mb-2 uppercase">Register</h2>
                <div class="w-full h-px bg-black mx-auto mb-8"></div>

                <form action="register.php" method="POST" class="space-y-5">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-user text-gray-500 text-lg"></i>
                            </div>
                            <input type="text" name="username" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="Nama Anda">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope text-gray-500 text-lg"></i>
                            </div>
                            <input type="email" name="email" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="email@contoh.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Handphone</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-phone text-gray-500 text-lg"></i>
                            </div>
                            <input type="number" name="no_hp" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="08123456789">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-500 text-lg"></i>
                            </div>
                            <input type="password" name="password" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="******">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ulangi Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-500 text-lg"></i>
                            </div>
                            <input type="password" name="confirm_password" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition" placeholder="******">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Choose a Role</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-gear text-gray-500 text-lg"></i>
                            </div>
                            <select name="role" required class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded focus:outline-none focus:border-alkasva-blue focus:ring-1 focus:ring-alkasva-blue transition">
                                <option value="" disabled selected>Choose a Role</option>
                                <option value="klien">Client</option> 
                                <option value="tim">Project Tim</option> 
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-center pt-4">
                        <button type="submit" name="register" class="bg-alkasva-blue text-white font-bold py-2 px-12 rounded shadow hover:bg-alkasva-blue/80 transition duration-300 uppercase tracking-wide cursor-pointer">
                            Register
                        </button>
                    </div>
                </form>
                <div class="mt-8 text-center text-sm font-semibold text-gray-600">
                    Sudah punya akun? 
                    <button type="button" onclick="switchMode('login')" class="text-black font-bold hover:underline cursor-pointer">Login</button>
                </div>
            </div>
            </div>

            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notificationToast" class="fixed top-6 right-6 z-[110] hidden">
        <div id="toastContent" class="flex items-center gap-3 px-6 py-4 rounded-lg shadow-lg text-white font-semibold transform transition-all duration-300">
            <i id="toastIcon" class="fa-solid text-xl"></i>
            <span id="toastMessage"></span>
        </div>
    </div>

    <!-- script login || register -->
    <script>
        const modal = document.getElementById('authModal');
        const modalContent = document.getElementById('modalContent');
        const loginView = document.getElementById('loginView');
        const registerView = document.getElementById('registerView');
        const notificationToast = document.getElementById('notificationToast');
        const toastContent = document.getElementById('toastContent');
        const toastIcon = document.getElementById('toastIcon');
        const toastMessage = document.getElementById('toastMessage');

        // Fungsi Tampilkan Notification
        function showNotification(message, type = 'success') {
            toastMessage.textContent = message;
            toastContent.classList.remove('bg-green-500', 'bg-red-500');
            
            if (type === 'success') {
                toastContent.classList.add('bg-green-500');
                toastIcon.classList.remove('fa-circle-xmark');
                toastIcon.classList.add('fa-circle-check');
            } else {
                toastContent.classList.add('bg-red-500');
                toastIcon.classList.remove('fa-circle-check');
                toastIcon.classList.add('fa-circle-xmark');
            }
            
            notificationToast.classList.remove('hidden');
            toastContent.classList.add('translate-y-0', 'opacity-100');
            
            setTimeout(() => {
                toastContent.classList.remove('translate-y-0', 'opacity-100');
                toastContent.classList.add('translate-y-2', 'opacity-0');
                setTimeout(() => {
                    notificationToast.classList.add('hidden');
                }, 300);
            }, 3000);
        }

        // Fungsi Buka Modal
        function openLoginModal() {
            modal.classList.remove('hidden');
            // Animasi Masuk
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        // Fungsi Tutup Modal
        function closeModal() {
            // Animasi Keluar
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                // Reset ke tampilan login saat ditutup
                switchMode('login'); 
            }, 300); // Sesuaikan dengan durasi transisi CSS
        }

        // Fungsi Ganti Mode (Login <-> Register)
        function switchMode(mode) {
            if (mode === 'register') {
                loginView.classList.add('hidden');
                registerView.classList.remove('hidden');
            } else {
                registerView.classList.add('hidden');
                loginView.classList.remove('hidden');
            }
        }

        // Tutup modal jika tombol ESC ditekan
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });

        // Cek URL untuk parameter success/error
        window.addEventListener('load', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            const errorMsg = urlParams.get('error');   // Tangkap pesan error dari PHP
            const status   = urlParams.get('status');  // Tangkap status sukses (misal: habis register)
            const login    = urlParams.get('login');   // (Opsional) jika ada login sukses

            // Skenario 1: Ada Error (Login Gagal / Register Gagal)
            if (errorMsg) {
                showNotification(errorMsg, 'failed');
                openLoginModal(); // Buka lagi modal login biar user bisa coba lagi langsung
            } 
            // Skenario 2: Register Berhasil
            else if (status === 'registered') {
                showNotification('Registrasi Berhasil! Silakan Login.', 'success');
                openLoginModal(); // Buka modal login
                switchMode('login'); // Pastikan di mode login
            }
            // Skenario 3: Logout Berhasil (Jika Anda arahkan logout ke index.php?status=logout)
            else if (status === 'logout') {
                showNotification('Anda telah berhasil logout.', 'success');
            }

            // Bersihkan URL agar bersih (menghapus ?error=... dsb)
            if (errorMsg || status || login) {
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });
    </script>

    <!-- modal tracking proyek -->
     <?php if ($show_track_modal): ?>
    <div id="trackingModal" class="fixed inset-0 z-[150] flex items-center justify-center px-4">
        
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeTrackingModal()"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-100 transition-all">
            
            <div class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple p-6 text-white flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold">Status Proyek</h3>
                    <p class="text-sm opacity-90">Hasil pelacakan sistem</p>
                </div>
                <button onclick="closeTrackingModal()" class="text-white/70 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <div class="p-8">
                <?php if ($track_error): ?>
                    <div class="text-center py-6">
                        <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Maaf!</h4>
                        <p class="text-gray-600"><?php echo $track_error; ?></p>
                        <button onclick="closeTrackingModal()" class="mt-6 px-6 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-bold text-gray-700 text-sm transition">Tutup</button>
                    </div>

                <?php elseif ($track_data): ?>
                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold">Kode Proyek</p>
                            <p class="text-xl font-mono font-bold text-alkasva-blue">
                                #PRJ-<?php echo str_pad($track_data['id_pengajuan'], 5, "0", STR_PAD_LEFT); ?>
                            </p>
                        </div>
                        <?php
                            // Tentukan warna badge berdasarkan status
                            $status = $track_data['status_pengajuan'];
                            $badgeColor = 'bg-gray-100 text-gray-600';
                            if($status == 'Pending') $badgeColor = 'bg-yellow-100 text-yellow-700';
                            if($status == 'Proses') $badgeColor = 'bg-blue-100 text-blue-700';
                            if($status == 'Disetujui') $badgeColor = 'bg-green-100 text-green-700';
                            if($status == 'Ditolak') $badgeColor = 'bg-red-100 text-red-700';
                        ?>
                        <span class="px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wide <?php echo $badgeColor; ?>">
                            <?php echo $status; ?>
                        </span>
                    </div>

                    <div class="space-y-3 mb-8">
                        <div class="flex gap-3">
                            <div class="w-6 text-center text-gray-400"><i class="fa-solid fa-user"></i></div>
                            <div class="text-sm font-medium text-gray-700">
                                <?php 
                                    // Sensor nama klien demi privasi publik (Misal: Budi -> B***)
                                    $nama = $track_data['nama_klien'];
                                    echo substr($nama, 0, 1) . str_repeat("*", strlen($nama)-1); 
                                ?>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-6 text-center text-gray-400"><i class="fa-solid fa-calendar-days"></i></div>
                            <div class="text-sm text-gray-600">
                                Tanggal Pengajuan: <span class="font-semibold"><?php echo date('d M Y', strtotime($track_data['tanggal_pengajuan'])); ?></span>
                            </div>
                        </div>
                        <?php if($track_data['tanggal_survei']): ?>
                        <div class="flex gap-3">
                            <div class="w-6 text-center text-alkasva-purple"><i class="fa-solid fa-calendar-check"></i></div>
                            <div class="text-sm text-gray-800 font-bold bg-purple-50 px-2 rounded">
                                Jadwal Survei: <?php echo date('d M Y', strtotime($track_data['tanggal_survei'])); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                        
                        <div class="relative pl-10 mb-6">
                            <div class="absolute left-2 -translate-x-1/2 w-4 h-4 bg-green-500 rounded-full border-2 border-white ring-2 ring-green-100"></div>
                            <h5 class="text-sm font-bold text-gray-800">Pengajuan Diterima</h5>
                            <p class="text-xs text-gray-500">Data telah masuk ke sistem.</p>
                        </div>

                        <?php 
                            $step2Active = ($status != 'Pending'); 
                            $step2Color = $step2Active ? 'bg-green-500' : 'bg-gray-300';
                        ?>
                        <div class="relative pl-10 mb-6">
                            <div class="absolute left-2 -translate-x-1/2 w-4 h-4 <?php echo $step2Color; ?> rounded-full border-2 border-white"></div>
                            <h5 class="text-sm font-bold <?php echo $step2Active ? 'text-gray-800' : 'text-gray-400'; ?>">Verifikasi & Survei</h5>
                            <p class="text-xs text-gray-500">
                                <?php echo ($status == 'Pending') ? 'Menunggu antrian...' : 'Sudah dijadwalkan/dilakukan.'; ?>
                            </p>
                        </div>

                        <?php 
                            $step3Active = ($status == 'Proses' || $status == 'Disetujui');
                            $step3Color = $step3Active ? 'bg-blue-500' : 'bg-gray-300';
                        ?>
                        <div class="relative pl-10">
                            <div class="absolute left-2 -translate-x-1/2 w-4 h-4 <?php echo $step3Color; ?> rounded-full border-2 border-white"></div>
                            <h5 class="text-sm font-bold <?php echo $step3Active ? 'text-gray-800' : 'text-gray-400'; ?>">Proses Pengerjaan</h5>
                            <p class="text-xs text-gray-500">
                                <?php echo ($status == 'Proses') ? 'Sedang dikerjakan.' : 'Tahap selanjutnya.'; ?>
                            </p>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function closeTrackingModal() {
            const modal = document.getElementById('trackingModal');
            modal.style.display = 'none';
            // Hapus parameter GET dari URL agar tidak muncul lagi saat refresh
            window.history.replaceState({}, document.title, window.location.pathname);
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
    <?php endif; ?>

    <button onclick="toggleChat()" class="fixed bottom-6 right-6 z-[200] bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition duration-300 animate-bounce-slow cursor-pointer">
        <i class="fa-solid fa-robot text-2xl"></i>
    </button>

    <div id="chatWidget" class="fixed bottom-24 right-6 z-[200] w-80 md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 hidden flex flex-col overflow-hidden transition-all transform origin-bottom-right scale-95 opacity-0" style="max-height: calc(100vh - 200px); top: 120px;">
        <div class="bg-gradient-to-r from-alkasva-blue to-alkasva-purple p-4 flex justify-between items-center text-white rounded-t-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm"><i class="fa-solid fa-headset"></i></div>
                <div>
                    <h4 class="font-bold text-sm">CS Alkasva (AI)</h4>
                    <p class="text-[10px] opacity-90 flex items-center gap-1"><span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> Online</p>
                </div>
            </div>
            <button onclick="toggleChat()" class="text-white/80 hover:text-white cursor-pointer"><i class="fa-solid fa-chevron-down"></i></button>
        </div>
        
        <div id="chatMessages" class="flex-1 min-h-80 overflow-y-auto p-4 space-y-4 bg-gray-50 text-sm">
            <div class="flex gap-2">
                <div class="w-8 h-8 bg-alkasva-blue rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs"><i class="fa-solid fa-robot"></i></div>
                <div class="bg-white p-3 rounded-r-xl rounded-bl-xl shadow-sm text-gray-700 border border-gray-100">Halo! 👋 Saya AlkaBot. Ada yang bisa saya bantu terkait layanan kami?</div>
            </div>
        </div>

        <div class="p-3 bg-white border-t border-gray-100 rounded-b-2xl">
            <form id="chatForm" onsubmit="sendMessage(event)" class="flex gap-2">
                <input type="text" id="userChatInput" class="flex-1 bg-gray-100 border-0 rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-alkasva-purple focus:outline-none" placeholder="Ketik pesan..." required>
                <button type="submit" class="w-10 h-10 bg-alkasva-blue text-white rounded-full flex items-center justify-center hover:bg-blue-900 transition shadow-md cursor-pointer"><i class="fa-solid fa-paper-plane text-xs"></i></button>
            </form>
        </div>
    </div>

<script>
        const chatWidget = document.getElementById('chatWidget');
        const chatMessages = document.getElementById('chatMessages');
        const userChatInput = document.getElementById('userChatInput');

        // Fungsi Buka/Tutup
        function toggleChat() {
            if (chatWidget.classList.contains('hidden')) {
                chatWidget.classList.remove('hidden');
                setTimeout(() => { chatWidget.classList.remove('scale-95', 'opacity-0'); chatWidget.classList.add('scale-100', 'opacity-100'); }, 10);
            } else {
                chatWidget.classList.remove('scale-100', 'opacity-100'); chatWidget.classList.add('scale-95', 'opacity-0');
                setTimeout(() => { chatWidget.classList.add('hidden'); }, 300);
            }
        }

        // Fungsi Kirim Pesan ke Python
        async function sendMessage(e) {
            e.preventDefault();
            const message = userChatInput.value.trim();
            if (!message) return;

            // Tampilkan Pesan User
            addMessage('user', message);
            userChatInput.value = '';
            
            // Tampilkan Loading
            const loadingId = addLoading();

            try {
                // FETCH ke Server Python
                const response = await fetch('http://127.0.0.1:5000/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: message })
                });
                const data = await response.json();
                
                // Hapus Loading & Tampilkan Jawaban Bot
                removeMessage(loadingId);
                addMessage('bot', data.reply);
            } catch (error) {
                removeMessage(loadingId);
                addMessage('bot', 'Maaf, server AI sedang offline... Silakan coba lagi nanti.');
            }
        }

        // --- BAGIAN INI YANG DIPERBAIKI UNTUK KERAPIAN TEKS ---
        function formatText(text) {
            return text
                // 1. Ubah simbol **teks** menjadi <b>teks</b> (Bold)
                .replace(/\*\*(.*?)\*\*/g, '<b>$1</b>')
                // 2. Ubah simbol * di awal baris menjadi bullet point (•)
                .replace(/^\* /gm, '• ')
                // 3. Ubah Enter (\n) menjadi <br> agar turun baris
                .replace(/\n/g, '<br>');
        }

        function addMessage(sender, text) {
            const div = document.createElement('div');
            const isUser = sender === 'user';
            
            // Panggil fungsi formatText agar tulisan rapi
            const cleanText = formatText(text);

            div.className = isUser ? 'flex justify-end' : 'flex gap-2';
            
            // Perhatikan penggunaan 'cleanText' di bawah ini
            div.innerHTML = isUser ? 
                `<div class="bg-gradient-to-r from-alkasva-purple to-alkasva-blue text-white p-3 rounded-l-xl rounded-tr-xl shadow-md max-w-[85%] text-left leading-relaxed">
                    ${cleanText}
                </div>` : 
                `<div class="w-8 h-8 bg-alkasva-blue rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="bg-white p-3 rounded-r-xl rounded-bl-xl shadow-sm text-gray-700 border border-gray-100 max-w-[85%] text-left leading-relaxed">
                    ${cleanText}
                </div>`;
                
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Helper: Animasi Loading
        function addLoading() {
            const id = 'loading-' + Date.now();
            const div = document.createElement('div'); div.id = id; div.className = 'flex gap-2';
            div.innerHTML = `<div class="w-8 h-8 bg-alkasva-blue rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs"><i class="fa-solid fa-robot"></i></div><div class="bg-white p-3 rounded-r-xl rounded-bl-xl shadow-sm text-gray-500 border border-gray-100"><i class="fa-solid fa-ellipsis fa-fade"></i></div>`;
            chatMessages.appendChild(div); chatMessages.scrollTop = chatMessages.scrollHeight;
            return id;
        }
        function removeMessage(id) { const el = document.getElementById(id); if (el) el.remove(); }
    </script>

</body>
</html>