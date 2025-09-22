<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pegawai') {
    header("Location: ../login.php"); // Arahkan ke login.php
    exit();
}

require_once '../config.php';

// Ambil ID pegawai yang sedang login dari session
$id_pegawai_login = $_SESSION['user_id'];

// Query untuk mengambil semua detail data pegawai dengan JOIN
$query = "SELECT 
            u.username,
            p.nama_pegawai,
            p.divisi,
            p.no_hp,
            p.email,
            p.alamat,
            p.foto
          FROM 
            pegawai AS p
          JOIN 
            users AS u ON p.id_pegawai = u.id_user
          WHERE 
            p.id_pegawai = $id_pegawai_login";

$result = mysqli_query($koneksi, $query);
$pegawai = mysqli_fetch_assoc($result);

// Jika data pegawai tidak ditemukan (meskipun seharusnya tidak terjadi jika login berhasil)
if (!$pegawai) {
    die("Data pegawai tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Sistem Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen flex flex-col">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Menu Pegawai</p>
            </div>
            <nav class="mt-6 flex-grow">
                <a href="dashboard_pegawai.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="profil_pegawai.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">
                    <i class="fas fa-user mr-2"></i>Profil Saya
                </a>
                <a href="buat_permintaan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    <i class="fas fa-edit mr-2"></i>Buat Permintaan
                </a>
            </nav>
            <div class="p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </div>
        </aside>

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Profil Saya</h1>
                <p class="text-gray-600">Berikut adalah detail data diri Anda yang terdaftar di sistem.</p>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                    <div class="w-40 h-40 rounded-full bg-gray-200 flex-shrink-0">
                        <?php if (!empty($pegawai['foto'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($pegawai['foto']); ?>" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="fas fa-user fa-4x"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="w-full">
                        <h2 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($pegawai['nama_pegawai']); ?></h2>
                        <p class="text-lg text-gray-500 mb-6"><?php echo htmlspecialchars($pegawai['divisi']); ?></p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                            <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">Username</span>
                                <p class="text-gray-800"><?php echo htmlspecialchars($pegawai['username']); ?></p>
                            </div>
                             <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">Email</span>
                                <p class="text-gray-800"><?php echo !empty($pegawai['email']) ? htmlspecialchars($pegawai['email']) : '-'; ?></p>
                            </div>
                             <div class="border-b py-2">
                                <span class="text-sm font-semibold text-gray-500">No. HP</span>
                                <p class="text-gray-800"><?php echo !empty($pegawai['no_hp']) ? htmlspecialchars($pegawai['no_hp']) : '-'; ?></p>
                            </div>
                             <div class="border-b py-2 md:col-span-2">
                                <span class="text-sm font-semibold text-gray-500">Alamat</span>
                                <p class="text-gray-800"><?php echo !empty($pegawai['alamat']) ? nl2br(htmlspecialchars($pegawai['alamat'])) : '-'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>