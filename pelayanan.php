<?php 
include 'function/auth.php';
checkRole(['pelayanan']);
include 'function/connect.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelayan - Sistem Restoran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white px-8 py-4 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold tracking-tight">Sistem Pelayan</h1>
            <span class="bg-blue-500 px-3 py-1 rounded-full text-xs font-semibold uppercase">Restoran DeCafe</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right">
                <p class="text-sm font-medium opacity-90">Selamat Datang,</p>
                <p class="text-lg font-bold leading-tight"><?= $_SESSION['username']; ?></p>
            </div>
            <a href="function/logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg font-bold transition-all shadow-md">Keluar</a>
        </div>
    </nav>

    <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Kolom Kiri: Menu -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Daftar Menu
                </h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php 
                $query_menu = mysqli_query($koneksi, "SELECT * FROM tb_menu WHERE stok > 0");
                while($menu = mysqli_fetch_assoc($query_menu)):
                ?>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:shadow-md transition-shadow">
                    <div>
                        <p class="font-bold text-gray-900 text-lg"><?= $menu['nama_menu']; ?></p>
                        <p class="text-blue-600 font-bold">Rp <?= number_format($menu['harga'], 0, ',', '.'); ?></p>
                        <p class="text-xs text-gray-400 mt-1 uppercase tracking-wider"><?= $menu['kategori']; ?> • Stok: <?= $menu['stok']; ?></p>
                    </div>
                    <a href="function/function_pesanan/cart_action.php?action=add&id=<?= $menu['id_menu']; ?>&nama=<?= urlencode($menu['nama_menu']); ?>&harga=<?= $menu['harga']; ?>" 
                       class="bg-blue-100 text-blue-600 p-3 rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Pesanan (Cart) -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 sticky top-28">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Keranjang Pesanan
                </h2>

                <form action="function/function_pesanan/checkout.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" required placeholder="Masukkan nama..."
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Meja</label>
                        <input type="number" name="no_meja" required placeholder="0"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    </div>

                    <div class="border-t border-b border-gray-100 py-4 my-4 space-y-3 max-h-60 overflow-y-auto">
                        <?php 
                        $total_all = 0;
                        if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
                            foreach($_SESSION['cart'] as $id => $item):
                                $subtotal = $item['harga'] * $item['jumlah'];
                                $total_all += $subtotal;
                        ?>
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex-1">
                                <p class="font-bold text-gray-800"><?= $item['nama']; ?></p>
                                <p class="text-gray-500"><?= $item['jumlah']; ?> x <?= number_format($item['harga'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-900">Rp <?= number_format($subtotal, 0, ',', '.'); ?></p>
                                <a href="function/function_pesanan/cart_action.php?action=remove&id=<?= $id; ?>" class="text-xs text-red-500 hover:underline">Hapus</a>
                            </div>
                        </div>
                        <?php 
                            endforeach;
                        else:
                        ?>
                        <p class="text-center text-gray-400 py-4 italic">Belum ada item dipilih</p>
                        <?php endif; ?>
                    </div>

                    <div class="flex justify-between items-center text-lg font-bold text-gray-900 mb-6">
                        <span>Total Harga:</span>
                        <span class="text-blue-600">Rp <?= number_format($total_all, 0, ',', '.'); ?></span>
                        <input type="hidden" name="total_harga" value="<?= $total_all; ?>">
                    </div>

                    <button type="submit" name="checkout" <?= $total_all == 0 ? 'disabled' : ''; ?>
                        class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 text-white font-bold py-4 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 active:scale-95">
                        Proses Pesanan
                    </button>
                    <a href="function/function_pesanan/cart_action.php?action=clear" class="block text-center text-sm text-gray-400 hover:text-red-500 mt-2">Kosongkan Keranjang</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Daftar Pesanan Aktif -->
    <div class="p-8 pt-0">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Pesanan Aktif (Belum Bayar)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4 text-center">Meja</th>
                            <th class="px-6 py-4">Total Harga</th>
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $query_pesanan = mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_bayar = 'belum_bayar' ORDER BY id_pesanan DESC");
                        while($row = mysqli_fetch_assoc($query_pesanan)):
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold text-gray-400">#<?= $row['id_pesanan']; ?></td>
                            <td class="px-6 py-4 font-bold text-gray-900"><?= $row['nama_pelanggan']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-gray-100 px-3 py-1 rounded-full font-bold"><?= $row['no_meja']; ?></span>
                            </td>
                            <td class="px-6 py-4 font-bold text-blue-600">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?php 
                                $id_p = $row['id_pesanan'];
                                $items = mysqli_query($koneksi, "SELECT tb_menu.nama_menu, tb_detail_pesanan.jumlah FROM tb_detail_pesanan JOIN tb_menu ON tb_detail_pesanan.id_menu = tb_menu.id_menu WHERE tb_detail_pesanan.id_pesanan = '$id_p'");
                                while($it = mysqli_fetch_assoc($items)){
                                    echo $it['nama_menu']." (".$it['jumlah']."), ";
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="function/function_pesanan/delete_pesanan.php?id=<?= $row['id_pesanan']; ?>" 
                                       onclick="return confirm('Batalkan pesanan ini?')"
                                       class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
</body>
</html>
