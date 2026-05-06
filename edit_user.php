<?php 
include 'function/auth.php';
checkRole(['admin']);
include 'function/connect.php';

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE id_user = '$id'");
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
    <title>Edit User - Sistem Restoran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Edit User</h2>
            <a href="admin.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>

        <form action="function/function_user/update_user.php" method="POST" class="space-y-6">
            <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" value="<?= $data['username']; ?>" required 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru (Kosongkan jika tidak ingin diubah)</label>
                <input type="password" name="password" placeholder="******" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                <select name="role" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="kasir" <?= $data['role'] == 'kasir' ? 'selected' : ''; ?>>Kasir</option>
                    <option value="pelayanan" <?= $data['role'] == 'pelayanan' ? 'selected' : ''; ?>>Pelayanan</option>
                    <option value="dapur" <?= $data['role'] == 'dapur' ? 'selected' : ''; ?>>Dapur</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <a href="admin.php" class="flex-1 text-center py-3 px-4 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-50 transition-all">
                    Batal
                </a>
                <button type="submit" name="update_user" class="flex-1 bg-blue-600 text-white py-3 px-4 rounded-xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</body>
</html>
