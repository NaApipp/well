<?php 
include 'function/auth.php';
checkRole(['dapur']);
include 'function/connect.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dapur - Sistem Restoran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-orange-600 text-white px-8 py-4 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold tracking-tight">Sistem Dapur</h1>
            <span class="bg-orange-500 px-3 py-1 rounded-full text-xs font-semibold uppercase">Restoran DeCafe</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right">
                <p class="text-sm font-medium opacity-90">Selamat Datang,</p>
                <p class="text-lg font-bold leading-tight"><?= $_SESSION['username']; ?></p>
            </div>
            <a href="function/logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg font-bold transition-all shadow-md">Keluar</a>
        </div>
    </nav>

    <div class="p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Antrean Pesanan Masuk
            </h2>
            <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                <?php 
                $count_proses = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_pesanan = 'on_proses'"));
                ?>
                <span class="text-gray-500 font-medium italic">Menunggu: </span>
                <span class="text-orange-600 font-bold text-xl"><?= $count_proses; ?> Pesanan</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php 
            $query_kitchen = mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE status_pesanan = 'on_proses' ORDER BY id_pesanan ASC");
            while($row = mysqli_fetch_assoc($query_kitchen)):
            ?>
            <div class="bg-white rounded-2xl shadow-md border-l-8 border-orange-500 overflow-hidden flex flex-col">
                <div class="p-6 bg-orange-50 border-b border-orange-100 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-orange-600 uppercase tracking-widest">Meja <?= $row['no_meja']; ?></p>
                        <h3 class="text-lg font-black text-gray-900"><?= $row['nama_pelanggan']; ?></h3>
                    </div>
                    <span class="text-xs font-bold text-gray-400">#<?= $row['id_pesanan']; ?></span>
                </div>
                
                <div class="p-6 flex-1">
                    <ul class="space-y-4">
                        <?php 
                        $id_p = $row['id_pesanan'];
                        $details = mysqli_query($koneksi, "SELECT tb_menu.nama_menu, tb_menu.kategori, tb_detail_pesanan.jumlah 
                                                         FROM tb_detail_pesanan 
                                                         JOIN tb_menu ON tb_detail_pesanan.id_menu = tb_menu.id_menu 
                                                         WHERE tb_detail_pesanan.id_pesanan = '$id_p'");
                        while($item = mysqli_fetch_assoc($details)):
                        ?>
                        <li class="flex items-center gap-3">
                            <span class="bg-orange-100 text-orange-700 w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm">
                                <?= $item['jumlah']; ?>
                            </span>
                            <div class="flex-1">
                                <p class="font-bold text-gray-800"><?= $item['nama_menu']; ?></p>
                                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter"><?= $item['kategori']; ?></p>
                            </div>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 mt-auto">
                    <a href="function/function_pesanan/finish_order.php?id=<?= $row['id_pesanan']; ?>" 
                       onclick="return confirm('Pesanan ini sudah siap saji?')"
                       class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        SIAP SAJI
                    </a>
                </div>
            </div>
            <?php endwhile; ?>

            <?php if(mysqli_num_rows($query_kitchen) == 0): ?>
            <div class="col-span-full py-20 text-center">
                <div class="bg-gray-200 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-400">Belum ada pesanan masuk</h3>
                <p class="text-gray-400">Semua pesanan sudah diselesaikan!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
