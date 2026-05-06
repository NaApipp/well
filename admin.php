<?php
include 'function/auth.php';
checkRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">
    <div class="p-8 bg-blue-400 rounded-2xl m-4">
        <h1 class="text-3xl font-bold">Selamat Datang, Admin <?php echo $_SESSION['username']; ?>!</h1>
        <p class="mt-4">Ini adalah halaman dashboard khusus Admin.</p>
        <a href="function/logout.php" class="mt-6 inline-block bg-red-500 text-white px-4 py-2 rounded">Keluar</a>
    </div>
    <?php include 'function/connect.php'; ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 ml-3 mr-3 mt-8">
        <!-- Form Tambah Menu -->
        <div class="bg-white p-6 rounded-xl shadow-md h-fit">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Menu Baru
            </h2>
            <form action="function/function_menu/add_menu.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" name="nama_menu" required placeholder="Contoh: Nasi Goreng"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori" required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" required placeholder="0"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stok" required placeholder="0"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <button type="submit" name="add_menu"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5 active:scale-95">
                    Simpan Menu
                </button>
            </form>
        </div>

        <!-- Tabel Data Menu -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md overflow-hidden">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Daftar Menu
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3 rounded-l-lg">No</th>
                            <th class="px-4 py-3">Nama Menu</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-center">Stok</th>
                            <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM tb_menu ORDER BY id_menu DESC");
                        while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 text-sm text-gray-500"><?= $no++; ?></td>
                                <td class="px-4 py-4 font-medium text-gray-900"><?= $data['nama_menu']; ?></td>
                                <td class="px-4 py-4">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full <?= $data['kategori'] == 'makanan' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700'; ?>">
                                        <?= ucfirst($data['kategori']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-right font-semibold text-gray-900">
                                    Rp <?= number_format($data['harga'], 0, ',', '.'); ?>
                                </td>
                                <td class="px-4 py-4 text-sm text-center">
                                    <span class="<?= $data['stok'] <= 5 ? 'text-red-600 font-bold' : 'text-gray-600'; ?>">
                                        <?= $data['stok']; ?>
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="edit_menu.php?id=<?= $data['id_menu']; ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="function/function_menu/delete_menu.php?id=<?= $data['id_menu']; ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include 'function/connect.php'; ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 ml-3 mr-3 mt-8">
        <!-- Form Tambah Menu -->
        <div class="bg-white p-6 rounded-xl shadow-md h-fit">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah User Baru
            </h2>
            <form action="function/function_user/add_user.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" required placeholder="Contoh: Budi Speed"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="******"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                        <option class="uppercase" value="admin">Admin</option>
                        <option class="uppercase" value="kasir">Kasir</option>
                        <option class="uppercase" value="pelayanan">Pelayanan</option>
                        <option class="uppercase" value="dapur">dapur</option>
                    </select>
                </div>
                <button type="submit" name="add_user"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5 active:scale-95">
                    Simpan User
                </button>
            </form>
        </div>

        <!-- Tabel Data Menu -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md overflow-hidden">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Daftar User
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3 rounded-l-lg">No</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3 text-center">Role</th>
                            <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM tb_user ORDER BY id_user DESC");
                        while ($data = mysqli_fetch_array($query)):
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 text-sm text-gray-500"><?= $no++; ?></td>
                                <td class="px-4 py-4 font-medium text-gray-900"><?= $data['username']; ?></td>
                                <td class="px-4 py-4 text-sm text-center font-bold uppercase">
                                    <?= $data['role']; ?>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="edit_user.php?id=<?= $data['id_user']; ?>"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <a href="function/function_user/delete_user.php?id=<?= $data['id_user']; ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Laporan Penjualan -->
    <div class="m-4 mt-8 bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Laporan Penjualan
        </h2>

        <?php 
        // Hitung Total Pendapatan
        $query_total = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM tb_pesanana WHERE status_bayar = 'lunas'");
        $data_total = mysqli_fetch_assoc($query_total);
        $total_pendapatan = $data_total['total'] ?? 0;
        ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100">
                <p class="text-indigo-600 font-semibold text-sm uppercase">Total Pendapatan</p>
                <h3 class="text-3xl font-bold text-indigo-900 mt-1">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h3>
            </div>
            <div class="bg-green-50 p-6 rounded-xl border border-green-100">
                <p class="text-green-600 font-semibold text-sm uppercase">Pesanan Selesai</p>
                <?php 
                $count_lunas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_bayar = 'lunas'"));
                ?>
                <h3 class="text-3xl font-bold text-green-900 mt-1"><?= $count_lunas; ?></h3>
            </div>
            <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-100">
                <p class="text-yellow-600 font-semibold text-sm uppercase">Menunggu Pembayaran</p>
                <?php 
                $count_belum = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_bayar = 'belum_bayar'"));
                ?>
                <h3 class="text-3xl font-bold text-yellow-900 mt-1"><?= $count_belum; ?></h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3 text-center">Meja</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-center rounded-r-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php 
                    $no = 1;
                    $query_report = mysqli_query($koneksi, "SELECT * FROM tb_pesanana ORDER BY id_pesanan DESC");
                    while($row = mysqli_fetch_array($query_report)):
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors text-sm">
                        <td class="px-4 py-4 text-gray-500"><?= $no++; ?></td>
                        <td class="px-4 py-4 text-gray-600"><?= $row['tgl_pesanan']; ?></td>
                        <td class="px-4 py-4 font-medium text-gray-900"><?= $row['nama_pelanggan']; ?></td>
                        <td class="px-4 py-4 text-center text-gray-600"><?= $row['no_meja']; ?></td>
                        <td class="px-4 py-4 text-right font-semibold text-gray-900">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td class="px-4 py-4 text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $row['status_bayar'] == 'lunas' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <?= $row['status_bayar'] == 'lunas' ? 'Lunas' : 'Belum Bayar'; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php if(mysqli_num_rows($query_report) == 0): ?>
                <p class="text-center py-8 text-gray-500">Belum ada data transaksi.</p>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>