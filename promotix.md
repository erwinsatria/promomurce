# PRD — Project Requirements Document

## 1. Overview
**PromoTix** adalah sebuah aplikasi web yang dirancang untuk mempermudah pelanggan dalam memesan berbagai produk promo seperti tiket bioskop, makanan dan minuman (F&B), aplikasi premium, dan papan karangan bunga tanpa perlu melakukan registrasi atau login. 

Masalah yang sering terjadi adalah pelanggan malas melewati proses checkout yang rumit di aplikasi e-commerce standar. PromoTix menyelesaikan masalah ini dengan menyediakan katalog digital dan formulir pemesanan spesifik yang langsung terhubung ke WhatsApp admin (menggunakan layanan Fonnte). Setelah pesanan diselesaikan, aplikasi ini memiliki sistem ulasan pintar berbasis "Token" sekali pakai untuk memastikan bahwa rating yang masuk 100% asli dari pembeli yang valid.

## 2. Requirements
- **Tanpa Login (Guest Checkout):** Pengguna harus bisa melihat katalog, mengisi formulir pemesanan, dan mengirim pesanan tanpa harus membuat akun.
- **Kategori Bertingkat Kompleks:** Sistem harus mendukung hierarki kategori tak terbatas (Kategori Utama > Sub-kategori > Sub-sub-kategori dst).
  - *Tiket Bioskop & F&B:* Kategori -> Sub-kategori.
  - *App Premium:* Kategori -> Sub-kategori -> Sub-sub-kategori.
  - *Karangan Bunga:* Hanya kategori utama tunggal.
- **Formulir Khusus Bioskop:** Form pemesanan tiket bioskop harus memiliki isian spesifik: Kota/domisili, Nama bioskop, Judul film, Tanggal, Jam, Pilihan kursi, Kursi cadangan, dan Harga normal 1 tiket.
- **Integrasi WhatsApp Direct:** Setiap pengisian form akan diubah menjadi format teks rapi yang langsung diteruskan ke WhatsApp admin menggunakan integrasi Fonnte.
- **Sistem Rating Berbasis Token:** Admin memegang kendali untuk membuat *link* ulasan unik (mengandung token) yang dikirim ke pelanggan. Token hanya berlaku satu kali untuk mencegah *spam rating*.

## 3. Core Features
- **Katalog Produk Cepat & Ringan:** Halaman utama yang menampilkan daftar layanan (Tiket Bioskop, F&B, App Premium, Karangan Bunga) untuk memudahkan rutinitas pesanan mingguan pelanggan.
- **Dynamic Order Form:** Formulir pemesanan yang otomatis menyesuaikan jenis isiannya berdasarkan kategori produk yang dipilih pelanggan.
- **WhatsApp Order Routing Mechanism:** Sistem yang mengonversi data formulir web menjadi kerangka pesan WhatsApp yang sangat terstruktur, sehingga admin memproses pesanan lebih cepat.
- **One-Time Token Rating System:** Halaman khusus ulasan bintang dan komentar yang hanya bisa diakses jika link tersebut memiliki token yang valid dan belum pernah digunakan.
- **Filament Admin Dashboard:** Panel admin yang elegan dan mudah digunakan untuk mengelola katalog produk, kategori, memantau *log* pesanan masuk, dan men-_generate_ token rating.

## 4. User Flow
**Alur Pemesanan:**
1. Pengguna membuka situs web PromoTix.
2. Pengguna memilih kategori (contoh: Tiket Bioskop > Sub-kategori Film A).
3. Pengguna mengisi formulir pesanan khusus (Kota, Bioskop, Tanggal, Kursi, dsb).
4. Pengguna menekan tombol "Pesan Sekarang".
5. Pengguna otomatis dialihkan ke aplikasi WhatsApp dengan pesan terformat rapi dan mengirimkannya ke Admin.

**Alur Ulasan (Rating):**
1. Admin menyelesaikan pesanan pengguna via WhatsApp.
2. Admin membuka Dashboard, menekan tombol "Buat Link Rating" untuk pesanan tersebut.
3. Link (berserta token unik) dikirim oleh Admin ke WhatsApp pelanggan.
4. Pelanggan mengklik link, masuk ke halaman pendaftaran tingkat kepuasan (Bintang & Ulasan).
5. Pelanggan menekan "Kirim". Token otomatis hangus dan tidak bisa dibuka lagi.

## 5. Architecture
Sistem ini menggunakan arsitektur Monolitik di mana *Frontend* (halaman pengguna) dan *Backend* (Dashboard Admin + API) berada dalam satu kesatuan sistem Laravel. Komunikasi ke pengguna banyak dijembatani oleh WhatsApp API.

