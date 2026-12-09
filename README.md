<div align="center">
  <a href="https://github.com/Ayries18/Cyleron">
    <img src="public/images/brand/cyleron-logo.png" alt="Cyleron Logo" width="110" />
  </a>

  <h1>CYLERON</h1>
  <p><strong>Wear Your Move</strong> — Website E-Commerce Toko Baju Streetwear Modern</p>

  <p>
    <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+" />
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13" />
    <img src="https://img.shields.io/badge/Livewire-4-FB70A9?style=flat-square&logo=livewire&logoColor=white" alt="Livewire 4" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" />
    <img src="https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite 8" />
    <img src="https://img.shields.io/badge/PHPUnit-12-3C9CD7?style=flat-square" alt="PHPUnit 12" />
  </p>

  <p>
    <a href="#fitur-utama">Fitur Utama</a> ·
    <a href="#koleksi-unggulan">Koleksi</a> ·
    <a href="#tech-stack">Tech Stack</a> ·
    <a href="#instalasi-lokal">Instalasi</a> ·
    <a href="#akun-demo--kode-promo">Akun Demo</a> ·
    <a href="#integrasi-produksi">Integrasi</a>
  </p>
</div>

---

**Cyleron** adalah platform e-commerce fashion kasual & *streetwear* modern berbahasa Indonesia yang dibangun menggunakan **Laravel 13**, **Livewire 4**, dan **Tailwind CSS v4**. Dirancang dengan pendekatan *mobile-first*, katalog interaktif *real-time*, kalkulasi ongkos kirim otomatis (**RajaOngkir**), pembayaran multi-metode (**Midtrans Snap, Transfer Manual, COD**), serta panel admin lengkap.

Spesifikasi produk & arsitektur lengkap mengacu pada [PRD-Cyleron.md](PRD-Cyleron.md).

---

## Koleksi Unggulan

<table>
  <tr>
    <td align="center" width="25%">
      <img src="public/images/products/boxy-tee-charcoal.jpg" alt="Cyleron Heavyweight Boxy Tee 240GSM" width="180" /><br />
      <strong>Kaos Boxy 240 GSM</strong><br />
      <sub>Cotton Combed 20s</sub>
    </td>
    <td align="center" width="25%">
      <img src="public/images/products/core-hoodie-black.jpg" alt="Cyleron Core Fleece Hoodie 330GSM" width="180" /><br />
      <strong>Hoodie Fleece 330 GSM</strong><br />
      <sub>Double-Layered Hood</sub>
    </td>
    <td align="center" width="25%">
      <img src="public/images/products/ripstop-shirt-khaki.jpg" alt="Cyleron Ripstop Work Shirt" width="180" /><br />
      <strong>Kemeja Ripstop 190 GSM</strong><br />
      <sub>Utility &amp; Camp Collar</sub>
    </td>
    <td align="center" width="25%">
      <img src="public/images/products/cargo-pants-olive.jpg" alt="Cyleron Parachute Cargo Pants" width="180" /><br />
      <strong>Cargo &amp; Denim 13 Oz</strong><br />
      <sub>Nylon Crinkle &amp; Workwear</sub>
    </td>
  </tr>
</table>

---

## Fitur Utama

- **Storefront Mobile-First & Off-Canvas Menu Drawer**: Beranda editorial dengan *lookbook hero*, kartu mengambang *Shop the Look*, section gelap *Craft & Material*, menu slide-over dengan thumbnail kategori, dan pencarian terintegrasi.
- **Katalog Real-Time (Livewire)**: Filter instan berdasarkan kategori, ukuran, 7 kelompok warna utama, rentang harga, ketersediaan stok, pencarian kata kunci, dan pengurutan (`Terbaru`, `Terlaris`, `Termurah`, `Termahal`).
- **Detail Produk Interaktif**: Galeri foto per warna, detail potongan & makro tekstur kain, pemilih swatch warna & ukuran kanonik (`XS`–`XXL` / `All Size`) tanpa pemilihan otomatis yang membingungkan, modal *Size Chart*, sticky mobile buy bar, *Wishlist*, bagikan via WhatsApp, serta ulasan pembeli terverifikasi.
- **Keranjang & 4 Jenis Promo**: Mendukung diskon persentase (`percentage`), nominal tetap (`fixed`), gratis ongkir (`free_shipping`), dan beli 2 gratis 1 (`buy_2_get_1`), lengkap dengan sinkronisasi keranjang *guest* saat login.
- **Checkout & Ongkir Otomatis**: `ShippingServiceInterface` untuk 5 kurir (**JNE, J&T Express, SiCepat, AnterAja, Pos Indonesia**) melalui **RajaOngkir (Komerce API)** dengan *fallback* tarif lokal realistis saat API key belum diisi.
- **Pembayaran Lengkap**:
  1. **Midtrans Snap** (QRIS, VA BCA/BRI/Mandiri, GoPay/DANA/OVO) + webhook SHA-512 idempoten (`/api/webhooks/midtrans`) + simulator lokal saat `MIDTRANS_SERVER_KEY` kosong.
  2. **Transfer Bank Manual** (BCA, BRI, Mandiri) + unggah bukti bayar & verifikasi admin.
  3. **COD (Bayar di Tempat)** dengan biaya layanan dan pelunasan otomatis saat pesanan selesai.
