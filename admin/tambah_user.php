<?php
session_start();
// Lindungi halaman, hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

require_once '../config.php';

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
    
    // --- LOGIKA UPLOAD FOTO ---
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
    // --- BATAS LOGIKA UPLOAD FOTO ---

    if (!empty($nama_lengkap) && !empty($username) && !empty($password) && !empty($role)) {
        $q_cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($q_cek_user) == 0) {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $query_user = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama_lengkap', '$username', '$password_hashed', '$role')";

            if (mysqli_query($koneksi, $query_user)) {
                if ($role == 'pegawai') {
                    $id_user_baru = mysqli_insert_id($koneksi);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna Baru - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen flex flex-col">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
            <nav class="mt-6 flex-grow">
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Dashboard
                </a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Manajemen Barang
                </a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">
                    Daftar Pengguna
                </a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Permintaan Barang
                </a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">
                    Laporan
                </a>
            </nav>
            <div class="p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">
                    Logout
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
                        <input type="text" name="nama_lengkap" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label for="username" class="block text-gray-700 font-bold mb-2">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-bold mb-2">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-6">
                        <label for="role" class="block text-gray-700 font-bold mb-2">Role <span class="text-red-500">*</span></label>
                        <select id="role" name="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="pegawai">Pegawai</option>
                        </select>
                    </div>

                    <div id="pegawai-details" class="space-y-4 border-t pt-6 mt-6" style="display:none;">
                        <h3 class="text-lg font-semibold text-gray-800">Detail Profil Pegawai</h3>
                        <div>
                            <label for="divisi" class="block text-gray-700 font-bold mb-2">Divisi <span class="text-red-500">*</span></label>
                            <input type="text" id="divisi" name="divisi" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="no_hp" class="block text-gray-700 font-bold mb-2">No HP</label>
                            <input type="tel" name="no_hp" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                            <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat</label>
                            <textarea name="alamat" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                        </div>
                        <div>
                            <label for="foto" class="block text-gray-700 font-bold mb-2">Foto Profil</label>
                            <input type="file" name="foto" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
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
        const pegawaiDetails = document.getElementById('pegawai-details');
        const divisiInput = document.getElementById('divisi');

        roleSelect.addEventListener('change', function() {
            if (this.value === 'pegawai') {
                pegawaiDetails.style.display = 'block';
                divisiInput.required = true;
            } else {
                pegawaiDetails.style.display = 'none';
                divisiInput.required = false;
            }
        });
    </script>

</body>
</html>