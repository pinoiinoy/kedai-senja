# Sistem Kedai Kopi Senja

UKK RPL 2026/2027 | Soal 3 Varian C (Kafe) | Kode KM 3063

Repositori: https://github.com/pinoiinoy/kedai-senja

---

## 1. Ringkasan

Sistem Kedai Kopi Senja adalah aplikasi pemesanan dan pengelolaan stok untuk kafe milik Kak Rani. Penggunanya ada tiga: **Kasir** dan **Manajer** memakai web desktop, sedangkan **Pelanggan** direncanakan memakai APK Android.

> **Status:** web Kasir dan web Manajer **sudah dibuat**. Aplikasi Android Pelanggan dan REST API **tidak dikerjakan** karena keterbatasan waktu. Bila nanti dikerjakan, aplikasi akan dibuat dengan **Ionic** (dengan Capacitor untuk APK).

Masalah utama klien adalah pesanan yang masih ditulis di kertas (sering tertukar atau hilang) dan stok yang baru dihitung setelah kedai tutup, sehingga pesanan kadang sudah diterima padahal bahannya habis.

**Web Kasir** dipakai untuk membuat pesanan multi item, mencatat pembayaran Tunai atau QRIS, mencetak struk, menggeser status pesanan, membatalkan pesanan, melihat daftar menu, dan mereset password pelanggan. Saat pesanan disimpan, sistem menghitung kebutuhan bahan gabungan dari seluruh item, menolak pesanan bila stok kurang, lalu memotong stok sesuai resep dalam satu transaksi database.

**Web Manajer** dipakai untuk mengelola menu, resep, bahan baku, dan stok masuk, memantau bahan menipis lewat dashboard, serta melihat laporan penjualan per menu, import csv seperti (bahan,menu,resep), bahan menipis, serta HPP dan margin per menu. Harga bahan diperbarui lewat layanan Supplier eksternal memakai API dan API Key.

> **Peran eksternal:** Supplier merupakan pihak pemasok bahan baku, sedangkan Layanan Supplier (API) merupakan layanan eksternal untuk memperoleh data harga bahan. Keduanya bukan pengguna internal yang login ke aplikasi.

## 2. Teknologi

| Bagian | Teknologi | Alasan singkat |
| :-- | :-- | :-- |
| Server | Laravel 12, PHP 8.2+ | Routing, validasi, transaksi database, dan autentikasi sesi sudah tersedia |
| Tampilan web (Kasir & Manajer) | Laravel Blade + Tailwind CSS 4 | Halaman dirender di server; styling cepat dengan utility class |
| Build frontend | Vite 7 + `laravel-vite-plugin` + `@tailwindcss/vite` | Mengompilasi CSS dan JS |
| JavaScript | JS biasa + Axios | Keranjang pesanan (halaman Buat Pesanan) dan form resep |
| Database | MySQL (relasional) | Data saling berelasi: menu, resep, bahan, pesanan, stok |
| Integrasi Supplier | Laravel HTTP Client | Memanggil layanan harga bahan dengan header API Key dan batas waktu 5 detik |
| Pengujian | PHPUnit 11 (SQLite in-memory) | Feature test di `tests/Feature` |
| REST API | Tidak ada | Tidak dibuat karena APK tidak dikerjakan (Laravel Sanctum sudah terpasang tetapi belum dipakai) |
| APK Pelanggan | Tidak dibuat. Rencana: Ionic + Capacitor | Satu basis kode web yang dibungkus menjadi APK Android |

## 3. Aset dan Letak File CSS (Tailwind)

### Aset yang dipakai

| Aset | Sumber | Letak |
| :-- | :-- | :-- |
| Font Inter (400 dan 600) | Google Fonts lewat CDN | `resources/views/layouts/partials/head.blade.php` |
| Data awal CSV | Berkas dari soal | `database/seeders/data/` |
| Ikon / gambar | Tidak ada pustaka ikon atau gambar; hanya emoji 🔄 pada tombol sinkronisasi, dan `public/favicon.ico` masih kosong | `resources/views/manajer/bahan-baku/index.blade.php` |

