<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$pesan = '';
$barang = null;

if (!isset($_GET['id'])) {
    header("Location: manajemen_barang.php");
    exit();
}
$id_barang = (int)$_GET['id'];

// --- PROSES UPDATE DATA (SAAT FORM DISUBMIT) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $model_barang = mysqli_real_escape_string($koneksi, $_POST['model_barang']);
    $stok = (int)$_POST['stok'];
    $stok_minimal = (int)$_POST['stok_minimal'];
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $gambar_lama = $_POST['gambar_lama']; // Ambil nama gambar lama dari hidden input

    $nama_gambar_baru = $gambar_lama; // Defaultnya pakai nama gambar lama

    // --- LOGIKA UPLOAD GAMBAR BARU JIKA ADA ---
    if (isset($_FILES['gambar_barang']) && $_FILES['gambar_barang']['error'] == 0) {
        $target_dir = "../uploads/";
        $nama_file_asli = basename($_FILES["gambar_barang"]["name"]);
        $nama_unik = "brg-" . uniqid() . '-' . $nama_file_asli;
        $target_file = $target_dir . $nama_unik;

        if (move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_file)) {
            $nama_gambar_baru = $nama_unik; // Gunakan nama gambar baru
            // Hapus gambar lama jika ada dan berbeda dari yang baru
            if ($gambar_lama && file_exists($target_dir . $gambar_lama)) {
                unlink($target_dir . $gambar_lama);
            }
        }
    }

    if (!empty($nama_barang) && !empty($satuan)) {
        // Query UPDATE diperbarui dengan kolom baru
        $query = "UPDATE barang SET 
                    nama_barang = '$nama_barang', 
                    model_barang = '$model_barang',
                    stok = $stok, 
                    stok_minimal = $stok_minimal, 
                    satuan = '$satuan',
                    gambar_barang = '$nama_gambar_baru'
                  WHERE id_barang = $id_barang";

        if (mysqli_query($koneksi, $query)) {
            $pesan = "✅ Data barang berhasil diperbarui!";
        } else {
            $pesan = "❌ Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    } else {
        $pesan = "⚠️ Nama barang dan satuan tidak boleh kosong!";
    }
}

// Ambil data barang terbaru untuk ditampilkan di form
$query_select = "SELECT * FROM barang WHERE id_barang = $id_barang";
$result = mysqli_query($koneksi, $query_select);
if (mysqli_num_rows($result) > 0) {
    $barang = mysqli_fetch_assoc($result);
} else {
    header("Location: manajemen_barang.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Inventaris ATK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-white shadow-md h-screen">
            <div class="p-6">
                <h1 class="text-xl font-bold">Inventaris ATK</h1>
                <p class="text-sm text-gray-500">Management System</p>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Dashboard</a>
                <a href="manajemen_barang.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-500 text-white">Manajemen Barang</a>
                <a href="daftar_pengguna.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Daftar Pengguna</a>
                <a href="permintaan_barang.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Permintaan Barang</a>
                <a href="laporan.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Laporan</a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                 <a href="../logout.php" class="text-red-500 hover:text-red-700">Logout</a>
            </div>
            </aside>

        <main class="flex-1 p-10 h-screen overflow-y-auto">
            <header class="mb-8">
                <h1 class="text-2xl font-bold">Edit Barang</h1>
                <p class="text-gray-600">Perbarui detail barang inventaris di bawah ini.</p>
            </header>

            <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl">
                <?php if (!empty($pesan)) : ?>
                    <div class="mb-4 p-4 rounded bg-green-100 text-green-800"><?php echo $pesan; ?></div>
                <?php endif; ?>

                <form action="edit_barang.php?id=<?php echo $id_barang; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($barang['gambar_barang']); ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="nama_barang" class="block text-gray-700 font-bold mb-2">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="shadow border rounded w-full py-2 px-3" value="<?php echo htmlspecialchars($barang['nama_barang']); ?>" required>
                        </div>
                        <div>
                            <label for="model_barang" class="block text-gray-700 font-bold mb-2">Model/Tipe Barang</label>
                            <input type="text" id="model_barang" name="model_barang" class="shadow border rounded w-full py-2 px-3" value="<?php echo htmlspecialchars($barang['model_barang']); ?>" placeholder="Contoh: Laserjet Pro M404dn">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="stok" class="block text-gray-700 font-bold mb-2">Jumlah Stok</label>
                            <input type="number" id="stok" name="stok" class="shadow border rounded w-full py-2 px-3" value="<?php echo $barang['stok']; ?>" required>
                        </div>
                        <div>
                             <label for="stok_minimal" class="block text-gray-700 font-bold mb-2">Stok Minimal</label>
                            <input type="number" id="stok_minimal" name="stok_minimal" class="shadow border rounded w-full py-2 px-3" value="<?php echo $barang['stok_minimal']; ?>" required>
                        </div>
                         <div>
                            <label for="satuan" class="block text-gray-700 font-bold mb-2">Satuan</label>
                            <input type="text" id="satuan" name="satuan" class="shadow border rounded w-full py-2 px-3" value="<?php echo htmlspecialchars($barang['satuan']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Gambar Barang</label>
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 bg-gray-200 rounded-md flex items-center justify-center">
                                <?php if (!empty($barang['gambar_barang'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($barang['gambar_barang']); ?>" alt="Gambar saat ini" class="w-full h-full object-contain rounded-md">
                                <?php else: ?>
                                    <i class="fas fa-box-open text-gray-400 fa-2x"></i>
                                <?php endif; ?>
                            </div>
                            <input type="file" id="gambar_barang" name="gambar_barang" class="flex-1 shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ingin mengubah gambar.</p>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="manajemen_barang.php" class="text-gray-600 hover:text-gray-800">&larr; Kembali</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>