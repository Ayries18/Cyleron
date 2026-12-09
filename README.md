# Cyleron — Website Toko Baju Streetwear Modern

**Tagline:** *Wear Your Move*  
Dibangun dengan **Laravel + Livewire + Tailwind CSS v4 + MySQL/SQLite** sesuai [PRD-Cyleron.md](PRD-Cyleron.md).

## Fitur Utama (MVP)
- **Storefront Mobile-First**: Beranda editorial, Katalog real-time (Livewire) dengan filter kategori, ukuran, warna, rentang harga, stok tersedia, pencarian & pengurutan.
- **Detail Produk**: Galeri 3 foto, pemilih swatch warna & pill ukuran (varian habis otomatis nonaktif), Size Chart modal, sticky mobile buy bar, Wishlist, bagikan ke WhatsApp, rekomendasi produk, dan Ulasan Pembeli terverifikasi.
- **Keranjang & Promo**: Dukungan 4 jenis promo (`percentage`, `fixed`, `free_shipping`, `buy_2_get_1`) + penggabungan keranjang guest saat login.
- **Checkout & Ongkir Otomatis**: `ShippingServiceInterface` untuk 5 kurir (**JNE, J&T, SiCepat, AnterAja, Pos Indonesia**) melalui **RajaOngkir (Komerce API)** dengan fallback tarif lokal realistis saat key belum diisi.
- **Pembayaran Lengkap**:
  1. **Midtrans Snap** (QRIS, VA BCA/BRI/Mandiri, GoPay/DANA/OVO) + webhook SHA-512 idempoten (`/api/webhooks/midtrans`) + simulator lokal saat `MIDTRANS_SERVER_KEY` kosong.
  2. **Transfer Bank Manual** (BCA, BRI, Mandiri) + unggah bukti bayar & verifikasi admin.
  3. **COD (Bayar di Tempat)** dengan biaya layanan & pelunasan otomatis saat pesanan dikonfirmasi selesai.
- **Panel Admin (`/admin`)**: Dashboard KPI + grafik penjualan 7 hari, CRUD produk & matriks varian ukuran/warna, manajemen pesanan + input resi + cetak label pengiriman, kategori, banner, promo, moderasi & balasan ulasan, pengguna, serta laporan penjualan (Ekspor CSV Excel & Cetak PDF).

---

## Akun Demo Lokal
- **Admin Toko:** `admin@cyleron.id` / `AdminCyleron123!`
- **Pelanggan:** `aris@cyleron.id` / `Customer123!`

## Kode Promo Demo
- `CYLERON15` — Diskon 15% (min. Rp150.000, maks. Rp50.000)
- `HEMAT30K` — Potongan Rp30.000 (min. Rp200.000)
- `ONGKIRFREE` — Gratis Ongkir hingga Rp25.000 (min. Rp150.000)
- `BELI2GRATIS1` — Beli 2 Gratis 1 (min. 3 item di keranjang)

---

## Menjalankan di Laragon Lokal

1. **Aktifkan MySQL Laragon** (opsional — saat ini `.env` memakai SQLite lokal agar langsung berjalan tanpa servis MySQL; untuk beralih ke MySQL Laragon, jalankan servis MySQL di Laragon, buat database `cyleron`, dan ubah `.env`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cyleron
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. **Migrasi & Seed Data Awal**:
   ```powershell
   php artisan migrate:fresh --seed
   ```
3. **Build Asset & Jalankan Server**:
   ```powershell
   npm run build
   php artisan serve
   ```
   Akses di `http://localhost:8000`.

## Konfigurasi Integrasi Produksi (`.env`)
- **Midtrans**: Isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=true`, lalu daftarkan URL webhook `https://domainanda.com/api/webhooks/midtrans` di dashboard Midtrans.
- **RajaOngkir (Komerce)**: Isi `RAJAONGKIR_API_KEY` dan `RAJAONGKIR_ORIGIN_CITY_ID`.
- **WhatsApp Notifikasi**: Ubah `WHATSAPP_DRIVER=http`, isi `WHATSAPP_API_URL` & `WHATSAPP_API_TOKEN` (mis. Fonnte/Wablas).
- **Scheduler & Queue**: Jalankan `php artisan schedule:work` (atau cron tiap menit) untuk membatalkan pesanan `pending_payment` yang melewati batas waktu 24 jam dan mengembalikan stok varian otomatis.
