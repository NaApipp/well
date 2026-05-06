<?php 
include 'function/auth.php';
checkRole(['admin']);
include 'function/connect.php';

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_menu WHERE id_menu = '$id'");
$data = mysqli_fetch_array($query);

if (!$data) {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Sistem Restoran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Edit Menu</h2>
            <a href="admin.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>

        <form action="function/function_menu/update_menu.php" method="POST" class="space-y-6">
            <input type="hidden" name="id_menu" value="<?= $data['id_menu']; ?>">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Menu</label>
                <input type="text" name="nama_menu" value="<?= $data['nama_menu']; ?>" required 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                <select name="kategori" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    <option value="makanan" <?= $data['kategori'] == 'makanan' ? 'selected' : ''; ?>>Makanan</option>
                    <option value="minuman" <?= $data['kategori'] == 'minuman' ? 'selected' : ''; ?>>Minuman</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="<?= $data['harga']; ?>" required 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="<?= $data['stok']; ?>" required 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <a href="admin.php" class="flex-1 text-center py-3 px-4 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-50 transition-all">
                    Batal
                </a>
                <button type="submit" name="update_menu" class="flex-1 bg-blue-600 text-white py-3 px-4 rounded-xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</body>
</html>
