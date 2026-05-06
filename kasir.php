<?php 
include 'function/auth.php';
checkRole(['kasir']);
include 'function/connect.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Sistem Restoran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white px-8 py-4 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold tracking-tight">Sistem Kasir</h1>
            <span class="bg-green-500 px-3 py-1 rounded-full text-xs font-semibold uppercase">Restoran DeCafe</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right">
                <p class="text-sm font-medium opacity-90">Selamat Datang,</p>
                <p class="text-lg font-bold leading-tight"><?= $_SESSION['username']; ?></p>
            </div>
            <a href="function/logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg font-bold transition-all shadow-md">Keluar</a>
        </div>
    </nav>

    <div class="p-8 space-y-8">
        <!-- Bagian: Konfirmasi Pembayaran -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h2 class="text-xl font-bold text-gray-800">Konfirmasi Pembayaran</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-6 py-4 text-center">ID</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4 text-center">Meja</th>
                            <th class="px-6 py-4">Item Pesanan</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $query_unpaid = mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_bayar = 'belum_bayar' ORDER BY id_pesanan DESC");
                        while($row = mysqli_fetch_assoc($query_unpaid)):
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center text-sm font-bold text-gray-400">#<?= $row['id_pesanan']; ?></td>
                            <td class="px-6 py-4 font-bold text-gray-900"><?= $row['nama_pelanggan']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-gray-100 px-3 py-1 rounded-full font-bold text-gray-600"><?= $row['no_meja']; ?></span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                                <?php 
                                $id_p = $row['id_pesanan'];
                                $items = mysqli_query($koneksi, "SELECT tb_menu.nama_menu, tb_detail_pesanan.jumlah FROM tb_detail_pesanan JOIN tb_menu ON tb_detail_pesanan.id_menu = tb_menu.id_menu WHERE tb_detail_pesanan.id_pesanan = '$id_p'");
                                while($it = mysqli_fetch_assoc($items)){
                                    echo "<span class='inline-block bg-blue-50 text-blue-600 px-2 py-1 rounded m-0.5'>".$it['nama_menu']." (".$it['jumlah'].")</span>";
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4 text-right font-black text-green-600 text-lg">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="function/function_pesanan/confirm_payment.php?id=<?= $row['id_pesanan']; ?>" 
                                   onclick="return confirm('Konfirmasi pembayaran untuk pelanggan ini?')"
                                   class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded-xl shadow-lg transition-all inline-block">
                                    BAYAR LUNAS
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($query_unpaid) == 0): ?>
                        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 italic font-medium">Tidak ada pesanan yang perlu dibayar</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian: Riwayat Pembayaran -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-xl font-bold text-gray-800">Riwayat Pembayaran (Harian)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-6 py-4 text-center">No</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4 text-right">Total Bayar</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $no = 1;
                        $query_history = mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_bayar = 'lunas' ORDER BY id_pesanan DESC LIMIT 10");
                        while($row = mysqli_fetch_assoc($query_history)):
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center text-sm font-bold text-gray-400"><?= $no++; ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?= $row['tgl_pesanan']; ?></td>
                            <td class="px-6 py-4 font-medium text-gray-900"><?= $row['nama_pelanggan']; ?></td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="print_invoice.php?id=<?= $row['id_pesanan']; ?>" target="_blank"
                                   class="text-blue-600 hover:text-blue-800 font-bold flex items-center justify-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Cetak Struk
                                </a>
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
