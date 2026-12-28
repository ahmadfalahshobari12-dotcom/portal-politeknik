# AGENTS.md — Portal Institusi Politeknik Nusantara

## Ringkasan proyek
Portal profil resmi Politeknik Nusantara (Project 2) dengan modul khusus Mitra Industri (`partners`) dan Lowongan Magang (`internships`). Rujukan utama ada di `docs/PRD.md`.

## Stack
- Laravel 13, Blade, Tailwind CSS, Alpine.js
- Database: MySQL (lokal) dan PostgreSQL Supabase (produksi, Data API nonaktif)
- Storage: `Storage::disk(config('filesystems.default'))` (lokal: `public`, produksi: `s3` Supabase Storage)
- Deploy: Vercel (FrankenPHP), set `trustProxies(at: '*')` di `bootstrap/app.php`

## Tabel & relasi utama
`users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `partners`, `internships`.
- `internships.partner_id` berelasi ke `partners.id` (`onDelete('cascade')`).
- `posts.user_id` berelasi ke `users.id`.

## Aturan kode
- Pakai Eloquent ORM dan struktur standar Laravel agar mudah dijelaskan; hindari SQL khusus MySQL agar portabel ke PostgreSQL.
- Gunakan eager loading (`with('partner')`) saat menampilkan daftar lowongan magang.
- Wajib validasi di server, proteksi CSRF, hash password, paginasi, dan `slug` unik (abaikan ID sendiri saat update).
- Validasi unggahan gambar: `nullable|image|mimes:jpg,jpeg,png,webp|max:2048`.
- Hak akses:
  - `admin`: semua modul.
  - `editor`: hanya `berita`, `pengumuman`, `partners`, dan `internships`. Tolak dengan **HTTP 403** pada manajemen pengguna (`/admin/users`) dan modul khusus admin lainnya.
- Tampilan responsif rapi pada lebar **360 px** dan **1366 px** tanpa horizontal scroll.
- Jangan pernah mengunggah `.env`, API key, atau password ke GitHub.

## Uji wajib (`php artisan test`)
Minimal 5 feature test lulus:
1. Tamu membuka `/admin` dialihkan ke `/admin/login`.
2. `admin` dapat membuka `/admin/users` (200).
3. `editor` ditolak membuka `/admin/users` (403).
4. CRUD `partners` dan `internships` (termasuk validasi dan slug unik).
5. Halaman publik `/mitra` dan `/magang` tampil normal (200) hanya untuk data aktif/terpublikasi.