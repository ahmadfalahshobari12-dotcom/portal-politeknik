# PRD Portal Institusi POLITEKNIK NUSANTARA

## 1. Latar belakang dan tujuan
Portal profil resmi Politeknik Nusantara sebagai pusat informasi akademik dan kemitraan industri, yang kontennya dikelola admin. Portal ini juga menyediakan informasi mitra industri dan lowongan magang bagi mahasiswa.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra industri
- Editor: mengelola berita, pengumuman, mitra industri, dan lowongan magang
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan direktur, mitra industri unggulan, lowongan magang terbaru, berita, pengumuman, testimoni), profil (visi-misi dan sejarah singkat), program studi, fasilitas, detail dan pencarian berita/pengumuman, **daftar dan detail mitra industri (pencarian serta filter sektor/jenis kerja sama)**, **daftar dan detail lowongan magang (pencarian serta filter mode kerja, mitra, dan status)**, footer berisi tautan sistem informasi dan kontak kampus.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan, **mitra industri (`partners`)**, **lowongan magang (`internships`)**, dan pengguna.

## 5. Hak akses
- Admin: semua modul.
- Editor: hanya berita, pengumuman, mitra industri, dan lowongan magang. Ditolak (403) pada manajemen pengguna.

## 6. Data
`users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `partners`, `internships`

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik, unggahan gambar tervalidasi (`jpg/jpeg/png/webp`, maks 2 MB) ke storage, tanpa mengunggah `.env`/API key/password ke GitHub.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL di Supabase + Supabase Storage (Data API nonaktif), dan Vercel (online).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran, dan pengumpulan/seleksi lamaran langsung di sistem (pendaftaran magang diarahkan ke tautan atau email resmi mitra).

## 10. Kriteria selesai
- Seluruh fitur dasar portal dan modul khusus (`partners`, `internships`) berjalan di halaman publik maupun CRUD admin
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Minimal 5 feature test lulus (`php artisan test`), termasuk uji editor ditolak (403) pada manajemen pengguna
- Migrasi dan seeder berjalan di MySQL lokal dan PostgreSQL Supabase, serta gambar tersimpan di Supabase Storage
- Tampilan rapi pada lebar 360 px dan 1366 px
- Website dapat diakses online melalui URL Vercel