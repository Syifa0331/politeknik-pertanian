# Politeknik Pertanian Nusantara — Design System & Dokumentasi Desain

> Sumber proyek Stitch: **Portal-Politeknik-Pertanian-Nusantara-uri** (`projects/4226452606695458718`)  
> Sistem desain resmi, modern, dan bersih bernuansa agrikultur untuk portal institusi, katalog produk unit usaha kampus, dan panel admin Politeknik Pertanian Nusantara.

## 1. Gambaran Umum

Politeknik Pertanian Nusantara memadukan wibawa institusi pendidikan vokasi negeri dengan kesegaran sektor agrikultur modern. Antarmuka dirancang agar resmi, terstruktur, dan mudah diakses oleh calon mahasiswa, orang tua, mitra industri, pembeli produk unit usaha kampus, serta pengelola konten (admin).

Pendekatan visual menggunakan permukaan kertas krem muda yang tenang, garis pembatas tipis (*hairline*) tanpa bayangan berat, tipografi editorial yang berwibawa, serta fotografi dokumenter kampus dan produk agrikultur berbingkai rapi.

### Daftar Halaman (HTML & Tangkapan Layar)

| No | Judul Layar Stitch | Ukuran Kanvas | File HTML | Tangkapan Layar |
|---:|---|---:|---|---|
| 1 | 1. Beranda Portal | `1280 × 4118` | `01-beranda-portal.html` | `01-beranda-portal.png` |
| 2 | 2. Profil Institusi | `1280 × 2302` | `02-profil-institusi.html` | `02-profil-institusi.png` |
| 3 | 3. Daftar & Detail Berita | `1280 × 1156` | `03-daftar-detail-berita.html` | `03-daftar-detail-berita.png` |
| 4 | 4. Katalog Produk Unit Usaha | `1280 × 1484` | `04-katalog-produk.html` | `04-katalog-produk.png` |
| 5 | 5. Detail Produk | `1280 × 1029` | `05-detail-produk.html` | `05-detail-produk.png` |
| 6 | 6. Login Admin | `1280 × 1024` | `06-login-admin.html` | `06-login-admin.png` |
| 7 | 7. Dashboard Admin | `1280 × 1024` | `07-dashboard-admin.html` | `07-dashboard-admin.png` |
| 8 | 8. Kelola Berita (Tabel & Form) | `1280 × 1024` | `08-kelola-berita.html` | `08-kelola-berita.png` |
| 9 | 9. Kelola Produk (Tabel & Form) | `1280 × 1024` | `09-kelola-produk.html` | `09-kelola-produk.png` |

---

## 2. Warna

Palet bertumpu pada **Hijau Daun** (`#2E7D32`) sebagai warna utama institusi, **Hijau Tua** (`#1B5E20`) untuk navbar, sidebar, dan footer, **Kuning Panen** (`#F9A825`) sebagai aksen hangat dengan teks gelap (`#1F2937`) agar mudah dibaca, serta **Krem** (`#FAF7EF`) sebagai latar utama. Seluruh 9 halaman konsisten menggunakan token ini tanpa warna *hard-coded* tambahan di luar palet.

### Warna Merek & Navigasi

| Token | Hex | Penggunaan |
|---|---|---|
| `primary` | `#2E7D32` | Tombol utama, hero banner, angka KPI, harga, judul utama panel |
| `on-primary` | `#FFFFFF` | Teks dan ikon di atas `primary` |
| `primary-container` | `#D8EAE0` | Latar hover tombol sekunder dan sorotan hijau lembut |
| `on-primary-container` | `#1B5E20` | Teks di atas `primary-container`, hover tombol utama |
| `nav-surface` | `#1B5E20` | Latar topbar, navbar publik, sidebar admin, dan footer |
| `on-nav-surface` | `#FFFFFF` | Teks dan ikon di atas `nav-surface` |
| `secondary` | `#7F5700` | Teks *eyebrow* seksi, metadata tanggal & kategori berita |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#FFDEAE` | Latar badge kategori (`Olahan Pangan`, `Pertanian`) dan hover aksen |
| `on-secondary-container` | `#1F2937` | Teks di atas `secondary-container` |
| `accent` | `#F9A825` | CTA utama di navbar/hero, item sidebar admin aktif, ring fokus, dot indikator |
| `on-accent` | `#1F2937` | Teks dan ikon di atas `accent` |

### Warna Permukaan, Teks & Garis Batas

