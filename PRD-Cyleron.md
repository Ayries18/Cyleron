# PRD — Cyleron
## Website Penjualan Baju

**Nama Produk:** Cyleron  
**Jenis:** Website e-commerce fashion (penjualan baju)  
**Versi Dokumen:** 1.0  
**Tanggal:** 8 Desember 2026  
**Pemilik Produk:** Aris (Muhammad Almuwarisin)  
**Status:** Draf untuk pengembangan

---

## 1. Ringkasan Produk

Cyleron adalah website penjualan baju berbasis web untuk brand fashion kasual / streetwear modern. Website ini memungkinkan pelanggan melihat katalog, memilih ukuran dan warna, memesan, membayar, dan melacak pesanan secara mandiri, sementara pemilik toko dapat mengelola produk, stok, pesanan, dan laporan penjualan melalui halaman admin.

**Tagline yang disarankan:** "Wear Your Move"  
**Posisi brand:** Fashion kasual modern untuk anak muda, harga terjangkau, kualitas bahan jelas, dan tampilan website yang bersih dan mudah dipakai di HP.

## 2. Tujuan Produk

1. Menjual baju secara online tanpa bergantung pada marketplace.
2. Memberikan pengalaman belanja yang cepat, jelas, dan aman.
3. Memudahkan pemilik mengelola produk, stok, dan pesanan dalam satu tempat.
4. Membangun identitas brand Cyleron yang mudah diingat dan dipercaya.
5. Mencapai penjualan awal yang stabil dalam 3 bulan pertama setelah peluncuran.

## 3. Target Pengguna

### 3.1 Pelanggan (Pembeli)
- Usia 18–30 tahun, pelajar, mahasiswa, dan pekerja muda.
- Terbiasa belanja online lewat HP.
- Mengutamakan model, harga, ukuran yang tersedia, dan ulasan pembeli lain.
- Membayar dengan QRIS, transfer bank, atau e-wallet.

### 3.2 Pemilik / Admin Toko
- Mengelola produk, stok, harga, dan promo.
- Memproses pesanan dari "baru" sampai "selesai".
- Melihat laporan penjualan harian, mingguan, dan bulanan.

### 3.3 Pengunjung (Guest)
- Bisa melihat katalog dan detail produk tanpa login.
- Wajib login / isi data saat checkout.

## 4. Ruang Lingkup

### 4.1 Termasuk dalam Versi 1 (MVP)
- Katalog produk dengan filter dan pencarian
- Detail produk dengan pilihan ukuran, warna, dan stok
- Keranjang belanja
- Checkout dengan ongkir otomatis
- Pembayaran QRIS, transfer bank, dan e-wallet
- Akun pengguna dan riwayat pesanan
- Wishlist
- Ulasan produk
- Kode promo / diskon
- Halaman admin lengkap
- Notifikasi pesanan via WhatsApp / email

### 4.2 Tidak Termasuk dalam Versi 1
- Aplikasi Android / iOS native
- Fitur try-on virtual / AR
- Program reseller / dropship otomatis
- Integrasi marketplace (Shopee, Tokopedia)
- Live chat dengan CS otomatis (chatbot AI)
- Fitur lelang / flash sale real-time

Fitur di atas dapat ditambahkan pada Versi 2 setelah MVP stabil.

## 5. Halaman dan Fitur Utama

### 5.1 Beranda (Homepage)
- Banner / hero koleksi terbaru dengan tombol "Belanja Sekarang"
- Kategori produk (Kaos, Hoodie, Kemeja, Celana, Aksesoris)
- Produk terlaris dan produk terbaru
- Banner promo
- Keunggulan toko: pengiriman cepat, pembayaran aman, retur mudah
- Testimoni pelanggan
- Footer: tentang, bantuan, kontak, media sosial

**Kriteria penerimaan:**
- Halaman terbuka < 3 detik di koneksi normal.
- Banner dan produk tampil rapi di HP dan laptop.

### 5.2 Katalog Produk
- Daftar produk dalam bentuk grid dengan foto, nama, harga, dan harga coret jika diskon.
- Filter: kategori, ukuran, warna, rentang harga, ketersediaan stok.
- Urutkan: terbaru, harga termurah, harga termahal, terlaris.
- Pencarian berdasarkan nama produk.
- Pagination / load more.