Palet warna (ditulis langsung sebagai nilai Tailwind): latar `#f8f5f1`, cokelat utama `#6f4424`, krem `#f0e4d8`, garis tepi `#e0dad4`, teks `#261e1a`, teks redup `#7d736c`, sukses `#2e7d32`, bahaya `#c0392b`.

### Letak file CSS

Tailwind CSS 4 dipakai **tanpa `tailwind.config.js`**; konfigurasi ada di dalam CSS.

| Berkas | Peran |
| :-- | :-- |
| `resources/css/app.css` | Berkas CSS utama: `@import 'tailwindcss'`, daftar `@source`, dan `@theme` |
| `vite.config.js` | Mendaftarkan plugin Tailwind dan Laravel Vite |
| `resources/js/app.js` | Entry JavaScript |
| `resources/views/layouts/partials/head.blade.php` | Memuat CSS lewat `@vite` dan tautan font |
| `public/build/assets/app-*.css` | Hasil build (`npm run build`); tidak ikut di Git |

Class Tailwind ditulis langsung di berkas Blade pada folder berikut:

| Letak | Isi |
| :-- | :-- |
| `resources/views/layouts/` | `kasir`, `manajer`, `staf-auth`, `partials/sidebar` |
| `resources/views/components/ui/` | `button`, `card`, `field` |
| `resources/views/auth/` | `login` |
| `resources/views/kasir/` | `dashboard`, `menu`, `password`, `reset-password`, `pesanan/*` |
| `resources/views/manajer/` | `dashboard`, `laporan`, `stok-masuk`, `password`, `menu/*`, `bahan-baku/*` |

Catatan: `app.css` mengatur font tema Instrument Sans, tetapi layout Kasir dan Manajer menimpanya dengan Inter. `welcome.blade.php` adalah halaman bawaan Laravel yang belum diganti.

## 4. Alur Kasir dan Alur Manajer

### Alur Kasir

1. Login di `/login`, lalu diarahkan ke dashboard Kasir yang menampilkan daftar pesanan per status.
2. Buka **Buat Pesanan**, pilih menu dan jumlah, pilih nomor meja (1-10) dan metode pembayaran (Tunai atau QRIS).
3. Sistem memeriksa resep dan stok gabungan. Bila bahan kurang, pesanan ditolak beserta pesan bahan yang kurang. Bila cukup, pesanan berstatus **Baru** tersimpan dan stok terpotong sesuai resep.
4. Di halaman detail, Kasir menggeser status satu tahap: Baru → Diproses → Selesai (tidak boleh loncat).
5. Kasir mencatat pembayaran (Tunai: uang diterima dan kembalian; QRIS: dikonfirmasi manual), lalu mencetak struk.
6. Pesanan hanya bisa **dibatalkan** oleh Kasir saat berstatus Baru; stok dikembalikan. Status pembayaran tidak memengaruhi pembatalan. Setelah Diproses, pesanan tidak bisa dibatalkan.
7. Bila pelanggan lupa password, Kasir membuka **Reset Password Pelanggan**, memasukkan nomor HP, dan menyampaikan password sementara yang tampil satu kali.

### Alur Manajer

1. Login di `/login`, lalu diarahkan ke dashboard Manajer (ringkasan dan daftar bahan menipis).
2. Untuk bahan menipis, Manajer dapat menulis **catatan restok**.
3. Di **Kelola Bahan Baku**, Manajer menambah atau mengubah bahan dan mengatur batas minimum, serta menekan **Sinkronisasi Harga Supplier**.
4. Di **Kelola Menu**, Manajer menambah, mengubah, atau menonaktifkan menu, lalu mengatur **resep** (banyak bahan dengan takaran).
5. Saat barang datang, Manajer mencatatnya di **Catat Stok Masuk**.
6. Di **Laporan**, Manajer membuka tab Penjualan per Menu (dengan filter tanggal), Bahan Menipis, atau Margin per Menu.

## 5. Fitur Kasir dan Fitur Manajer

### Fitur Kasir