| Token | Hex | Penggunaan |
|---|---|---|
| `surface` | `#FAF7EF` | Latar halaman utama (krem kertas) |
| `on-surface` | `#1F2937` | Teks utama, judul kartu, label form |
| `surface-container-lowest` | `#FFFFFF` | Latar kartu, panel form, tabel, dan input |
| `surface-container-low` | `#F4F0E6` | Latar seksi bergantian, header tabel, kotak harga, hover baris tabel |
| `surface-container` | `#EDE8DC` | Latar placeholder media/gambar dan wadah netral |
| `surface-container-high` | `#E6E0D2` | Latar tombol *disabled* |
| `on-surface-variant` | `#414844` | Teks sekunder, deskripsi, header tabel, placeholder input |
| `outline` | `#717973` | Border kolom input, select, dan textarea |
| `outline-variant` | `#C1C8C2` | Border kartu (*hairline*), garis pemisah antar-seksi, divider tabel |
| `inverse-surface` | `#1B2E24` | Permukaan gelap alternatif |
| `inverse-on-surface` | `#F2F1EB` | Teks di atas permukaan gelap alternatif |

### Warna Status Fungsional

| Token | Hex | Penggunaan |
|---|---|---|
| `success` | `#1E6B43` | Tombol `Pesan via WhatsApp` |
| `on-success` | `#FFFFFF` | Teks dan ikon di atas `success` |
| `success-container` | `#D6F2E1` | Latar badge `Tersedia` / `Terbit` |
| `on-success-container` | `#0B3B22` | Teks badge `Tersedia` / `Terbit` |
| `warning` | `#9A5B00` | Warna teks/ikon peringatan |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FFE8C7` | Latar badge peringatan / status `Draf` |
| `on-warning-container` | `#3D2200` | Teks di atas `warning-container` |
| `error` | `#BA1A1A` | Angka KPI stok habis, aksi `Hapus`, validasi error |
| `on-error` | `#FFFFFF` | Teks di atas `error` |
| `error-container` | `#FFDAD6` | Latar badge `Habis` |
| `on-error-container` | `#410002` | Teks badge `Habis` |

---

## 3. Font & Tipografi

Sistem memadukan tiga keluarga font Google Fonts ditambah ikon **Material Symbols Outlined**:

- **Poppins** (`600`, `700`) — `display`, `headline`, `title` (judul utama, tajuk seksi, judul kartu, nama produk di tabel).
- **Inter** (`400`, `500`, `600`, `700`) — `body`, `label` (paragraf, tabel, navigasi, tombol, label form).
- **Source Code Pro** (`500`) — `mono` (kode produk, SKU, angka teknis).
- **Material Symbols Outlined** (`wght 100..700`, `FILL 0..1`) — ikon antarmuka.

Angka harga, kode, dan statistik menggunakan `tabular-nums`. Ukuran teks isi ditetapkan minimal `16px`.

| Token | Font | Size | Weight | Line Height | Letter Spacing | Penggunaan Utama |
|---|---|---:|---:|---:|---:|---|
| `display-lg` | Poppins | `44px` | `700` | `52px` | `-0.5px` | Judul hero desktop |
| `display-lg-mobile` | Poppins | `32px` | `700` | `40px` | `-0.25px` | Judul hero mobile |
| `headline-lg` | Poppins | `36px` | `700` | `44px` | `-0.25px` | Judul halaman utama (Profil, Katalog, Detail, Dashboard, Kelola) |
| `headline-lg-mobile` | Poppins | `26px` | `700` | `34px` | `0px` | Judul halaman utama mobile |
| `headline-md` | Poppins | `26px` | `700` | `34px` | `0px` | Judul seksi beranda, judul artikel, judul form |
| `title-lg` | Poppins | `22px` | `700` | `30px` | `0px` | Judul kartu berita/fasilitas/program studi, subjudul panel |
| `title-md` | Poppins | `18px` | `600` | `26px` | `0px` | Judul kartu produk, harga di kartu, judul item daftar |
| `body-lg` | Inter | `18px` | `400` | `28px` | `0px` | Lead hero, kutipan utama, paragraf pembuka |
| `body-md` | Inter | `16px` | `400` | `24px` | `0px` | Teks isi paragraf, sel tabel, input form |
| `body-sm` | Inter | `16px` | `400` | `24px` | `0px` | Teks pendukung, keterangan form, breadcrumb |
| `label-lg` | Inter | `14px` | `600` | `20px` | `0.1px` | Teks tombol, navigasi, label field form |
| `label-sm` | Inter | `12px` | `600` | `16px` | `0.25px` | Badge status/kategori, *eyebrow* seksi, header tabel (`uppercase`) |
| `mono-sm` | Source Code Pro | `13px` | `500` | `18px` | `0px` | Kode produk/SKU, angka teknis |

