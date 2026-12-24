# PRD Portal Institusi Politeknik Pertanian Nusantara

## 1. Latar belakang dan tujuan
Portal profil resmi sebagai pusat informasi, yang kontennya dikelola admin.
Portal juga mempromosikan produk unit usaha kampus (hasil pertanian,
peternakan, perikanan, dan olahan pangan) kepada masyarakat.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra, pembeli produk
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten, produk, dan pengguna

## 3. Fitur publik
- Beranda: hero slider, sambutan direktur, berita, pengumuman, program studi,
  fasilitas, produk unggulan (maksimal 4), testimoni
- Profil (visi-misi), program studi, fasilitas
- Daftar, pencarian, dan detail berita; daftar pengumuman
- Katalog produk: pencarian nama, filter kategori, paginasi 9 produk
- Detail produk: foto, deskripsi, unit usaha, harga, satuan, ketersediaan,
  tombol "Pesan via WhatsApp"
- Footer berisi tautan sistem informasi

## 4. Fitur admin
Login, logout, dashboard (termasuk jumlah produk), CRUD: hero slider, sambutan,
visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan,
produk, pengguna.

## 5. Hak akses
- Admin: semua modul
- Editor: hanya berita dan pengumuman (403 pada modul lain)
- Pengunjung: hanya halaman publik, tanpa registrasi

## 6. Data
users, posts (berita dan pengumuman, dibedakan kolom type), pages,
study_programs, facilities, hero_slides, testimonials, site_links, products

Kolom products:
- name (wajib, maks. 150)
- slug (unik, otomatis dari name)
- business_unit (wajib, nama unit usaha)
- category (wajib: pertanian, peternakan, perikanan, olahan pangan)
- description (wajib)
- price (wajib, bilangan bulat rupiah, minimal 0)
- unit (wajib, mis. kg, botol, pack)
- availability (tersedia atau habis)
- image (opsional, JPG/PNG/WebP, maks. 2 MB)
- whatsapp_number (wajib, format 62xxx)
- is_featured (boolean), is_published (boolean)

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, batas percobaan login,
paginasi, slug unik.

## 8. Teknologi
Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Online: PostgreSQL di Supabase, Supabase Storage, dan Vercel.
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, keranjang belanja, checkout, pembayaran online,
pengiriman, dan manajemen stok jumlah. Pemesanan dilakukan lewat WhatsApp.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Produk berstatus terbit tampil di katalog; yang belum terbit tidak tampil
  dan URL detailnya menghasilkan 404
- Pencarian dan filter kategori menampilkan produk yang sesuai
- Katalog menampilkan 9 produk per halaman
- Dua produk bernama sama mendapat slug berbeda
- Harga negatif atau gambar lebih dari 2 MB ditolak dengan pesan kesalahan
- Tombol WhatsApp membuka chat ke nomor produk dengan nama produk terisi
- Produk unggulan yang terbit tampil di beranda
- Editor ditolak (403) saat membuka manajemen pengguna dan produk
- Minimal 5 feature test lulus
- Tampilan rapi pada lebar 360 px dan 1366 px