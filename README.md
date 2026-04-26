<div align="center">

  # ✨ InventoCore ERP v1.0
  ### *Sistem Manajemen Inventaris & Keuangan Masa Depan*

  [![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
  [![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://postgresql.org)
  [![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
  [![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

  **InventoCore** adalah platform ERP (Enterprise Resource Planning) premium yang menggabungkan keindahan desain *Glassmorphism* dengan ketangguhan backend *Headless API*. Dirancang untuk UMKM hingga Enterprise yang menginginkan kendali total atas stok, kasir, dan laporan keuangan dalam satu dashboard elegan.
</div>

---

## 💎 Apa yang Membuat InventoCore Berbeda?

### 🚀 Dual-Engine Architecture
InventoCore bekerja dalam dua mode sekaligus:
1.  **Web Mode**: Tampilan dashboard siap pakai menggunakan Blade & Tailwind.
2.  **API Mode (Headless)**: Seluruh backend bisa diakses via REST API untuk diintegrasikan dengan React, Flutter, atau aplikasi eksternal lainnya.

### 🎨 Desain Premium (Glassmorphism)
Antarmuka pengguna yang dirancang dengan estetika modern, micro-animations, dan skema warna yang nyaman di mata, memberikan pengalaman kerja yang tidak membosankan.

### 🔐 Keamanan Tingkat Tinggi
*   **Sanctum API Protection**: Keamanan token untuk akses data luar.
*   **Role-Based Access**: Pembatasan menu antara Admin, Manager, dan Kasir.
*   **Audit Trail Protection**: Data barang tidak bisa dihapus jika memiliki riwayat transaksi untuk menjaga integritas laporan keuangan.

---

## 🚀 Daftar Fitur Lengkap (Current Version)

Berikut adalah ringkasan seluruh fitur yang telah diimplementasikan dalam sistem InventoCore:

### 📊 1. Dashboard Utama (Business Insights)
- **Dashboard Ringkasan**: Statistik real-time total barang, stok kritis, total pendapatan, dan total fisik unit.
- **Grafik Performa**: Visualisasi tren penjualan harian dengan filter periode (7 hari, 30 hari, 90 hari).
- **Aktivitas Terakhir**: Log transaksi terbaru (masuk/keluar) secara otomatis.

### 🛒 2. Point of Sale (POS)
- **Sistem Kasir**: Interface penjualan yang cepat dengan pencarian produk otomatis.
- **Multi-Metode Pembayaran**: Dukungan Cash, Bank Transfer, dan QRIS.
- **Pengaturan Pembayaran**: Kelola dan aktifkan/nonaktifkan metode pembayaran secara dinamis.
- **Riwayat Transaksi**: Log lengkap seluruh transaksi POS.
- **Cetak Struk/PDF**: Export riwayat transaksi ke format PDF profesional.

### 📦 3. Manajemen Inventaris & Gudang
- **Inventory CRUD**: Pengelolaan data barang lengkap dengan harga beli, harga jual, dan stok.
- **Multi-Warehouse**: Pengelolaan banyak gudang dan fitur **Transfer Stok** antar gudang.
- **Master Data**: Manajemen Brand dan Satuan (Unit) barang secara terpusat.
- **Stock Opname**: Audit fisik stok barang dengan laporan selisih otomatis dan export PDF.
- **Zero-Negative Stock**: Sistem validasi yang mencegah stok menjadi minus.

### 💰 4. Sistem Akuntansi & Keuangan (Financials)
- **Automatic Ledger Integration**: Setiap transaksi POS otomatis menjurnal ke buku besar (Kas/Bank, Pendapatan, HPP, dan Persediaan).
- **Chart of Accounts (COA)**: Sistem akun standar akuntansi (Asset, Liability, Equity, Revenue, Expense).
- **Manajemen Hutang (Debts)**: Lacak hutang ke supplier, status pembayaran, dan export data hutang ke PDF.
- **Buku Besar (General Ledger)**: Pencatatan jurnal manual dan otomatis untuk setiap transaksi perusahaan.
- **Laporan Laba Rugi (P&L)**: Analisis keuntungan bersih otomatis berdasarkan perhitungan HPP (Cost of Goods Sold).
- **Laporan Arus Kas (Cash Flow)**: Pantau likuiditas keuangan secara real-time.

### 📈 7. Pusat Laporan & Export (Analytics)
- **Laporan Komprehensif**: Tersedia berbagai jenis laporan dalam format Web dan PDF:
  - **Laporan Penjualan (POS History)**
  - **Laporan Laba Rugi (Profit & Loss)**
  - **Laporan Arus Kas (Cash Flow)**
  - **Laporan Stok & Inventaris**
  - **Laporan Kartu Stok** (Mutasi per item)
  - **Laporan Hutang & Piutang**
  - **Laporan Purchase Order & Invoice**
- **Multi-Format Export**: Dukungan penuh untuk format PDF (professional styling) dan CSV.

### 🧾 8. Pembelian & Faktur (Procurement)
- **Purchase Orders (PO)**: Buat pesanan pembelian ke supplier dan fitur **Penerimaan Barang** otomatis ke stok.
- **Invoicing**: Kelola faktur pelanggan, pelacakan status pembayaran (Paid/Unpaid), dan export PDF.

### 👥 9. Manajemen Kontak & Pengguna
- **Supplier & Customer**: Database lengkap pemasok dan pelanggan.
- **User Management**: Pengelolaan user dengan Role-Based Access Control (Admin, Manager, Kasir, Owner).
- **Profile Settings**: Update informasi akun dan keamanan masing-masing user.

### 🔐 10. Keamanan & Integritas Data (Security)
- **Role-Based Access Control (RBAC)**: Pembatasan akses fitur yang ketat untuk Admin, Manager, Kasir, dan Owner.
- **Audit Trail & Data Integrity**: Pencegahan penghapusan barang yang memiliki riwayat transaksi untuk menjaga validitas laporan keuangan.
- **Sanctum API Protection**: Seluruh endpoint API dilindungi oleh otentikasi token yang aman.
- **Form Validation & Sanitization**: Validasi input ketat untuk mencegah data sampah atau duplikasi SKU.

### 🎨 11. UI/UX & Teknologi (Premium Stack)
- **Modern Tech Stack**: Dibangun dengan Laravel 11, Tailwind CSS, Alpine.js, dan Vite.
- **Premium Typography**: Menggunakan kombinasi font **Plus Jakarta Sans** dan **Inter** untuk keterbacaan maksimal.
- **Interactive Elements**:
  - **SweetAlert2**: Dialog konfirmasi penghapusan dan notifikasi yang elegan.
  - **Lucide Icons**: Koleksi ikon modern dan konsisten di seluruh dashboard.
  - **Chart.js**: Grafik performa bisnis yang interaktif.
- **Mobile Responsive**: Sidebar dengan mode overlay yang dioptimalkan untuk perangkat mobile.

### ⚙️ 12. Fitur Pendukung Lainnya
- **Image Uploads**: Dukungan unggah gambar untuk produk dan QRIS pembayaran.
- **Global Search**: Pencarian cepat di modul inventaris berdasarkan nama, SKU, atau kategori.
- **Auto-Stock Reconciliation**: Penyesuaian stok otomatis saat proses Stock Opname selesai.

InventoCore menyediakan **100% System Coverage** via API. Sempurna untuk Developer yang ingin membangun frontend sendiri.

| Endpoint | Method | Fungsi |
| :--- | :--- | :--- |
| `/api/login` | `POST` | Mendapatkan Bearer Token |
| `/api/items` | `GET/POST` | Kelola Inventaris |
| `/api/pos/checkout` | `POST` | Proses Penjualan |
| `/api/finance/summary` | `GET` | Ambil Data Laba Rugi |
| `/api/users` | `GET/POST` | Kelola Pengguna |

---

## 🚀 Postman API Testing Guide

Gunakan panduan ini untuk menguji seluruh sistem backend InventoCore melalui Postman.

### **1. Authentication (Mendapatkan Token)**
*   **Method**: `POST`
*   **URL**: `{{base_url}}/api/login`
*   **Body (raw JSON)**:
    ```json
    {
      "email": "admin@example.com",
      "password": "password",
      "device_name": "postman"
    }
    ```
> **Note**: Simpan nilai `token` dari response untuk digunakan di request selanjutnya.

### **2. Mengambil Daftar Barang (GET)**
*   **Method**: `GET`
*   **URL**: `{{base_url}}/api/items`
*   **Headers**:
    *   `Authorization`: `Bearer {{your_token}}`
    *   `Accept`: `application/json`

### **3. Proses Penjualan / Checkout (POST)**
*   **Method**: `POST`
*   **URL**: `{{base_url}}/api/pos/checkout`
*   **Headers**:
    *   `Authorization`: `Bearer {{your_token}}`
    *   `Content-Type`: `application/json`
*   **Body (raw JSON)**:
    ```json
    {
      "customer_id": 1,
      "items": [
        { "id": 1, "qty": 2 },
        { "id": 5, "qty": 1 }
      ]
    }
    ```

### **4. Menambah Gudang Baru (POST)**
*   **Method**: `POST`
*   **URL**: `{{base_url}}/api/warehouses`
*   **Body (raw JSON)**:
    ```json
    {
      "name": "Gudang Cabang Bandung",
      "location": "Jl. Merdeka No. 123"
    }
    ```

---

## 📥 Panduan Instalasi Cepat

### **Prasyarat**
- PHP 8.3+ & Composer
- Node.js & NPM
- Database (PostgreSQL / MySQL)

### **Langkah Instalasi**
```bash
# 1. Persiapan Folder
git clone https://github.com/rexusts-code/SISINVKEU.git
cd SISINVKEU

# 2. Backend Setup
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

# 3. Frontend Setup
npm install
npm run build

# 4. Launch!
php artisan serve
```

---

## 🛡️ Struktur Keamanan & Optimasi
- **Zero-Negative Stock**: Validasi ketat di backend agar stok tidak bisa minus.
- **Database Optimized**: Query menggunakan agregasi SQL murni untuk performa maksimal pada data besar.
- **Sanitized Input**: Pembersihan otomatis karakter non-numerik pada input harga/biaya.

---

<div align="center">
  <p>Dikembangkan dengan semangat inovasi oleh <b>rexusts-code</b></p>
  <p><i>"Satu Platform, Beribu Solusi Bisnis."</i></p>
</div>
# update