```mermaid
sequenceDiagram
    actor User as Pelanggan
    participant Web as PromoTix (Web Frontend)
    participant WA as WhatsApp App (Fonnte)
    participant AdminApp as Admin Dashboard (Filament)
    participant DB as Database

    %% Alur Pemesanan
    User->>Web: Pilih produk & Isi form pemesanan
    Web->>WA: Dialihkan ke WA dengan format pesan lengkap
    WA->>AdminApp: (Manual) Pelanggan chat pesanan ke Admin
    AdminApp->>WA: Admin memproses pesanan
    
    %% Alur Pembuatan Token & Rating
    AdminApp->>DB: Admin menandai pesanan selesai & Generate Token
    DB-->>AdminApp: Mengembalikan Link URL Rating
    AdminApp->>WA: Mengirim link URL Rating ke Pelanggan
    User->>Web: Mengklik Link Rating URL
    Web->>DB: Validasi apakah Token aktif & belum dipakai?
    DB-->>Web: Token Valid
    User->>Web: Memberikan rating bintang & komentar
    Web->>DB: Simpan data rating & Set status token jadi "Terpakai" (Invalid)
```

## 6. Database Schema
Untuk mendukung kebutuhan kategori bertingkat dan form yang dinamis (JSON), berikut adalah skema database utamanya.

```mermaid
erDiagram
    CATEGORIES {
        bigint id PK
        string name "Nama kategori"
        bigint parent_id FK "ID dari kategori induk (untuk sub-kategori)"
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name "Nama produk/jasa"
        decimal price "Harga"
    }
    ORDERS {
        bigint id PK
        string customer_phone "No WA pelanggan"
        string item_type "Jenis pesanan (Bioskop, FnB, dll)"
        json form_data "Menyimpan data spesifik (Kota, Kursi, Tanggal, dll)"
        string status "Status pesanan"
    }
    RATING_TOKENS {
        bigint id PK
        bigint order_id FK
        string token "String token acak unik"
        boolean is_used "Status apakah sudah dipakai"
    }
    RATINGS {
        bigint id PK
        bigint order_id FK
        int stars "Nilai 1-5"
        text review "Komentar pelanggan"
    }

    CATEGORIES ||--o{ CATEGORIES : "memiliki sub"
    CATEGORIES ||--o{ PRODUCTS : "berisi"
    ORDERS ||--|| RATING_TOKENS : "menghasilkan"
    ORDERS ||--|| RATINGS : "menerima"
```

**Daftar Tabel Terpenting:**
- `categories`: Menyimpan data kategori. Kolom `parent_id` memungkinkan kategori memiliki anak, cucu (sub-sub kategori), tanpa batas.
- `products`: Menyimpan katalog barang/film/aplikasi.
- `orders`: Menyimpan rekam jejak pesanan. Kolom `form_data` menggunakan tipe data JSON agar isian bioskop (kursi, kota, jam) yang panjang bisa disimpan fleksibel dalam satu kolom tanpa membuat banyak kolom baru pengganggu kategori lain.
- `rating_tokens`: Menyimpan kode rahasia yang mengizinkan pelanggan mengakses halaman ulasan.
- `ratings`: Menyimpan hasil *feedback* pelanggan yang akan ditampilkan di website.

## 7. Tech Stack
Mengingat web difokuskan pada kecepatan akses berulang kali tanpa login, sistem form WA langsung, serta keharusan menggunakan Laravel dan Filament, berikut adalah rekomendasi teknologi terbaik yang saling terintegrasi (sering disebut arsitektur TALL Stack):

- **Frontend (Tampilan Pengguna):** Laravel Blade, Tailwind CSS (untuk styling rapi dan responsif), dan Alpine.js (untuk interaksi ringan tanpa loading lama di form).
- **Backend & Core System:** Laravel 11 (Framework PHP terkuat saat ini).
- **Admin Dashboard:** Filament PHP (Panel admin bawaan ekosistem Laravel yang sangat cepat dalam pembuatan sistem CRUD dan fitur kompleks).
- **Database:** MySQL 8.0 (Relasional database mumpuni dengan dukungan format JSON yang sangat baik untuk data formulir tak terstruktur).
- **Pesan Otomatis:** API Fonnte (Untuk mengarahkan atau membalas secara terstruktur di ekosistem WhatsApp kawasan Indonesia).
- **Deployment & Server (Rekomendasi AI):** VPS DigitalOcean (Droplet minimum RAM 2GB) atau menggunakan layanan Laravel Forge untuk mempermudah rilis pembaruan kode. Gunakan Cloudflare untuk keamanan dan CDN.