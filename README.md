# DeCafe - Sistem Manajemen Restoran Digital

DeCafe adalah aplikasi manajemen restoran berbasis web yang dirancang untuk mengotomatisasi seluruh alur operasional restoran, mulai dari pemesanan oleh pelayan, penyiapan di dapur, hingga proses pembayaran di kasir. Proyek ini bertujuan untuk meningkatkan efisiensi pelayanan dan akurasi data transaksi.

Aplikasi ini menggunakan sistem autentikasi berbasis peran (Role-Based Access Control) yang memastikan setiap staf hanya dapat mengakses fitur yang relevan dengan tanggung jawabnya. Dengan antarmuka yang modern menggunakan Tailwind CSS, DeCafe memberikan pengalaman pengguna yang responsif dan profesional.

## Fitur Utama

### 1. Admin (Pemilik)
*   **Manajemen Menu**: Pengelolaan data menu (CRUD) lengkap dengan kategori, harga, dan stok.
*   **Manajemen Pengguna**: Pengelolaan akun staf (CRUD) dengan pembagian role (Admin, Kasir, Pelayan, Dapur).
*   **Laporan Penjualan**: Ringkasan statistik pendapatan total, jumlah pesanan sukses, dan riwayat transaksi harian.

### 2. Pelayan (Waiter)
*   **Sistem Keranjang**: Pemilihan menu digital dengan fitur *cart* yang intuitif.
*   **Pembuatan Pesanan**: Input data pelanggan dan nomor meja dengan perhitungan total otomatis.
*   **Manajemen Stok Otomatis**: Stok menu akan berkurang secara otomatis saat pesanan dibuat dan bertambah kembali jika pesanan dibatalkan.

### 3. Kasir (Cashier)
*   **Konfirmasi Pembayaran**: Validasi tagihan pesanan yang masuk dari pelayan.
*   **Cetak Struk**: Pembuatan bukti pembayaran (invoice) yang dapat dicetak secara langsung.
*   **Riwayat Transaksi**: Pantauan transaksi yang telah selesai untuk audit harian.

### 4. Dapur (Kitchen)
*   **Monitoring Antrean**: Tampilan pesanan masuk secara *real-time* berdasarkan urutan waktu.
*   **Status Siap Saji**: Memberikan notifikasi bahwa pesanan telah selesai diproses dan siap diantar ke pelanggan.

## Teknologi yang Digunakan

*   **Bahasa Pemrograman**: PHP 8.x (Procedural)
*   **Database**: MySQL / MariaDB
*   **Styling**: Tailwind CSS 4.0 (Framework CSS Modern)
*   **Tools**: Laragon / XAMPP, Visual Studio Code, Git

## Instalasi

Ikuti langkah-langkah berikut untuk menjalankan project di lingkungan lokal:

1.  **Clone Project**:
    Pindahkan folder project ke direktori `htdocs` (XAMPP) atau `www` (Laragon).

2.  **Persiapan Database**:
    *   Buka phpMyAdmin atau client database lainnya.
    *   Buat database baru dengan nama `db_resto`.
    *   Impor file database (jika tersedia) atau gunakan skema SQL berikut:

    ```sql
    CREATE TABLE `tb_menu` (
      `id_menu` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `nama_menu` varchar(500) NOT NULL,
      `kategori` enum('makanan','minuman') NOT NULL,
      `harga` int NOT NULL,
      `stok` int NOT NULL
    );

    CREATE TABLE `tb_pesanana` (
      `id_pesanan` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `nama_pelanggan` varchar(500) NOT NULL,
      `no_meja` int NOT NULL,
      `total_harga` int NOT NULL,
      `status_bayar` enum('belum_bayar','lunas') NOT NULL,
      `status_pesanan` enum('on_proses','selesai') NOT NULL,
      `tgl_pesanan` varchar(400) NOT NULL
    );

    CREATE TABLE `tb_detail_pesanan` (
      `id_detail` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `id_pesanan` int NOT NULL,
      `id_menu` int NOT NULL,
      `jumlah` int NOT NULL,
      `subtotal` int NOT NULL
    );

    CREATE TABLE `tb_user` (
      `id_user` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
      `username` varchar(200) NOT NULL,
      `password` varchar(200) NOT NULL,
      `role` enum('admin','kasir','pelayanan','dapur') NOT NULL
    );
    ```

3.  **Konfigurasi Koneksi**:
    Pastikan file `function/connect.php` sudah sesuai dengan kredensial database lokal Anda.

    ```php
    $koneksi = mysqli_connect("localhost", "root", "", "db_resto");
    ```

4.  **Akses Aplikasi**:
    Buka browser dan akses `http://localhost/adinda_project`.

## Cara Penggunaan

1.  **Login**: Gunakan akun yang sudah terdaftar di `tb_user`.
2.  **Admin**: Kelola menu dan user terlebih dahulu sebelum memulai operasional.
3.  **Pelayan**: Pilih menu yang dipesan pelanggan, masukkan nama dan meja, lalu klik "Proses Pesanan".
4.  **Dapur**: Lihat pesanan yang masuk, siapkan makanan, lalu klik "Siap Saji".
5.  **Kasir**: Cari pesanan pelanggan, klik "Bayar Lunas", dan cetak struk untuk pelanggan.

## Struktur Folder

```text
adinda_project/
├── function/               # Logika backend & koneksi
│   ├── function_menu/      # CRUD Menu
│   ├── function_user/      # CRUD User
│   ├── function_pesanan/   # Logika Transaksi & Cart
│   ├── auth.php            # Proteksi Role
│   ├── connect.php         # Koneksi Database
│   ├── login.php           # Logika Autentikasi
│   └── logout.php          # Hapus Session
├── admin.php               # Dashboard Admin
├── kasir.php               # Dashboard Kasir
├── pelayanan.php           # Dashboard Pelayan
├── dapur.php               # Dashboard Dapur
├── index.php               # Halaman Login
├── print_invoice.php       # Template Struk Pembayaran
├── edit_menu.php           # Form Edit Menu
├── edit_user.php           # Form Edit User
└── README.md               # Dokumentasi Project
```

## Konfigurasi

*   **Session**: Aplikasi menggunakan session PHP untuk mengunci akses halaman berdasarkan role.
*   **Redirect**: Jika user mencoba mengakses halaman yang bukan hak aksesnya, sistem akan melakukan redirect otomatis ke dashboard yang sesuai atau ke halaman login.

## Deployment

Aplikasi ini dapat di-deploy ke Shared Hosting atau VPS dengan syarat:
*   Mendukung PHP versi 7.4 atau 8.x.
*   Memiliki MySQL database.
*   Akses internet (untuk memuat library Tailwind CSS via CDN).


## Lisensi

Project ini dibuat untuk tujuan pembelajaran dan pengembangan sistem internal. Seluruh kode bersifat open-source.
