# 🛒 Point of Sales (POS) — CodeIgniter 4

Aplikasi **Point of Sales (POS)** berbasis web yang dibangun menggunakan **CodeIgniter 4**, **MySQL**, dan **AdminLTE 3**. Aplikasi ini dirancang untuk mengelola operasional toko ritel mulai dari manajemen produk, stok masuk/keluar, barcode & QR code, transaksi kasir dengan cetak struk otomatis, hingga laporan penjualan dan mutasi stok.

---

## ✨ Fitur Utama

- **🔐 Autentikasi & Hak Akses (Role-Based Access Control)**
  - Login & Logout dengan proteksi route filter (`Admin` & `Kasir`).
  - Manajemen User (khusus Admin).
- **📊 Dashboard Interaktif**
  - Ringkasan jumlah Item, Supplier, Customer, dan User.
  - Statistik Transaksi & Omset (Hari Ini & Bulan Ini).
  - Grafik penjualan 7 hari terakhir (Chart.js).
  - Peringatan stok menipis (*Low Stock Alert*), 5 transaksi terbaru, dan 5 produk terlaris.
- **📦 Manajemen Master Data**
  - **Suppliers**: Kelola data pemasok barang.
  - **Customers**: Kelola data pelanggan/member.
  - **Products**: Kelola **Categories** (Kategori), **Units** (Satuan), dan **Items** (Barang + Upload Gambar).
- **🏷️ Barcode & QR Code Generator**
  - Generate Barcode & QR Code otomatis untuk setiap item produk.
  - Cetak label Barcode & QR Code ke PDF (`Dompdf`).
- **📥📤 Manajemen Stok (Inventory)**
  - **Stock In**: Pencatatan barang masuk dari supplier (otomatis menambah stok item).
  - **Stock Out**: Pencatatan barang keluar/rusak/expired (otomatis mengurangi stok item).
- **💳 Transaksi Kasir (POS Sales)**
  - Pemilihan produk via modal pencarian / barcode.
  - Keranjang belanja dinamis (tambah item, edit qty, hapus item, hitung diskon & kembalian real-time).
  - Nomor invoice otomatis (`TRXYYYYMMDDxxxx`).
  - **Cetak Struk Otomatis**: Membuka popup struk ukuran thermal 80mm dan memicu dialog cetak otomatis setelah transaksi berhasil.
- **📈 Laporan (Reports)**
  - **Sales Report**: Filter berdasarkan rentang tanggal, ringkasan total omset, modal detail item terjual, cetak ulang struk, serta export data (Copy, CSV, Excel, PDF, Print).
  - **Stocks Report**: Filter tipe mutasi (`In`/`Out`) dan rentang tanggal, lengkap dengan export DataTables.

---

## 📸 Screenshots

| Halaman | Preview |
| :--- | :--- |
| **Login** | ![Login Page](docs/screenshots/login.png) |
| **Dashboard** | ![Dashboard](docs/screenshots/dashboard.png) |
| **Kasir (POS Sales)** | ![Sales Cashier](docs/screenshots/sales.png) |
| **Struk Thermal** | ![Thermal Receipt](docs/screenshots/thermal-receipt.png) |
| **Data Produk** | ![Items & Barcode](docs/screenshots/items.png) |
| **Items Barcode** | ![Items & Barcode](docs/screenshots/barcode.png) |
| **Laporan Penjualan** | ![Sales Report](docs/screenshots/sales-report.png) |

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.1+, CodeIgniter 4.5
- **Database**: MySQL / MariaDB
- **Frontend**: AdminLTE 3 (Bootstrap 4), jQuery, DataTables, Chart.js, SweetAlert2
- **Libraries**:
  - `dompdf/dompdf` — Generate PDF untuk laporan & cetak barcode/QR
  - `endroid/qr-code` — Generate QR Code produk
  - `picqer/php-barcode-generator` — Generate Barcode produk

---

## ⚙️ Instalasi & Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/username/PoinOfSales.git
cd PoinOfSales
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `env` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database Anda:
```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = pos_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Setup Database (Pilih Salah Satu Cara)

**Cara A: Menggunakan Migration & Seeder CodeIgniter 4**
Pastikan database `pos_db` sudah dibuat di MySQL, lalu jalankan:
```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

**Cara B: Import File SQL Langsung**
Import file `pos_db.sql` yang sudah tersedia di root project ke MySQL / phpMyAdmin.

### 5. Jalankan Server Lokal
```bash
php spark serve
```
Buka browser dan akses: `http://localhost:8080`

---

## 🔑 Akun Login Default

Setelah menjalankan seeder atau mengimpor `pos_db.sql`, Anda dapat masuk menggunakan akun berikut:

| Role | Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Akses penuh seluruh fitur + Manajemen Users |
| **Kasir** | `kasir` | `kasir123` | Dashboard, Master Data, Stok, Transaksi & Laporan |

---

## 🗄️ Struktur Tabel Database

- `users` — Data pengguna (Admin & Kasir)
- `suppliers` — Data pemasok barang
- `customers` — Data pelanggan
- `categories` — Kategori produk
- `units` — Satuan produk (`Pcs`, `Pack`, `Botol`, dll)
- `items` — Data barang, harga, stok, barcode, dan gambar
- `stocks` — Riwayat mutasi stok masuk (`in`) dan keluar (`out`)
- `sales` — Ringkasan transaksi penjualan & invoice
- `transactions` — Header transaksi pembayaran
- `transaction_items` — Detail item yang terjual per transaksi

---

## 📄 Lisensi

Project ini bersifat open-source di bawah lisensi [MIT](LICENSE).
