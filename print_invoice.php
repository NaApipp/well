<?php 
include 'function/connect.php';

if (!isset($_GET['id'])) {
    die("ID Pesanan tidak ditemukan.");
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_pesanana WHERE id_pesanan = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Pesanan tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran #<?= $id; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 20px auto; color: #333; }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .header h2 { margin: 0; }
        .info { font-size: 14px; margin-bottom: 10px; }
        table { width: 100%; font-size: 14px; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px dashed #000; padding: 5px 0; }
        td { padding: 5px 0; }
        .total { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; font-weight: bold; font-size: 16px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; border-top: 1px dashed #000; padding-top: 10px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Restoran DeCafe</h2>
        <p>Jl. Raya Adinda No. 123<br>Telp: (021) 1234567</p>
    </div>

    <div class="info">
        No. Pesanan: #<?= $data['id_pesanan']; ?><br>
        Tanggal    : <?= $data['tgl_pesanan']; ?><br>
        Pelanggan  : <?= $data['nama_pelanggan']; ?><br>
        Meja       : <?= $data['no_meja']; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $details = mysqli_query($koneksi, "SELECT tb_menu.nama_menu, tb_detail_pesanan.jumlah, tb_detail_pesanan.subtotal 
                                             FROM tb_detail_pesanan 
                                             JOIN tb_menu ON tb_detail_pesanan.id_menu = tb_menu.id_menu 
                                             WHERE tb_detail_pesanan.id_pesanan = '$id'");
            while($item = mysqli_fetch_assoc($details)):
            ?>
            <tr>
                <td><?= $item['nama_menu']; ?></td>
                <td><?= $item['jumlah']; ?></td>
                <td style="text-align: right;">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        <div style="display: flex; justify-content: space-between;">
            <span>TOTAL AKHIR</span>
            <span>Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="footer">
        Terima kasih atas kunjungan Anda!<br>
        Selamat Menikmati!
    </div>

    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Lagi</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Tutup</button>
    </div>
</body>
</html>
