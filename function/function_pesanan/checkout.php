<?php 
session_start();
include '../connect.php';

if (isset($_POST['checkout'])) {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_meja = mysqli_real_escape_string($koneksi, $_POST['no_meja']);
    $total_harga = $_POST['total_harga'];
    $tgl_pesanan = date('Y-m-d H:i:s');
    $status_bayar = 'belum_bayar';

    // 1. Insert ke tb_pesanana
    $query_order = "INSERT INTO tb_pesanana (nama_pelanggan, no_meja, total_harga, status_bayar, tgl_pesanan) 
                    VALUES ('$nama_pelanggan', '$no_meja', '$total_harga', '$status_bayar', '$tgl_pesanan')";
    
    if (mysqli_query($koneksi, $query_order)) {
        $id_pesanan = mysqli_insert_id($koneksi);

        // 2. Insert ke tb_detail_pesanana
        foreach ($_SESSION['cart'] as $id_menu => $item) {
            $jumlah = $item['jumlah'];
            $subtotal = $item['harga'] * $jumlah;
            
            $query_detail = "INSERT INTO tb_detail_pesanan (id_pesanan, id_menu, jumlah, subtotal) 
                             VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$subtotal')";
            mysqli_query($koneksi, $query_detail);

            // 3. Update Stok di tb_menu
            mysqli_query($koneksi, "UPDATE tb_menu SET stok = stok - $jumlah WHERE id_menu = '$id_menu'");
        }

        unset($_SESSION['cart']);
        echo "<script>alert('Pesanan berhasil dibuat!'); window.location='../../pelayanan.php';</script>";
    } else {
        echo "Gagal membuat pesanan: " . mysqli_error($koneksi);
    }
}
?>