**Kriteria penerimaan:**
- Filter langsung mengubah hasil tanpa reload penuh yang lambat.
- Produk yang stoknya habis tetap tampil dengan label "Habis" dan tombol beli tidak aktif.

### 5.3 Detail Produk
- Galeri foto produk (minimal 3 foto: depan, belakang, detail bahan).
- Nama, harga, diskon, deskripsi bahan dan perawatan.
- Pilihan ukuran (S, M, L, XL, XXL) dan warna.
- Stok per ukuran dan warna.
- Tabel ukuran (size chart).
- Tombol "Tambah ke Keranjang" dan "Beli Sekarang".
- Rekomendasi "Sering Dibeli Bersama".
- Ulasan dan rating (bintang 1–5) dengan foto dari pembeli.
- Bagikan produk ke WhatsApp / media sosial.

**Kriteria penerimaan:**
- Ukuran yang stoknya 0 tidak bisa dipilih.
- Harga berubah jika ada varian harga berbeda.
- Ulasan hanya bisa ditulis oleh pembeli yang pesanannya sudah selesai.

### 5.4 Keranjang Belanja
- Daftar produk, foto, ukuran, warna, jumlah, harga satuan, dan subtotal.
- Ubah jumlah, hapus item.
- Kode promo.
- Ringkasan: subtotal, ongkir (dihitung setelah alamat dipilih), total bayar.
- Tombol lanjut ke checkout.

### 5.5 Checkout
- Data pembeli: nama, nomor HP / WhatsApp, alamat lengkap, provinsi, kota, kode pos.
- Pilihan kurir dan layanan (JNE, J&T, SiCepat, AnterAja, Pos Indonesia) dengan ongkir otomatis.
- Pilihan pembayaran: QRIS, transfer bank (BCA, BRI, Mandiri), e-wallet (DANA, GoPay, OVO).
- Ringkasan pesanan sebelum bayar.
- Konfirmasi pesanan dan nomor pesanan.

**Kriteria penerimaan:**
- Ongkir dihitung otomatis berdasarkan berat produk dan kota tujuan.
- Pesanan tidak bisa dibuat jika alamat atau pembayaran belum dipilih.
- Setelah bayar, pelanggan menerima nomor pesanan dan status "Menunggu Pembayaran" / "Diproses".

### 5.6 Pembayaran
- Integrasi payment gateway (disarankan: Midtrans atau Xendit).
- QRIS tampil sebagai kode QR dengan batas waktu bayar.
- Transfer bank tampil dengan nomor rekening dan batas waktu bayar.
- Status pembayaran diperbarui otomatis setelah pembayaran berhasil.
- Upload bukti bayar sebagai cadangan jika pembayaran manual.

### 5.7 Akun Pengguna
- Daftar / login dengan email dan password, atau login dengan Google.
- Profil: nama, nomor HP, alamat tersimpan (bisa lebih dari satu).
- Riwayat pesanan dengan status: Menunggu Pembayaran, Diproses, Dikirim, Selesai, Dibatalkan.
- Lacak pesanan dengan nomor resi.
- Wishlist.
- Ganti password dan keluar akun.

### 5.8 Ulasan dan Rating
- Rating bintang 1–5 dan komentar.
- Upload foto produk yang diterima.
- Admin dapat membalas ulasan.
- Ulasan buruk tidak dihapus, kecuali mengandung kata kasar / spam.

### 5.9 Kode Promo
- Jenis promo: potongan persen, potongan nominal, gratis ongkir, beli 2 gratis 1.
- Batas pemakaian, tanggal berlaku, dan minimal belanja.
- Kode hanya bisa dipakai satu kali per pesanan.