- **Panel Admin (`/admin`)**: Dashboard KPI & grafik penjualan 7 hari, CRUD produk beserta matriks varian ukuran/warna, manajemen pesanan + input resi + cetak label pengiriman, kategori, banner, kode promo, moderasi & balasan ulasan, manajemen pengguna, serta laporan penjualan (Ekspor CSV Excel & Cetak PDF).

---

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| **Backend** | PHP 8.3+, Laravel 13 |
| **Frontend Reaktif** | Livewire 4 |
| **Styling & Tipografi** | Tailwind CSS v4 (`@tailwindcss/vite`), `@tailwindcss/forms`, `@tailwindcss/typography`, Cinzel & Plus Jakarta Sans |
| **Asset Bundler** | Vite 8 |
| **Database** | SQLite (default lokal siap pakai) / MySQL 8+ (Laragon/Produksi) |
| **Payment & Shipping** | Midtrans Snap & RajaOngkir (Komerce API) |
| **Testing** | PHPUnit 12 |

---

## Instalasi Lokal

### 1. Clone & Instal Dependensi
```powershell
git clone https://github.com/Ayries18/Cyleron.git
cd Cyleron
composer install
npm install
```

### 2. Konfigurasi Environment
Secara default, `.env` dapat langsung memakai **SQLite lokal** agar aplikasi berjalan instan tanpa konfigurasi server database tambahan:
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

<details>
<summary>Opsional: Gunakan MySQL (Laragon)</summary>

Buat database bernama `cyleron` di MySQL Laragon, lalu sesuaikan variabel berikut di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cyleron
DB_USERNAME=root
DB_PASSWORD=
```

</details>

### 3. Migrasi, Seeding & Jalankan Server
```powershell
php artisan migrate:fresh --seed
npm run build
php artisan serve
```
Buka **`http://127.0.0.1:8000`** di browser Anda.

---

## Akun Demo & Kode Promo

| Peran | Email | Password | Akses |
| --- | --- | --- | --- |
| **Admin Toko** | `admin@cyleron.id` | `AdminCyleron123!` | Storefront & Panel `/admin` |
| **Pelanggan** | `aris@cyleron.id` | `Customer123!` | Belanja, lacak resi & ulasan |

| Kode Promo | Benefit | Syarat Minimal |
| --- | --- | --- |
| `CYLERON15` | Diskon 15% (maks. Rp50.000) | Min. belanja Rp150.000 |
| `HEMAT30K` | Potongan langsung Rp30.000 | Min. belanja Rp200.000 |
| `ONGKIRFREE` | Gratis ongkir hingga Rp25.000 | Min. belanja Rp150.000 |
| `BELI2GRATIS1` | Item termurah gratis | Min. 3 item di keranjang |

---

## Integrasi Produksi

Lengkapi variabel berikut di `.env` sebelum aplikasi dipublikasikan ke *live server*:

- **Midtrans**: Isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, set `MIDTRANS_IS_PRODUCTION=true`, dan daftarkan endpoint webhook `https://domainanda.com/api/webhooks/midtrans` di dashboard Midtrans.
- **RajaOngkir (Komerce)**: Isi `RAJAONGKIR_API_KEY` dan `RAJAONGKIR_ORIGIN_CITY_ID`.
- **Notifikasi WhatsApp**: Ubah `WHATSAPP_DRIVER=http`, lalu isi `WHATSAPP_API_URL` dan `WHATSAPP_API_TOKEN` (mis. Fonnte/Wablas).
- **Scheduler**: Jalankan `php artisan schedule:work` (atau cron tiap menit) untuk membatalkan pesanan `pending_payment` yang melewati batas waktu 24 jam dan mengembalikan stok varian secara otomatis.

---

## Pengujian

Jalankan seluruh *feature & unit test* PHPUnit dengan perintah:
```powershell
php artisan test --ansi
```