| Fitur | Penjelasan |
| :-- | :-- |
| Daftar pesanan | Tab Baru, Diproses, Selesai, Dibatalkan |
| Buat pesanan | Keranjang multi menu, nomor meja 1-10, metode Tunai atau QRIS |
| Validasi stok | Kebutuhan bahan dijumlahkan antar item; ditolak bila kurang; menu tanpa resep atau nonaktif tidak bisa dipesan |
| Struk | Subtotal, service 5%, pajak 10% dihitung setelah service, total; harga satuan disalin ke detail pesanan sehingga struk lama tidak berubah |
| Status berjenjang | Hanya maju satu tahap; setiap perubahan tercatat di log |
| Pembatalan | Hanya saat Baru dan hanya oleh Kasir; stok kembali; setelah Diproses tidak bisa dibatalkan |
| Pembayaran | Tunai dengan kembalian; QRIS dikonfirmasi manual |
| Daftar menu | Status Aktif, Habis, Tidak Aktif; tanpa resep, HPP, margin |
| Reset password pelanggan | Password sementara acak, wajib diganti pelanggan saat login berikutnya |
| Ganti password | Minimal 8 karakter |

### Fitur Manajer

| Fitur | Penjelasan |
| :-- | :-- |
| Dashboard | Total menu, bahan, bahan menipis, total pesanan, tabel bahan menipis, catatan restok |
| Kelola bahan baku | Nama tidak boleh ganda, batas minimum per bahan, satuan terkunci selama dipakai resep |
| Sinkronisasi harga Supplier | Harga dari layanan eksternal memakai API Key |
| Kelola menu | Tambah, ubah, nonaktifkan; menu berresep atau berriwayat pesanan tidak bisa dihapus |
| Kelola resep | Satu menu satu resep, multi bahan |
| Catat stok masuk | Menambah stok dan menyimpan riwayat |
| Laporan | Penjualan per menu, bahan menipis, HPP dan margin per menu |
| Hak akses | Halaman Manajer ditolak (403) untuk peran lain, termasuk lewat alamat langsung; Manajer tidak membuat pesanan, tidak mengubah statusnya, dan tidak membatalkannya (403) |
| Ganti password | Minimal 8 karakter |

## 6. Cara Menjalankan Server

Langkah ini dibuat untuk perangkat: **Windows** (PHP 8.2+, Composer, MySQL/MariaDB, Node.js, npm).

1. Clone repositori dan masuk ke foldernya: `git clone https://github.com/pinoiinoy/kedai-senja.git` lalu `cd kedai-senja`.
2. Instal dependensi: `composer install` lalu `npm install`.
3. Salin berkas konfigurasi: `Copy-Item .env.example .env` (PowerShell) atau `cp .env.example .env`, lalu `php artisan key:generate`.
4. Isi konfigurasi di `.env`:
   - koneksi database: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=kedaisenja`, `DB_USERNAME=root`, `DB_PASSWORD=`
   - alamat layanan Supplier: `LAYANAN_URL=` (isi alamat dasar layanan)
   - API Key Supplier: `LAYANAN_API_KEY=` (isi kunci milikmu)

   **Keamanan:** isi dengan konfigurasi lokal milikmu. Jangan menaruh API Key asli di README publik atau mengunggahnya ke Git. `.env` sudah masuk `.gitignore`. Catatan: `.env.example` belum memuat dua baris `LAYANAN_*`; tambahkan sendiri.
5. Siapkan database: `CREATE DATABASE kedaisenja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
6. Jalankan migrasi: `php artisan migrate`
7. Impor data awal CSV (bahan, menu, resep): dilakukan oleh seeder lewat `php artisan db:seed` (membaca `database/seeders/data/`).
8. Jalankan seeder akun dan data demo: `php artisan db:seed --class=KasirSeeder` lalu `php artisan db:seed --class=DemoStokSeeder`
9. Bangun aset dan jalankan server: `npm run build`, lalu `php artisan serve`

Alamat server setelah berjalan: `http://127.0.0.1:8000` (halaman login: `/login`).

Pengujian otomatis: `php artisan test`.

## 7. Cara Memasang APK

**Tidak tersedia.** Aplikasi Android Pelanggan tidak dibuat karena keterbatasan waktu, sehingga folder `/apk` tidak ada.