### 5.10 Halaman Admin
- Dashboard: total penjualan hari ini, pesanan baru, produk terlaris, grafik penjualan.
- Kelola produk: tambah, edit, hapus, foto, harga, stok per ukuran/warna.
- Kelola kategori dan banner.
- Kelola pesanan: lihat detail, ubah status, input nomor resi, cetak label pengiriman.
- Kelola promo dan ulasan.
- Laporan: penjualan harian, mingguan, bulanan, produk terlaris, dan ekspor ke Excel / PDF.
- Kelola pengguna dan admin lain.

**Kriteria penerimaan:**
- Hanya admin yang sudah login yang bisa membuka halaman admin.
- Perubahan stok di admin langsung terlihat di katalog.

## 6. User Stories (Contoh)

1. Sebagai pembeli, saya ingin mencari kaos hitam ukuran L, agar saya cepat menemukan produk yang saya mau.
2. Sebagai pembeli, saya ingin melihat stok ukuran yang tersedia, agar saya tidak kecewa setelah checkout.
3. Sebagai pembeli, saya ingin membayar dengan QRIS, agar saya tidak perlu transfer manual.
4. Sebagai pembeli, saya ingin melacak pesanan dengan nomor resi, agar saya tahu barang saya sudah sampai di mana.
5. Sebagai admin, saya ingin mengubah status pesanan menjadi "Dikirim" dan memasukkan nomor resi, agar pembeli bisa melacaknya.
6. Sebagai admin, saya ingin melihat produk mana yang paling laris bulan ini, agar saya tahu stok apa yang harus ditambah.

## 7. Struktur Database (Garis Besar)

### Tabel Utama
- **users:** id, nama, email, password, nomor HP, peran (customer/admin), tanggal daftar
- **addresses:** id, user_id, label alamat, nama penerima, nomor HP, alamat, kota, provinsi, kode pos, alamat utama
- **categories:** id, nama, slug, deskripsi, gambar
- **products:** id, kategori_id, nama, slug, deskripsi, bahan, harga, harga_diskon, berat, status aktif, tanggal dibuat
- **product_images:** id, produk_id, url gambar, urutan
- **product_variants:** id, produk_id, ukuran, warna, stok, harga tambahan
- **carts:** id, user_id, produk_id, varian_id, jumlah
- **orders:** id, user_id, nomor pesanan, alamat pengiriman, kurir, layanan, ongkir, subtotal, diskon, total bayar, metode bayar, status bayar, status pesanan, nomor resi
- **order_items:** id, order_id, produk_id, varian_id, nama produk, ukuran, warna, jumlah, harga satuan
- **payments:** id, order_id, metode, bukti bayar, status, tanggal bayar
- **promos:** id, kode, jenis, nilai, minimal belanja, tanggal mulai, tanggal berakhir, batas pakai
- **reviews:** id, user_id, produk_id, order_id, rating, komentar, foto, tanggal
- **wishlists:** id, user_id, produk_id

## 8. Teknologi yang Disarankan

**Pilihan utama (sesuai pengalaman pemilik):**
- Backend: Laravel 11/12, PHP 8.3
- Frontend: Blade + Tailwind CSS, JavaScript
- Database: MySQL
- Penyimpanan foto: local storage / cloud storage
- Payment gateway: Midtrans / Xendit
- Ongkir: RajaOngkir
- Hosting: VPS / shared hosting dengan SSL

**Alternatif cepat:**
- WordPress + WooCommerce (lebih cepat, kontrol lebih terbatas)
- Shopify (paling cepat, biaya bulanan, kontrol terbatas)

**Alasan memilih Laravel:**
- Pemilik sudah terbiasa dengan Laravel dari proyek Read-Assist.
- Mudah dikembangkan, aman, dan cocok untuk admin yang kompleks.

## 9. Desain dan Branding

- **Nama:** Cyleron
- **Gaya:** Modern, minimalis, streetwear
- **Warna utama:** Charcoal `#1F2937`, Putih `#FFFFFF`, Abu-abu terang `#F3F4F6`
- **Warna aksen:** Oranye `#F97316` atau Teal `#0D9488` (pilih satu)
- **Font:** Sans-serif modern, contoh: Inter / Poppins
- **Logo:** Teks "CYLERON" dengan huruf tebal dan simbol sederhana (contoh: panah / garis gerak)
- **Foto produk:** Latar polos, pencahayaan terang, model dengan pose natural
- **Tampilan:** Mobile-first, karena mayoritas pembeli memakai HP

