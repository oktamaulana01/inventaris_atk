<?php
session_start();
// Lindungi halaman, hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../config.php';

// Ambil ID admin yang sedang login dari session
$id_admin_login = $_SESSION['user_id'];
// Query untuk mengambil data admin yang sedang login
$query_admin = "SELECT 
                  u.username, u.nama_lengkap,
                  p.divisi, p.email, p.no_hp, p.alamat, p.foto 
                FROM 
                  users AS u
                LEFT JOIN 
                  pegawai AS p ON u.id_user = p.id_pegawai
                WHERE 
                  u.id_user = $id_admin_login";

$result = mysqli_query($koneksi, $query_admin);
$admin_data = mysqli_fetch_assoc($result);

$pesan = '';

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $divisi = isset($_POST['divisi']) ? mysqli_real_escape_string($koneksi, $_POST['divisi']) : '';
    $no_hp = isset($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($koneksi, $_POST['email']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($koneksi, $_POST['alamat']) : '';
    
    $nama_foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/";
        $nama_file_asli = basename($_FILES["foto"]["name"]);
        $nama_unik = uniqid() . '-' . $nama_file_asli;
        $target_file = $target_dir . $nama_unik;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $nama_foto = $nama_unik;
        }
    }

    if (!empty($nama_lengkap) && !empty($username) && !empty($password) && !empty($role)) {
        $q_cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($q_cek_user) == 0) {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $query_user = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama_lengkap', '$username', '$password_hashed', '$role')";

            if (mysqli_query($koneksi, $query_user)) {
                $id_user_baru = mysqli_insert_id($koneksi);
                
                // --- KONDISI DIPERBARUI ---
                // Simpan detail profil jika rolenya admin ATAU pegawai
                if ($role == 'pegawai' || $role == 'admin') {
                    $query_pegawai = "INSERT INTO pegawai (id_pegawai, nama_pegawai, divisi, no_hp, email, alamat, foto) 
                                      VALUES ($id_user_baru, '$nama_lengkap', '$divisi', '$no_hp', '$email', '$alamat', '$nama_foto')";
                    mysqli_query($koneksi, $query_pegawai);
                }
                $pesan = "✅ Pengguna baru berhasil ditambahkan!";
            } else {
                $pesan = "❌ Terjadi kesalahan: " . mysqli_error($koneksi);
            }
        } else {
            $pesan = "⚠️ Username '{$username}' sudah digunakan.";
        }
    } else {
        $pesan = "⚠️ Field dengan tanda bintang (*) wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen flex flex-col">
            <div class="p-6 flex items-center space-x-4">
                <div class="bg-blue-600 p-2 rounded-lg"><i class="fas fa-box-archive fa-lg text-white"></i></div>
                <div>
                    <h1 class="text-lg font-bold text-gray-800">Inventaris ATK</h1>
                    <p class="text-sm text-gray-500">Management System</p>
                </div>
            </div>
            <div class="px-6 py-4">
                <a href="profil_admin.php" class="block bg-gradient-to-br from-blue-50 to-indigo-100 p-4 rounded-lg hover:shadow-lg transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
                            <?php if (!empty($admin_data['foto'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($admin_data['foto']); ?>" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                            <?php else: ?>
                                <i class="fas fa-user-shield text-2xl text-gray-500"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></p>
                            <p class="text-sm text-gray-500 capitalize"><?php echo htmlspecialchars($_SESSION['role']); ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <nav class="mt-2 flex-grow">
                <a href="dashboard.php" class="flex items-center space-x-3 py-3 px-6  text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i><span class="font-semibold">Dashboard</span>
                </a>
                <a href="manajemen_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-boxes-stacked w-6 text-center"></i><span class="font-semibold">Manajemen Barang</span>
                </a>
                <a href="daftar_pengguna.php" class="flex items-center space-x-3 py-3 px-6 text-white bg-blue-600 rounded-r-full transition">
                    <i class="fas fa-users w-6 text-center"></i><span class="font-semibold">Daftar Pengguna</span>
                </a>
                <a href="permintaan_barang.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-file-alt w-6 text-center"></i><span class="font-semibold">Permintaan Barang</span>
                </a>
                <a href="laporan.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-chart-line w-6 text-center"></i><span class="font-semibold">Laporan</span>
                </a>
                 <a href="profil_admin.php" class="flex items-center space-x-3 py-3 px-6 text-gray-600 hover:bg-gray-100 transition">
                    <i class="fas fa-user-cog w-6 text-center"></i><span class="font-semibold">Profil Saya</span>
                </a>
            </nav>
            <div class="p-6">
                <a href="../logout.php" class="flex items-center justify-center space-x-3 py-3 px-6 text-red-500 border border-red-200 rounded-lg hover:bg-red-500 hover:text-white transition">
                    <i class="fas fa-sign-out-alt"></i><span class="font-semibold">Logout</span>
                </a>
            </div>
            </aside>

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Tambah Pengguna Baru</h1>
                <p class="text-gray-600">Daftarkan admin atau pegawai baru ke dalam sistem.</p>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">
                <?php if (!empty($pesan)) : ?>
                    <div class="mb-4 p-4 rounded <?php echo (strpos($pesan, 'berhasil') !== false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $pesan; ?>
                    </div>
                <?php endif; ?>

                <form action="tambah_user.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="nama_lengkap" class="block text-gray-700 font-bold mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label for="username" class="block text-gray-700 font-bold mb-2">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-bold mb-2">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-6">
                        <label for="role" class="block text-gray-700 font-bold mb-2">Role <span class="text-red-500">*</span></label>
                        <select id="role" name="role" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="pegawai">Pegawai</option>
                        </select>
                    </div>

                    <div id="profil-details" class="space-y-4 border-t pt-6 mt-6" style="display:none;">
                        <h3 class="text-lg font-semibold text-gray-800">Detail Profil Pengguna</h3>
                        <div>
                            <label for="divisi" class="block text-gray-700 font-bold mb-2">Divisi / Bagian <span class="text-red-500">*</span></label>
                            <input type="text" id="divisi" name="divisi" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="no_hp" class="block text-gray-700 font-bold mb-2">No HP</label>
                            <input type="tel" name="no_hp" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                            <input type="email" name="email" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat</label>
                            <textarea name="alamat" rows="3" class="shadow border rounded w-full py-2 px-3 text-gray-700"></textarea>
                        </div>
                        <div>
                            <label for="foto" class="block text-gray-700 font-bold mb-2">Foto Profil</label>
                            <input type="file" name="foto" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Pengguna</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const roleSelect = document.getElementById('role');
        const profilDetails = document.getElementById('profil-details');
        const divisiInput = document.getElementById('divisi');

        roleSelect.addEventListener('change', function() {
            // --- KONDISI DIPERBARUI ---
            // Tampilkan form detail jika role yang dipilih BUKAN kosong
            if (this.value === 'pegawai' || this.value === 'admin') {
                profilDetails.style.display = 'block';
                divisiInput.required = true;
            } else {
                profilDetails.style.display = 'none';
                divisiInput.required = false;
            }
        });
    </script>
</body>
</html>