<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config.php';

$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $model_barang = mysqli_real_escape_string($koneksi, $_POST['model_barang']);
    $stok = (int)$_POST['stok'];
    $stok_minimal = (int)$_POST['stok_minimal'];
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    
    // --- LOGIKA UPLOAD GAMBAR BARANG ---
    $nama_gambar = '';
    if (isset($_FILES['gambar_barang']) && $_FILES['gambar_barang']['error'] == 0) {
        $target_dir = "../uploads/"; // Arahkan ke folder uploads di root
        $nama_file_asli = basename($_FILES["gambar_barang"]["name"]);
        $nama_unik = "brg-" . uniqid() . '-' . $nama_file_asli;
        $target_file = $target_dir . $nama_unik;

        if (move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_file)) {
            $nama_gambar = $nama_unik;
        }
    }
    // --- BATAS LOGIKA UPLOAD GAMBAR ---

    if (!empty($nama_barang) && !empty($satuan)) {
        // Query INSERT diperbarui dengan kolom baru
        $query = "INSERT INTO barang (nama_barang, model_barang, stok, stok_minimal, satuan, gambar_barang) 
                  VALUES ('$nama_barang', '$model_barang', $stok, $stok_minimal, '$satuan', '$nama_gambar')";

        if (mysqli_query($koneksi, $query)) {
            $id_barang_baru = mysqli_insert_id($koneksi);
            if ($stok > 0) {
                $keterangan_log = "Stok awal";
                mysqli_query($koneksi, "INSERT INTO log_stok (id_barang, jumlah, tipe, keterangan) VALUES ($id_barang_baru, $stok, 'Masuk', '$keterangan_log')");
            }
            $pesan = "✅ Barang baru berhasil ditambahkan!";
        } else {
            $pesan = "❌ Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    } else {
        $pesan = "⚠️ Nama barang dan satuan tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang Baru - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script> 
</head>
<body class="bg-gray-100">

    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block py-2.5 px-4 rounded hover:bg-gray-200">Dashboard</a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded bg-blue-500 text-white">Manajemen Barang</a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Daftar Pengguna</a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Permintaan Barang</a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Laporan</a>  
                </nav>
        </aside>

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Tambah Barang Baru</h1>
                <p class="text-gray-600">Isi formulir di bawah ini untuk menambahkan item baru ke dalam inventaris.</p>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">
                <?php if (!empty($pesan)): ?>
                    <div class="mb-4 p-4 rounded <?php echo (strpos($pesan, 'berhasil') !== false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $pesan; ?>
                    </div>
                <?php endif; ?>

                <form action="tambah_barang.php" method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="nama_barang" class="block text-gray-700 font-bold mb-2">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                            <label for="model_barang" class="block text-gray-700 font-bold mb-2">Model/Tipe Barang</label>
                            <input type="text" id="model_barang" name="model_barang" class="shadow border rounded w-full py-2 px-3 text-gray-700" placeholder="Contoh: Laserjet Pro M404dn">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="stok" class="block text-gray-700 font-bold mb-2">Jumlah Stok</label>
                            <input type="number" id="stok" name="stok" value="0" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                        <div>
                             <label for="stok_minimal" class="block text-gray-700 font-bold mb-2">Stok Minimal</label>
                            <input type="number" id="stok_minimal" name="stok_minimal" value="10" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                         <div>
                            <label for="satuan" class="block text-gray-700 font-bold mb-2">Satuan</label>
                            <input type="text" id="satuan" name="satuan" placeholder="Contoh: Pcs, Rim, Box" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label for="gambar_barang" class="block text-gray-700 font-bold mb-2">Gambar Barang (Opsional)</label>
                        <input type="file" id="gambar_barang" name="gambar_barang" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    
                    <div class="flex items-center justify-end mt-6">
                        <a href="manajemen_barang.php" class="text-gray-600 hover:text-gray-800 mr-4">&larr; Kembali</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>