Rencana bila dikerjakan: aplikasi dibuat dengan **Ionic + Capacitor** (`npx cap add android`, `npx cap sync android`, lalu build APK lewat Android Studio), memanggil REST API Laravel yang diamankan dengan token Sanctum. Pada HP fisik, alamat server memakai IP komputer (misalnya `http://192.168.x.x:8000`), bukan `localhost`.

## 8. Akun Uji

| Peran | Platform | Username / No. HP | Password |
| :-- | :-- | :-- | :-- |
| Kasir | Web | `kasir` | `Senja123!` |
| Manajer | Web | `manajer` | `Senja123!` |
| Pelanggan | APK | Tidak tersedia (APK tidak dibuat) | - |

Password di atas hanya untuk keperluan uji. Data pelanggan contoh (mis. `081234567890`, password `password123`) ikut tersimpan oleh seeder, tetapi belum ada aplikasi untuk login.

## 9. Letak Berkas

| Berkas | Letak |
| :-- | :-- |
| Migrasi | `database/migrations/` |
| Impor data awal CSV | `database/seeders/data/` (dibaca oleh `BahanBakuSeeder`, `MenuSeeder`, `ResepSeeder`; bantu: `database/seeders/Concerns/`) |
| Seeder (akun staf & data demo) | `database/seeders/` (`ManagerSeeder`, `KasirSeeder`, `PelangganSeeder`, `DemoStokSeeder`) |
| Rute web | `routes/web.php` |
| Controller Kasir / Manajer | `app/Http/Controllers/Kasir/`, `app/Http/Controllers/Manajer/` |
| Middleware hak akses | `app/Http/Middleware/` |
| Tampilan (Blade) | `resources/views/` |
| CSS Tailwind | `resources/css/app.css` |
| Pengujian | `tests/Feature/` |
| ERD | `/docs/erd` (belum ditambahkan) |
| Diagram UML | `/docs/uml` (belum ditambahkan) |
| File APK | `/apk` (tidak ada) |

Perintah menjalankan seeder data demo: `php artisan db:seed --class=DemoStokSeeder`

Seeder data demo hanya mengatur **stok Susu UHT menjadi 300 ml (0,3 liter)**. Seeder ini tidak membuat pesanan dan aman dijalankan ulang.

## 10. Keputusan Implementasi

| Hal | Keputusan |
| :-- | :-- |
| Aturan format nomor HP | Hanya angka, boleh diawali `+`, 10 sampai 15 digit; awalan `62` diubah menjadi `0` saat reset password agar satu nomor tidak punya beberapa format |
| Cara menyimpan harga agar struk lama tidak berubah | Harga jual disalin ke kolom `harga_satuan` pada `detail_pesanan` saat pesanan dibuat |
| Cara mencocokkan nama bahan salah ketik di resep.csv | Normalisasi huruf kecil dan spasi tunggal, lalu kecocokan terdekat dengan `similar_text` berambang 80% |
| Penanganan bahan di resep.csv yang tidak terdaftar di bahan.csv | Tidak diimpor (sesuai soal) dan dicatat sebagai peringatan di log aplikasi (`storage/logs/laravel.log`) |
| Normalisasi satuan di bahan.csv | kg → g (×1000), liter → ml (×1000), g, ml, pcs tetap; harga per satuan dibagi faktor yang sama. Satuan tidak dikenal dilewati dan dicatat di log |
| Batas minimum awal bahan setelah impor | **Menyimpang dari soal:** diambil dari kolom `batas_minimum` di `bahan.csv` (kosong dianggap 0), bukan selalu 0 |
| Password sementara saat reset oleh Kasir | Dibuat acak 12 karakter tanpa simbol dan ditampilkan satu kali kepada Kasir |
| Biaya | Service 5% dari subtotal; pajak 10% dari (subtotal + service); keduanya dibulatkan ke rupiah |
| Perhitungan stok | Dihitung dalam bilangan bulat (per seperseratus) agar tidak terjadi galat pecahan; pesanan disimpan dalam transaksi dengan penguncian baris |
| Bahan menipis | Stok ≤ batas minimum, atau stok kurang dari takaran satu porsi pada resep |
| Status pesanan | Baru → Diproses → Selesai; tidak boleh loncat |
| Pembatalan pesanan | Hanya oleh Kasir dan hanya saat status Baru; stok kembali. Status pembayaran hanya dicatat dan tidak memengaruhi pembatalan, karena penerimaan uang terjadi di luar sistem. Setelah Diproses tidak dapat dibatalkan |
| Pembayaran | Hanya dicatat; penerimaan uang terjadi di luar sistem; QRIS dikonfirmasi manual tanpa Payment Gateway |
| Penghapusan data | Menu berresep atau berriwayat pesanan tidak dihapus; gunakan status Tidak Tersedia |
| Tabel Supplier / pengadaan | Fitur pengadaan dan tabel supplier lokal dihapus (migrasi `drop_pengadaan_and_supplier_tables`); Supplier hanya diakses sebagai layanan harga |

