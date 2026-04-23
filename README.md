# 📦 InventoCore ERP System

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/PHP-8.3-777bb4.svg)](https://php.net)

**InventoCore** adalah sistem Enterprise Resource Planning (ERP) modern yang dirancang khusus untuk manajemen inventaris, transaksi penjualan (POS), pembelian (PO), dan pemantauan keuangan secara real-time. Dengan antarmuka *Glassmorphism* yang premium dan sistem backend yang kokoh, InventoCore memberikan kendali penuh atas bisnis Anda dalam satu platform terpadu.

---

## 🚀 Fitur Utama & Menu

### 📊 Dashboard Cerdas
*   **Real-time Statistics**: Total barang, total stok, stok kritis, pendapatan, dan pengeluaran.
*   **Interactive Charts**: Visualisasi tren penjualan 6 bulan terakhir menggunakan Chart.js.
*   **Dynamic Period Filter**: Filter data dashboard berdasarkan rentang waktu (7, 30, atau 90 hari terakhir).
*   **Recent Activities**: Pantau transaksi terbaru yang terjadi di sistem.

### 📦 Manajemen Inventaris
*   **Stok Barang**: CRUD (Create, Read, Update, Delete) barang dengan dukungan SKU unik, kategori, brand, dan satuan.
*   **Multi-Warehouse**: Kelola barang di berbagai lokasi gudang.
*   **Stock Alerts**: Indikator visual otomatis untuk barang yang mencapai batas stok minimum.
*   **Stock Transfer**: Pindahkan stok antar gudang dengan pencatatan mutasi otomatis.

### 🛒 Sistem Transaksi & Kasir
*   **Point of Sale (POS)**: Sistem kasir online dengan fitur keranjang, hitung pajak (PPN 11%) otomatis, dan pemilihan customer dari database.
*   **Purchase Order (PO)**: Kelola pemesanan barang ke supplier dengan fitur "Penerimaan Barang" yang otomatis menambah stok gudang.
*   **Faktur / Invoice**: Pembuatan faktur profesional dengan status pembayaran (Pending/Paid) yang terintegrasi.
*   **Riwayat Penjualan**: Lacak semua transaksi kasir yang telah selesai.

### 💰 Keuangan & Pelaporan
*   **Arus Kas (Cash Flow)**: Pencatatan jurnal otomatis untuk setiap uang masuk dan keluar.
*   **Laba Rugi**: Analisis keuntungan bersih berdasarkan perbandingan pendapatan penjualan dan biaya pengeluaran.
*   **Kartu Stok**: Riwayat mutasi mendetail per barang (masuk/keluar/penyesuaian).
*   **Hutang & Piutang**: Manajemen tagihan ke supplier (hutang) dan dari customer (piutang) dengan fitur cicilan pembayaran.

### 📋 Pusat Laporan (Export)
*   Ekspor data ke format **PDF Professional** (menggunakan DomPDF).
*   Ekspor data inventaris ke format **CSV/Excel**.
*   Dukungan cetak laporan untuk: Inventaris, Penjualan, PO, Laba Rugi, dan Arus Kas.

---

## 🛠️ Arsitektur Teknologi

### **Backend (The Brain)**
*   **Framework**: Laravel 11.x
*   **Language**: PHP 8.3+
*   **Database**: PostgreSQL (Support for MySQL/SQLite)
*   **Security**: Role-Based Access Control (RBAC) - Admin, Manager, Cashier.
*   **Middleware**: Custom `CheckRole` untuk proteksi menu sensitif.

### **Frontend (The Beauty)**
*   **UI System**: Blade Templating Engine.
*   **Styling**: Tailwind CSS (Modern Glassmorphism Design).
*   **Icons**: Lucide Icons (Clean & Scalable).
*   **Animations**: Custom CSS Transitions & Tailwind Animate.
*   **Modals & Alerts**: SweetAlert2 untuk pengalaman pengguna yang interaktif.

---

## 📥 Panduan Instalasi

### **1. Prasyarat**
Pastikan server/laptop Anda sudah terinstall:
*   PHP >= 8.3
*   Composer
*   Node.js & NPM
*   PostgreSQL (Atau ganti koneksi di .env)

### **2. Langkah-langkah**
1.  **Clone atau Extract Project**:
    ```bash
    git clone https://github.com/username/intentory.git
    cd intentory
    ```

2.  **Install Dependensi Backend**:
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**:
    Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi Database**:
    Jalankan migrasi untuk membuat struktur tabel.
    ```bash
    php artisan migrate
    ```

5.  **Install Dependensi Frontend**:
    ```bash
    npm install
    npm run build
    ```

---

## 🏃 Cara Menjalankan

1.  **Jalankan Server Laravel**:
    ```bash
    php artisan serve
    ```
    Buka `http://127.0.0.1:8000` di browser Anda.

2.  **Jalankan Vite (Opsional untuk Development)**:
    Jika Anda melakukan perubahan pada CSS/JS, jalankan:
    ```bash
    npm run dev
    ```

---

## 🔐 Keamanan Sistem
*   **Auto-Logout**: Sistem otomatis logout setelah 5 menit tidak aktif untuk menjaga keamanan data.
*   **Delete Protection**: Barang yang memiliki riwayat transaksi tidak dapat dihapus secara permanen untuk menjaga integritas laporan audit keuangan.
*   **Stock Protection**: POS memblokir penjualan jika stok fisik tidak mencukupi (Anti-Negative Stock).

---

## 🌐 API Reference (For React/Vue/Mobile)

InventoCore sekarang mendukung **Headless Mode**. Anda bisa menggunakan backend ini sebagai API untuk aplikasi React, Vue, atau Mobile.

### **Authentication (Sanctum)**
Hampir semua endpoint (kecuali Login) membutuhkan **Bearer Token**.
1.  Tembak `POST /api/login` dengan body:
    ```json
    {
      "email": "admin@example.com",
      "password": "password",
      "device_name": "postman"
    }
    ```
2.  Ambil nilai `token` dari response.
3.  Di Postman, buka tab **Authorization**, pilih **Bearer Token**, dan paste token tersebut.

### **Endpoints Lengkap (100% System Coverage)**
InventoCore menyediakan API untuk seluruh modul tanpa terkecuali:
*   **Auth**: `POST /api/login`, `POST /api/logout`
*   **Inventory**: `GET/POST /api/items`, `api/brands`, `api/units`, `api/warehouses`
*   **Partners**: `GET/POST /api/suppliers`, `api/customers`
*   **Transactions**: `POST /api/pos/checkout`, `GET/POST /api/purchase-orders`, `GET/POST /api/stock-opname`, `GET /api/invoices`
*   **Management**: `GET/POST /api/users`
*   **Finance**: `GET /api/finance/summary`

---

## 📂 Struktur Database Penting
*   `items`: Data induk barang.
*   `transactions`: Jurnal pusat semua mutasi stok dan uang.
*   `warehouses`: Lokasi penyimpanan.
*   `purchase_orders`: Dokumen pembelian ke supplier.
*   `debts`: Catatan hutang & piutang.
*   `customers` & `suppliers`: Data relasi bisnis.

---

**Developed with ❤️ for InventoCore ERP.**
