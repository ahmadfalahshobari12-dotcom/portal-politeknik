---
name: "Politeknik Nusantara"
description: "Portal pendidikan vokasi modern, bersih, dan terpercaya dengan palet Deep Navy, Teal, dan Amber."
---

## Overview

Sistem desain **Politeknik Nusantara** dirancang untuk portal pendidikan tinggi vokasi yang modern, bersih, dan kredibel. Antarmuka mengedepankan kejelasan hierarki informasi, keterbacaan tinggi untuk calon mahasiswa, mitra industri, dan sivitas akademika, serta aksi utama pencarian lowongan magang yang menonjol. Gaya visual memadukan pendekatan **Corporate / Modern** dengan ruang putih yang lega, kartu terstruktur, dan tipografi geometris yang ramah namun profesional.

## Colors

Palet warna mempertahankan identitas utama Politeknik Nusantara: **Deep Navy** (`#0F2942`) sebagai warna primer yang berwibawa, **Teal** (`#0D9488`) sebagai aksen vokasi dan inovasi, serta **Amber** (`#D97706`) untuk tombol CTA utama. Latar halaman menggunakan abu-abu sejuk `#F8FAFC` agar kartu putih `#FFFFFF` tampil bersih dan kontras.

- **Primary (Deep Navy):** Digunakan untuk header, footer, banner hero, dan tipografi judul utama.
- **Secondary / Accent (Teal):** Digunakan untuk penanda akreditasi, tautan aktif, ikon sorotan, dan lencana status positif.
- **CTA (Amber):** Digunakan khusus untuk tombol ajakan bertindak utama seperti "Lowongan Magang" dan "Cari Lowongan Magang".
- **Surfaces:** Latar utama `#F8FAFC` dengan kartu `#FFFFFF` dan batas tipis `#E0E2EA`.

```yaml
colors:
  deep-navy: "#0F2942"
  on-deep-navy: "#FFFFFF"
  teal-accent: "#0D9488"
  on-teal-accent: "#00201D"
  teal-deep: "#006A61"
  on-teal-deep: "#FFFFFF"
  teal-surface: "#E6F7F5"
  on-teal-surface: "#003732"
  amber-cta: "#D97706"
  on-amber-cta: "#0F2942"
  amber-surface: "#FFEDE3"
  on-amber-surface: "#4D2600"
  primary-10: "#011D35"
  primary-20: "#19324B"
  primary-30: "#314863"
  primary-90: "#D1E4FF"
  primary-95: "#E9F1FF"
  light:
    primary: "#0F2942"
    on-primary: "#FFFFFF"
    primary-container: "#E9F1FF"
    on-primary-container: "#0F2942"
    secondary: "#006A61"
    on-secondary: "#FFFFFF"
    secondary-container: "#E6F7F5"
    on-secondary-container: "#003732"
    surface: "#F8FAFC"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5F9"
    surface-container: "#E9F1FF"
    surface-container-high: "#E0E2EA"
    on-surface: "#0F2942"
    on-surface-variant: "#43474D"
    outline: "#74777E"
    outline-variant: "#E0E2EA"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
```

## Typography

Sistem menggunakan **Plus Jakarta Sans** sebagai font tunggal (*superfamily*) untuk judul, subjudul, isi teks, dan label antarmuka karena memiliki keterbacaan prima pada angka, huruf kecil yang terbuka, serta kesan modern dan terpercaya.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
```

## Layout & Spacing

Tata letak menggunakan **Grid 12-kolom** dengan lebar maksimum kontainer **1280px** (optimal di viewport desktop 1366px) dan penyesuaian *fluid* satu kolom pada mobile 360px dengan navigasi *hamburger drawer*. Jarak antar bagian menjaga ritme vertikal yang lega menggunakan kelipatan dasar 4px/8px.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-sm: 40px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual mengandalkan pemisahan tonal antara latar `#F8FAFC` dan kartu putih `#FFFFFF`, diperkuat oleh garis tepi tipis (`outline-variant` `#E0E2EA`) dan bayangan ambient yang sangat halus saat kondisi standar maupun *hover*. Area hero dan footer menggunakan permukaan solid gelap `#0F2942` untuk jangkar visual yang kokoh.

## Shapes

Sudut membulat yang terukur memberi kesan modern dan mudah didekati tanpa kehilangan ketegasan institusional. Kartu menggunakan radius `12px`, tombol `8px`, dan lencana/chip `9999px` (pil).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat, presisi, dan fungsional—hanya menganimasikan `transform`, `opacity`, dan warna agar tidak memicu kalkulasi ulang tata letak. Slider hero dan *drawer* mobile bergerak dengan kurva *ease-out* yang halus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Profesional, informatif, lugas, dan membangkitkan kepercayaan industri maupun calon mahasiswa.
- **Kapitalisasi:** *Title Case* untuk nama program studi, jabatan, dan menu navigasi; *Sentence case* untuk ringkasan berita, pengumuman, dan deskripsi.
- **Label aksi:** Kata kerja spesifik hasil (misalnya "Cari Lowongan Magang", "Lihat Semua Mitra", "Lihat Detail", "Selengkapnya").
- **Format angka & tanggal:** Menggunakan format Indonesia (`15 Januari 2027`, `12 Kuota`, `D3 / D4`) dengan `tabular-nums` pada tanggal dan kuota.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Avatar** → `@components/avatar.html` — `avatar-image`, `avatar-editable`
- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
