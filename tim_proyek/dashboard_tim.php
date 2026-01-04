<?php
session_start();

// Cek Login & Role (Pastikan user adalah Tim Proyek)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'tim' && $_SESSION['role'] !== 'tim_proyek')) {
    header("Location: ../index.php");
    exit;
}

$nama_tim = $_SESSION['name'] ?? 'Anggota Tim';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Tim Proyek - CV. Alkasva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        alkasva: {
                            blue: '#1a237e',
                            purple: '#7c3aed',
                            teal: '#14b8a6',
                            light: '#e8eaf6'
                        }
                    },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        
        .nav-link.active {
            background: linear-gradient(to right, #1a237e, #7c3aed);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(124, 58, 237, 0.4);
        }
        .nav-link:not(.active):hover {
            background-color: #f3f4f6;
            color: #1a237e;
        }

        /* Custom File Input */
        .file-upload-box {
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
        }
        .file-upload-box:hover {
            border-color: #7c3aed;
            background-color: #f5f3ff;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-white shadow-xl z-20 hidden md:flex flex-col justify-between">
            <div>
                <div class="h-20 flex items-center justify-center border-b border-gray-100">
                    <a href="#" class="text-3xl font-bold text-alkasva-blue flex items-center gap-2 cursor-default">
                        <img src="../img/logo.png" alt="Alkasva Logo" class="h-10 w-auto">
                        <span class="text-lg hidden md:block">Alkasva</span>
                    </a>
                </div>
                
                <div class="px-6 mt-6 mb-2">
                    <span class="inline-block bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                        Panel Tim Proyek
                    </span>
                </div>

                <nav class="mt-2 px-4 space-y-2">
                    <a href="dashboard_tim.php" class="nav-link active items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-house w-6"></i> Dashboard
                    </a>
                    <a href="input_data_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium transition-colors">
                        <i class="fa-solid fa-pen-to-square w-6"></i> Input Data
                    </a>
                    <a href="laporan_tim.php" class="nav-link flex items-center px-4 py-3 rounded-xl font-medium text-gray-600 transition-colors">
                        <i class="fa-solid fa-file-contract w-6"></i> Laporan
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <a href="../logout.php" class="flex items-center justify-center w-full py-2.5 bg-red-50 text-red-600 font-semibold rounded-xl hover:bg-red-100 transition duration-300">
                    <i class="fa-solid fa-sign-out-alt mr-2"></i> Log Out
                </a>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto relative bg-gray-50">
            
            <header class="bg-white shadow-sm sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
                <button class="md:hidden text-alkasva-blue text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Input Data Proyek</h2>
                    <p class="text-sm text-gray-500">Kelola Desain, RAB, dan Progress Mingguan</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($nama_tim); ?></p>
                        <p class="text-xs text-purple-600 font-medium">Tim Teknis</p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-alkasva-blue to-alkasva-purple text-white rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                        <i class="fa-solid fa-helmet-safety"></i>
                    </div>
                </div>
            </header>

            

                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function switchTab(tabName) {
            const btnDesain = document.getElementById('btn-desain');
            const btnProgress = document.getElementById('btn-progress');
            const tabDesain = document.getElementById('tab-desain');
            const tabProgress = document.getElementById('tab-progress');

            // Style Classes
            const activeClass = "bg-gradient-to-r from-alkasva-blue to-alkasva-purple text-white shadow-md";
            const inactiveClass = "text-gray-500 hover:bg-gray-50 hover:text-alkasva-blue";

            if(tabName === 'desain') {
                btnDesain.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + activeClass;
                btnProgress.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + inactiveClass;
                tabDesain.classList.remove('hidden');
                tabProgress.classList.add('hidden');
            } else {
                btnDesain.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + inactiveClass;
                btnProgress.className = "px-6 py-2.5 rounded-lg font-bold text-sm transition-all " + activeClass;
                tabDesain.classList.add('hidden');
                tabProgress.classList.remove('hidden');
            }
        }

        function updateFileName(input, labelId) {
            const label = document.getElementById(labelId);
            if (input.files && input.files.length > 0) {
                // Ganti isi label dengan nama file dan icon sukses
                label.innerHTML = `
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-2 text-xl animate-bounce">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <span class="text-sm font-bold text-gray-800">${input.files[0].name}</span>
                    <span class="text-xs text-green-600 mt-1">Siap diupload</span>
                `;
                label.classList.add('border-green-400', 'bg-green-50');
            }
        }
    </script>
</body>
</html>