## 11. Lembar Self-Check

Klaim di bawah mencerminkan kondisi proyek per 24 November 2026.

| No | Butir penerimaan | Klaim (Ya/Tidak) | Langkah uji singkat |
| :-: | :-- | :-: | :-- |
| 1 | Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran) | Ya | Manajer: tambah bahan dengan nama yang sudah ada (ditolak); nonaktifkan menu; atur resep dengan 2 bahan atau lebih |
| 2 | Pencatatan stok masuk; batas minimum per bahan diatur Manajer dan daftar bahan menipis langsung mengikutinya | Ya | Catat stok masuk; ubah batas minimum bahan; cek dashboard Manajer |
| 3 | Pesanan dengan beberapa item; stok berkurang sesuai resep × jumlah porsi; menu tanpa resep atau nonaktif tidak dapat dipesan | Ya | Kasir buat pesanan 2 menu, bandingkan stok sebelum dan sesudah; menu tanpa resep atau nonaktif tampil tidak tersedia |
| 4 | Pesanan ditolak bila bahan tidak cukup, kebutuhan gabungan antar item dihitung benar **(butir inti)** | Ya | Setelah DemoStokSeeder (Susu UHT 300 ml), pesan beberapa menu berbahan susu hingga total kebutuhan melebihi 300 ml; pesanan ditolak dan stok tidak berubah |
| 5 | Menu otomatis berstatus Habis bila bahan tidak cukup untuk 1 porsi | Ya | Kurangi stok satu bahan di bawah takaran satu porsi; menu tampil Habis di Daftar Menu Kasir |
| 6 | Status pesanan berjenjang, loncat ditolak; batal hanya saat Baru, hanya oleh Kasir, dan stok kembali | Ya | Coba loncat status (ditolak); batalkan pesanan Baru dan cek stok kembali; pesanan Baru yang sudah dicatat lunas tetap bisa dibatalkan; pesanan Diproses tidak bisa dibatalkan; login Manajer lalu buka halaman ubah status atau batal (403) |
| 7 | Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga jual menu diubah **(butir inti)** | Ya | Buat pesanan, cek struk; ubah harga menu di Manajer; struk lama tetap |
| 8 | HPP dan margin per menu dari resep | Ya | Manajer: Laporan, tab Margin per Menu |
| 9 | Laporan penjualan per menu, bahan menipis, margin per menu; hak akses sesuai peran | Ya | Buka tiga tab laporan; login Kasir lalu akses `/manajer/laporan` (403); Kasir tidak melihat resep, HPP, margin; Manajer tidak punya halaman buat pesanan |
| 10 | Data awal CSV: satuan dinormalkan, nama bahan salah ketik di resep dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0 | Tidak | Tiga dari empat bagian berjalan, tetapi batas minimum awal diisi dari kolom CSV, bukan 0 (lihat bagian 10) |
| 11 | Integrasi Supplier (dengan API key), fallback harga terakhir + tanggal | Tidak | Sinkronisasi dengan API Key dan fallback ke harga tersimpan sudah dibuat, tetapi pesan peringatan dan tanggal pembaruan harga belum tampil di halaman |
| 12 | Akun pelanggan lengkap (APK) | Tidak | APK tidak dibuat |
| 13 | Pelanggan (APK) memesan dengan memilih nomor meja; satu pesanan Baru pada satu waktu | Tidak | APK tidak dibuat |
| 14 | Pelanggan (APK) memantau status dan struk pesanannya sendiri | Tidak | APK tidak dibuat |