## 10. Persyaratan Non-Fungsional

- **Kecepatan:** Halaman utama terbuka < 3 detik, katalog < 2 detik setelah cache.
- **Keamanan:** Password di-hash, pembayaran lewat gateway resmi, proteksi CSRF dan XSS, admin hanya bisa diakses setelah login.
- **Ketersediaan:** Website bisa diakses 24 jam, uptime target 99%.
- **Skalabilitas:** Mampu menangani 1.000 produk dan 10.000 pesanan per bulan pada tahap awal.
- **SEO:** Judul, deskripsi, dan URL produk ramah mesin pencari.
- **Responsif:** Tampil rapi di HP, tablet, dan laptop.
- **Backup:** Database dibackup otomatis setiap hari.

## 11. Alur Pesanan (Order Flow)

1. Pembeli melihat katalog dan memilih produk.
2. Pembeli memilih ukuran dan warna, lalu tambah ke keranjang.
3. Pembeli checkout, isi alamat, pilih kurir dan pembayaran.
4. Pembeli membayar lewat QRIS / transfer / e-wallet.
5. Sistem mengubah status menjadi "Diproses".
6. Admin menyiapkan barang, mengubah status menjadi "Dikirim", dan memasukkan nomor resi.
7. Pembeli melacak pesanan dan menerima barang.
8. Pembeli mengonfirmasi penerimaan, status menjadi "Selesai".
9. Pembeli dapat menulis ulasan.

## 12. KPI (Ukuran Keberhasilan)

- 500 pengunjung unik per bulan dalam 3 bulan pertama
- Rasio konversi (pengunjung menjadi pembeli) minimal 2%
- Rata-rata nilai pesanan minimal Rp150.000
- Waktu proses pesanan dari bayar sampai dikirim maksimal 1x24 jam
- Rating toko minimal 4.5 dari 5
- Tingkat pengembalian barang (retur) di bawah 3%

## 13. Rencana Pengembangan (Milestone)

**Minggu 1–2: Perencanaan dan Desain**
- Finalisasi nama, logo, warna, dan kategori produk
- Wireframe dan mockup halaman utama, katalog, detail, checkout, dan admin

**Minggu 3–5: Pengembangan MVP**
- Autentikasi, katalog, detail produk, keranjang, checkout
- Payment gateway dan ongkir
- Halaman admin dasar

**Minggu 6: Pengujian**
- Uji semua alur pesanan, pembayaran, dan admin
- Perbaiki bug, uji di HP dan laptop

**Minggu 7: Peluncuran**
- Upload 20–30 produk awal dengan foto
- Soft launch ke teman dan media sosial
- Pantau pesanan pertama dan perbaiki cepat

**Setelah Peluncuran (Versi 2):**
- Fitur flash sale, program member, dan integrasi marketplace

## 14. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Foto produk kurang menarik | Pembeli tidak tertarik | Foto dengan model, latar polos, pencahayaan bagus |
| Stok tidak akurat | Pesanan dibatalkan | Stok per varian, update otomatis saat checkout |
| Pembayaran gagal | Kehilangan penjualan | Payment gateway resmi, batas waktu bayar jelas |
| Ongkir salah hitung | Kerugian toko | RajaOngkir, berat produk diisi dengan benar |
| Website lambat | Pengunjung pergi | Optimasi gambar, cache, hosting yang memadai |

## 15. Keputusan yang Masih Perlu Dipastikan

1. Warna aksen final: Oranye atau Teal?
2. Payment gateway final: Midtrans atau Xendit?
3. Kurir awal: JNE, J&T, SiCepat, atau semuanya?
4. Kategori produk awal: mulai dari Kaos dan Hoodie saja, atau langsung lengkap?
5. Apakah ada fitur COD pada peluncuran awal?

---

*Dokumen ini adalah PRD Versi 1.0 untuk Cyleron. Setelah keputusan pada Bagian 15 dipastikan, dokumen dapat diperbarui ke Versi 1.1 sebelum pengembangan dimulai.*