---

## 4. Jarak, Tata Letak, Bentuk & Gerak

### Skala Jarak (`spacing`)

Mengikuti kelipatan `4px` / `8px`:

| Token Tailwind | Nilai | Penggunaan Umum |
|---|---:|---|
| `gutter-xs` | `4px` | Jarak judul ke metadata, antar-item breadcrumb, gap vertikal rapat |
| `gutter-sm` | `8px` | Jarak ikon ke teks tombol, padding horizontal badge, antar-item menu admin |
| `gutter-md` | `16px` | Padding input, padding sel tabel, padding kontainer mobile, gap antar-elemen form |
| `gutter-lg` | `24px` | Padding kartu, gap grid 2–4 kolom, jarak antar-menu navbar |
| `gutter-xl` | `32px` | Padding utama panel admin desktop, jarak antar-seksi utama |
| `section` | `56px` | Padding vertikal seksi publik di desktop (`lg:py-section`) |
| `page-margin` | `24px` | Margin horizontal halaman (`lg:px-page-margin`) |

### Tata Letak & Grid

- **Portal publik (`01`–`05`)**: *Fixed-Max-Width Grid* 12 kolom dengan `max-w-7xl` (`1280px`), latar bergantian antara `surface` (`#FAF7EF`) dan `surface-container-low` (`#F4F0E6`), dipisahkan oleh `border-b border-outline-variant`.
- **Login admin (`06`)**: Kartu tunggal terpusat vertikal dan horizontal di atas latar `surface` (`min-h-screen flex items-center justify-center`).
- **Panel admin (`07`–`09`)**: Sidebar tetap `w-64` (`256px`) berwarna `nav-surface` (`#1B5E20`) di kiri + area kerja cair (`flex-1`) di kanan. Halaman Kelola Berita dan Kelola Produk menggunakan grid 12 kolom `xl:grid-cols-12` (`xl:col-span-7` untuk tabel, `xl:col-span-5` untuk panel form).
- **Responsivitas mobile**: Seluruh grid multi-kolom runtuh menjadi 1 kolom dengan padding tepi `16px` (`gutter-md`). Navbar publik dan sidebar admin beralih ke menu tombol hamburger / *drawer* responsif.

### Elevasi & Kedalaman

Tidak menggunakan bayangan tebal (*drop shadow*) atau *glassmorphism*. Hierarki visual dibangun melalui:
1. Lapisan tonal: `surface` (`#FAF7EF`) → `surface-container-low` (`#F4F0E6`) → `surface-container-lowest` (`#FFFFFF`).
2. Garis tepi tipis (*hairline*): `1px solid outline-variant` (`#C1C8C2`).

### Radius Sudut (`borderRadius`)

| Token | Nilai | Penggunaan |
|---|---:|---|
| `sm` | `4px` | Sudut sangat kecil / aksen kotak |
| `DEFAULT` (`rounded`) | `8px` | Tombol, kolom input, select, textarea, item menu sidebar aktif |
| `md` (`rounded-md`) | `12px` | Kartu berita, kartu produk, kartu statistik, panel form, wrapper tabel |
| `lg` (`rounded-lg`) | `16px` | Kontainer besar opsional |
| `full` (`rounded-full`) | `9999px` | Badge status/kategori, chip filter kategori, dot indikator hero |

### Gerak & Transisi (`motion`)

| Token | Durasi | Timing Function | Penggunaan |
|---|---:|---|---|
| `state-change` | `120ms` | `ease-out` | Hover tombol, hover baris tabel, hover kartu interaktif |
| `surface-enter` | `250ms` | `cubic-bezier(0.2, 0, 0, 1)` | Transisi masuk slide hero atau drawer mobile |
| `surface-exit` | `150ms` | `cubic-bezier(0.3, 0, 1, 1)` | Transisi keluar drawer/panel |

---

## 5. Komponen

### A. Komponen Kanonis Design System Stitch

