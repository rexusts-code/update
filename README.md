<div align="center">
  <img src="public/images/readme_banner.png" alt="InventoCore Banner" width="800" style="border-radius: 20px; margin-bottom: 20px;">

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

## 🛠️ Fitur Unggulan

### 📦 Manajemen Inventaris & Gudang
- **Smart Stock**: Notifikasi otomatis saat stok mencapai batas minimum.
- **Multi-Warehouse**: Pindahkan stok antar gudang dengan satu klik.
- **Master Data**: Kelola Brand, Satuan, dan Kategori secara dinamis.

### 🛒 Penjualan & Kasir (POS)
- **Real-time Checkout**: Hitung otomatis total belanja, diskon, dan PPN.
- **Customer Tracking**: Hubungkan transaksi dengan data pelanggan untuk analisis loyalitas.
- **Invoice Generator**: Cetak faktur profesional dalam format PDF secara otomatis.

### 💰 Analisis Keuangan (Auto-Journal)
- **Laba Rugi**: Laporan otomatis berdasarkan pendapatan real-time dan biaya operasional.
- **Arus Kas**: Pantau setiap rupiah yang masuk dan keluar tanpa input manual.
- **Kartu Stok**: Lacak mutasi barang secara mendetail (Siapa, Kapan, Berapa).

---

## 🌐 API Reference (Headless Ready)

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