### Fitur opsional

| No | Fitur opsional | Dikerjakan (Ya/Tidak) |
| :-: | :-- | :-: |
| O1 | Ukuran Reguler dan Large untuk kategori Minuman | Tidak |
| O2 | Promo happy hour | Tidak |
| O3 | Penyesuaian stok karena bahan rusak atau opname, dengan alasan wajib | Tidak |
| O4 | Laporan jam ramai | Tidak |
| O5 | Reset password lewat email dengan server email tiruan lokal | Tidak |

## 12. Belum Selesai / Keterbatasan

- Aplikasi Android Pelanggan dan REST API tidak dibuat (keterbatasan waktu), sehingga butir 12 sampai 14 tidak terpenuhi.
- Integrasi Supplier: pesan peringatan saat layanan gagal dan tanggal pembaruan harga belum ditampilkan di halaman, dan belum diuji terhadap layanan asli.
- Batas minimum awal hasil impor tidak selalu 0 karena membaca kolom `batas_minimum` di `bahan.csv`.
- `.env.example` belum memuat `LAYANAN_URL` dan `LAYANAN_API_KEY`; `DatabaseSeeder` belum memanggil `KasirSeeder` dan `DemoStokSeeder` (dijalankan terpisah).
- ERD dan diagram UML belum ada di folder `docs/`.
- Struk hanya lewat cetak browser; QRIS hanya dicatat manual.
- Seluruh fitur opsional belum dikerjakan.

## 13. Keterkaitan Dokumen Analisis dan UML

Dokumen analisis (Narasi Kasus, Use Case Scenario UC-01 sampai UC-13, Use Case Diagram, Activity Diagram Pelanggan, Kasir, Manajer, Peringatan Stok, Pengadaan dan Supplier, serta Class Diagram) merupakan satu rangkaian dengan sistem ini dan perlu konsisten dalam istilah. Berkas diagramnya belum ada di repositori; letakkan di `docs/uml` dan `docs/erd`.

- **Supplier** adalah pihak pemasok bahan baku. **Layanan Supplier (API)** adalah sistem eksternal penyedia data harga bahan yang diakses dengan API Key. API Key bukan aktor dan bukan use case.
- Metode pembayaran Tunai atau QRIS hanya dicatat di sistem; penerimaan uang terjadi di luar sistem. Sistem tidak memakai Payment Gateway, jadi pastikan diagram tidak menggambarkannya.
- Perhatikan bahwa fitur pengadaan lokal telah dihapus dari kode; samakan Activity Diagram Pengadaan dan Class Diagram dengan kondisi tersebut.

## 14. Referensi dan Bantuan

| Alat / sumber | Dipakai untuk | Yang saya ubah dari hasilnya |
| :-- | :-- | :-- |
| Memberi code yg saya tidak paham| Logika coding yang benar | Tidak saya ubah hanya minta penjelasan|
| Asisten AI (Claude) | Menyusun dan merapikan README ini dari pembacaan kode proyek | Beberapa penjelasan yg tidak sesuai |

## 15. Ringkasan Akhir

**Web Kasir:** selesai. Kasir dapat membuat pesanan multi menu dengan validasi stok gabungan dan pemotongan stok sesuai resep dalam satu transaksi, mencatat pembayaran Tunai atau QRIS, mencetak struk (service 5% lalu pajak 10%, harga historis tersimpan), menggeser status secara berjenjang, membatalkan pesanan Baru dengan pengembalian stok, melihat daftar menu tanpa data resep atau biaya, dan mereset password pelanggan.

**Web Manajer:** selesai. Manajer dapat mengelola menu, resep multi bahan, bahan baku dengan batas minimum, dan stok masuk, memantau bahan menipis dan catatan restok, melihat laporan penjualan, bahan menipis, serta HPP dan margin, dan menyinkronkan harga bahan dari layanan Supplier. Akses halaman Manajer dibatasi middleware.

**Belum ada:** aplikasi Android Pelanggan dan REST API. Aplikasi tidak dibuat karena keterbatasan waktu; bila dikerjakan akan memakai **Ionic**.