1. **Badge (`badge`)**
   - `badge-success`: pil `rounded-full px-gutter-sm py-1 bg-success-container text-on-success-container text-label-sm` (mis. `Tersedia`, `Terbit`).
   - `badge-error`: pil `bg-error-container text-on-error-container` (mis. `Habis`).
   - `badge-warning` (dipakai pada `08-kelola-berita.html`): pil `bg-warning-container text-on-warning-container` (mis. `Draf`).
   - `badge-numeric` / kategori: pil `bg-secondary-container text-on-secondary-container` (mis. `Olahan Pangan`, `Pertanian`, `Tentang Institusi`).
   - `badge-dot`: lingkaran `w-2.5 h-2.5 rounded-full bg-accent`.

2. **Button (`button`)**
   - `button-primary`: `px-gutter-lg py-3 rounded bg-primary text-on-primary text-label-lg hover:bg-on-primary-container focus-visible:ring-2 focus-visible:ring-accent`.
   - `button-secondary`: `border border-primary bg-surface-container-lowest text-primary hover:bg-primary-container`.
   - `button-accent`: `bg-accent text-on-accent hover:bg-secondary-container` (mis. `Katalog Produk`, `Jelajahi Produk Kampus`, `Portal Admin`).
   - `button-with-icon`: varian tombol `success` (`bg-success text-on-success`) dengan ikon Material `chat` untuk `Pesan via WhatsApp`.
   - `button-icon`: kotak `w-10 h-10 rounded border border-outline-variant bg-surface-container-lowest text-on-surface` (mis. tombol tutup/navigasi).
   - `button-primary-disabled`: `bg-surface-container-high text-on-surface-variant opacity-60 cursor-not-allowed`.

3. **Card (`card`)**
   - `card-elevated` (Kartu Berita / Outlined): `bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden`, area gambar atas dengan `border-b border-outline-variant`, padding isi `p-gutter-lg`, metadata `text-label-sm text-secondary`, judul `text-title-lg`.
   - `card-action` (Kartu Produk): gambar atas, isi dengan label unit usaha + badge status + nama produk + harga `text-primary tabular-nums`, dan footer terpisah `border-t border-outline-variant` berisi kategori di kiri dan tautan `Lihat Detail` di kanan.
   - `card-interactive`: kartu tautan (`border border-outline-variant rounded-md p-gutter-lg`) yang berubah saat hover ke `hover:border-primary hover:bg-surface-container-low`.

4. **Input Field (`input-field`)**
   - `input-field-text`: label `text-label-lg text-on-surface`, input `rounded border border-outline bg-surface-container-lowest px-gutter-md py-2.5 text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20`, disertai teks bantuan `text-body-sm text-on-surface-variant`.
   - `input-field-icon`: input dengan ikon Material di sisi kiri (`pl-10`, mis. `search`, `mail`, `lock`) serta ikon tombol tampil/sembunyi sandi (`visibility`) pada form login.

5. **Table (`table`)**
   - `table-interactive`: pembungkus `bg-surface-container-lowest border border-outline-variant rounded-md overflow-x-auto`. Header `bg-surface-container-low border-b border-outline-variant` dengan teks `uppercase tracking-wider text-label-sm text-on-surface-variant`. Baris dipisah `divide-y divide-outline-variant` dengan hover `hover:bg-surface-container-low`. Kolom aksi di admin menampilkan tautan teks `Ubah` (`text-primary`) dan `Hapus` (`text-error`).

### B. Komponen Pola Halaman (Hasil Audit 9 Layar)

