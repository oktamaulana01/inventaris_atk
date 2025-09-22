<?php
// Panggil file koneksi untuk mengambil data statistik
require_once 'config.php';

// Ambil data untuk kartu informasi (data ini bersifat publik dan ringkas)
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_barang) AS total FROM barang"))['total'] ?? 0;
$total_pengguna = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_user) AS total FROM users"))['total'] ?? 0;
$total_permintaan_disetujui = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id_permintaan) AS total FROM permintaan WHERE status = 'Disetujui'"))['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris ATK - DKP3 Kota Banjarbaru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <style>
        .govt-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .header-logo {
            height: 60px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="govt-gradient text-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="uploads/logo.jpeg" alt="Logo DKP3" class="header-logo rounded-full border-2 border-white">
                <div>
                    <h1 class="text-xl font-bold">DKP3 Kota Banjarbaru</h1>
                    <p class="text-sm opacity-90">Sistem Inventaris Alat Tulis Kantor</p>
                </div>
            </div>
            <nav class="hidden md:block">
                <ul class="flex space-x-6">
                    <li><a href="login.php" class="hover:text-blue-200">Login</a></li>
                </ul>
            </nav>
            <button class="md:hidden">
                <i data-feather="menu"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="govt-gradient text-white py-16">
        <div class="container mx-auto px-4 text-center" data-aos="fade-up">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Sistem Inventaris ATK</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">
                Sistem terintegrasi untuk pengelolaan alat tulis kantor Dinas Ketahanan Pangan, Pertanian dan Perikanan Kota Banjarbaru
            </p>
            <div class="flex justify-center space-x-4">
                <a href="login.php" class="bg-white text-blue-800 px-6 py-2 rounded-lg font-medium hover:bg-blue-100 transition">
                    Masuk Sistem
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12 text-gray-800">Fitur Unggulan Sistem</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm card-hover" data-aos="fade-up">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <i data-feather="clipboard" class="text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Pencatatan Terpusat</h3>
                    <p class="text-gray-600">
                        Sistem pencatatan terpusat untuk semua alat tulis kantor di seluruh unit kerja DKP3.
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm card-hover" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <i data-feather="bar-chart-2" class="text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Laporan Real-time</h3>
                    <p class="text-gray-600">
                        Pembuatan laporan stok dan pemakaian secara real-time untuk pengambilan keputusan.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-sm card-hover" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <i data-feather="shield" class="text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Keamanan Data</h3>
                    <p class="text-gray-600">
                        Sistem keamanan berlapis untuk menjamin kerahasiaan data inventaris pemerintah.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">DKP3 Banjarbaru</h3>
                    <p class="text-gray-400">
                        Jl. KH Agus Salim, Loktabat Utara, Kec. Banjarbaru Utara, Kota Banjar Baru, Kalimantan Selatan 70711
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center space-x-2">
                            <i data-feather="phone" class="w-4 h-4"></i>
                            <span>(0511) 4781050</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i data-feather="mail" class="w-4 h-4"></i>
                            <span>dkp3@banjarbarukota.go.id</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Sosial Media</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-gray-700 p-2 rounded-full hover:bg-blue-600">
                            <i data-feather="facebook" class="w-4 h-4"></i>
                        </a>
                        <a href="#" class="bg-gray-700 p-2 rounded-full hover:bg-blue-400">
                            <i data-feather="twitter" class="w-4 h-4"></i>
                        </a>
                        <a href="#" class="bg-gray-700 p-2 rounded-full hover:bg-red-600">
                            <i data-feather="youtube" class="w-4 h-4"></i>
                        </a>
                        <a href="https://www.instagram.com/dkp3kotabanjarbaru/" class="bg-gray-700 p-2 rounded-full hover:bg-pink-500">
                            <i data-feather="instagram" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2025 Dinas Ketahanan Pangan, Pertanian dan Perikanan Kota Banjarbaru. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        AOS.init({
            duration: 700,
            once: true
        });
        feather.replace();
    </script>
</body>
</html>