| Komponen | Layar | Ciri Visual |
|---|---|---|
| **Utility Topbar** | `01`–`05` | Pita tipis di atas navbar (`bg-nav-surface`), info akreditasi / tahun akademik di kiri, tautan `SIAKAD`, `PMB Online`, dan badge tombol `Portal Admin` (`bg-accent`) di kanan. |
| **Navbar Publik + Mobile Drawer** | `01`–`05` | `sticky top-0 z-30 bg-nav-surface`, logo ikon `agriculture` dalam kotak `bg-accent`, nama institusi, menu `Beranda`, `Profil`, `Berita`, `Produk` (indikator aktif berupa garis bawah `accent`), dan tombol CTA kanan (`Katalog Produk` / `Kembali ke Katalog`). |
| **Hero Slider** | `01` | Latar `bg-primary`, layout 2 kolom (badge + judul `display-lg` + deskripsi + 2 tombol di kiri; foto berbingkai di kanan), kontrol panah `chevron_left`/`chevron_right` dan titik indikator bawah. |
| **Daftar Berita & Pengumuman** | `01`, `03` | Beranda: 2 kolom berita + sidebar daftar pengumuman bertitik `accent`. Halaman Berita: split `lg:col-span-5` daftar kartu berita (item aktif ditandai border/aksen hijau) dan `lg:col-span-7` panel detail artikel lengkap. |
| **Toolbar Filter Katalog & Paginasi** | `04` | Input pencarian dengan ikon `search` di kiri, deretan chip filter pil (`Semua`, `Pertanian`, `Peternakan`, `Perikanan`, `Olahan Pangan`) di kanan (aktif `bg-primary text-on-primary`), info jumlah produk dan tombol halaman (`1`, `2`) di bawah grid. |
| **Panel Detail Produk** | `05` | Breadcrumb atas, grid 12 kolom (`foto` kiri, `info` kanan dalam kartu putih berisi badge kategori + status, judul, unit pengelola, kotak harga/satuan berlatar `surface-container-low`, deskripsi, metadata ketersediaan/pengambilan, dan tombol penuh `Pesan via WhatsApp`). |
| **Sidebar Admin & Header Mobile** | `07`–`09` | Sidebar vertikal `w-64 bg-nav-surface`: identitas `Politani Nusantara / Panel Pengelola`, menu `Dashboard`, `Berita`, `Produk` (aktif `bg-accent text-on-accent rounded`), serta tautan bawah `Lihat Portal Publik` dan `Keluar`. |
| **Kartu KPI Statistik** | `07` | Grid 4 kolom (`sm:grid-cols-2 lg:grid-cols-4`): kartu putih `border-outline-variant rounded-md`, label `text-label-sm`, angka besar `text-primary` (atau `text-error` untuk stok habis), dan keterangan singkat. |
| **Dropzone Unggah Foto Produk** | `09` | Area putus-putus (`border-dashed`) berlatar `surface-container-low` berisi pratinjau foto, ikon `cloud_upload`, dan teks instruksi `Pilih atau seret gambar produk (JPG/PNG)`. |
| **Footer Publik** | `01`–`05` | Latar `bg-nav-surface`: versi lengkap 4 kolom di `01`–`02` (identitas & alamat, navigasi portal, sistem informasi, layanan & pengelola) + baris hak cipta; versi ringkas 1 baris di `03`–`05`. |

---

## 6. Suara, Konten & Format Data

- **Nada suara**: Resmi, informatif, dan hangat dalam Bahasa Indonesia baku. Hindari istilah pemasaran klise atau jargon teknis yang tidak perlu.
- **Kapitalisasi**: *Title Case* untuk nama institusi, menu navigasi, dan judul kartu; *Sentence case* untuk paragraf, label form, dan deskripsi.
- **Label aksi**: Gunakan kata kerja yang jelas seperti `Pesan via WhatsApp`, `Lihat Katalog Produk`, `Simpan Berita`, `Simpan Produk`, `Terbitkan Berita`.
- **Format angka & harga**: Pemisah ribuan titik untuk Rupiah (`Rp 24.000 / kg`, `Rp 32.000 / tray`) dengan `tabular-nums`, dan format tanggal Indonesia (`21 Desember 2026`).

---

## 7. Catatan Teknis Ekspor Stitch

- Seluruh 9 file HTML di folder ini adalah hasil ekspor langsung dari Stitch (memuat konfigurasi Tailwind CDN, Google Fonts, Material Symbols, dan gambar tertanam).
- **3 tautan gambar eksternal di `01-beranda-portal.html`**: Tiga kartu produk (*Telur Ayam Omega-3*, *Fillet Lele Asap*, dan *Madu Hutan Murni*) masih merujuk ke URL `https://lh3.googleusercontent.com/aida/...` yang memerlukan autentikasi Google sehingga tidak tampil saat dirender secara lokal. Foto produk yang sama sudah tertanam lengkap dalam format *base64* di `04-katalog-produk.html` dan `09-kelola-produk.html`.
- Tangkapan layar `01`–`09` dirender ulang secara lokal dari file HTML Stitch menggunakan Google Chrome *headless* pada lebar `1280px` dan tinggi sesuai metadata Stitch, karena API `list_screens`/`get_screen` proyek Stitch mengembalikan objek `screenshot: {}` kosong untuk layar `DESIGN_V2` ini.
- Ikon **Material Symbols Outlined**, **Poppins**, **Inter**, dan **Source Code Pro** pada HTML Stitch dimuat dari CDN Google Fonts.
