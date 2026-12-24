---
name: "Pusat Karier & Alumni — Universitas Nusantara"
description: "Sistem desain portal karier dan jaringan alumni perguruan tinggi dengan palet teal tua berwibawa dan aksen kuning hangat."
---

## Overview

Portal **Pusat Karier dan Alumni (PKA)** Universitas Nusantara dirancang untuk menjembatani mahasiswa tingkat akhir, lulusan baru, alumni berpengalaman, mitra industri, dan tim pengelola kampus. Tampilannya memadukan **Corporate / Modern** yang bersih dengan sentuhan **Editorial Akademik** yang rapi: hierarki tipografi tegas, ruang putih lega, serta kontras tinggi antara warna dasar terang dan warna merek teal tua (`#00373B` / `#0B4F54`). Aksen kuning (`#F5B700`) digunakan terarah untuk ajakan bertindak utama, penanda prioritas, dan sorotan informasi penting.

## Colors

Palet warna berpusat pada **Teal Tua** sebagai warna institusional yang memberi kesan profesional, tepercaya, dan tenang, dipadukan dengan **Kuning Emas** sebagai aksen energik untuk tombol aksi utama, lencana status penting, dan elemen fokus.

- **Primary (Teal Tua):** Digunakan untuk header navigasi, hero banner, tautan aktif, dan tombol utama.
- **Accent (Kuning Hangat):** Digunakan hemat untuk CTA pencarian lowongan, sorotan pengumuman penting, dan indikator aktif.
- **Surface & Netral:** Permukaan terang berbasis abu-abu sejuk (`#F8FAF9`) dengan kartu putih bersih (`#FFFFFF`) agar daftar lowongan, berita, dan tabel alumni mudah dipindai.

```yaml
colors:
  accent: "#F5B700"
  on-accent: "#261A00"
  success: "#146C43"
  on-success: "#FFFFFF"
  warning: "#B88900"
  on-warning: "#2A2A2A"
  light:
    primary: "#00373B"
    on-primary: "#FFFFFF"
    primary-container: "#0B4F54"
    on-primary-container: "#E0F7F9"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FEBF14"
    on-secondary-container: "#261A00"
    tertiary: "#4D260A"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#683C1E"
    on-tertiary-container: "#FFEDE5"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8FAF9"
    on-background: "#191C1C"
    surface: "#F8FAF9"
    surface-dim: "#D9DADA"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F2F4F4"
    surface-container: "#EDEEEE"
    surface-container-high: "#E7E8E8"
    surface-container-highest: "#E1E3E3"
    on-surface: "#191C1C"
    surface-variant: "#DBE4E5"
    on-surface-variant: "#404849"
    outline: "#707979"
    outline-variant: "#BFC8C9"
    inverse-surface: "#2E3131"
    inverse-on-surface: "#EFF1F1"
    inverse-primary: "#97D0D6"
  dark:
    primary: "#97D0D6"
    on-primary: "#00363A"
    primary-container: "#0B4F54"
    on-primary-container: "#E0F7F9"
    secondary: "#FFD889"
    on-secondary: "#402D00"
    secondary-container: "#F5B700"
    on-secondary-container: "#261A00"
    tertiary: "#F9B991"
    on-tertiary: "#4D260A"
    tertiary-container: "#683C1E"
    on-tertiary-container: "#FFEDE5"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#111414"
    on-background: "#E1E3E3"
    surface: "#111414"
    surface-dim: "#111414"
    surface-bright: "#373A3A"
    surface-container-lowest: "#0C0F0F"
    surface-container-low: "#191C1C"
    surface-container: "#1D2020"
    surface-container-high: "#282A2B"
    surface-container-highest: "#323535"
    on-surface: "#E1E3E3"
    surface-variant: "#404849"
    on-surface-variant: "#BFC8C9"
    outline: "#899293"
    outline-variant: "#404849"
    inverse-surface: "#E1E3E3"
    inverse-on-surface: "#2E3131"
    inverse-primary: "#2C676C"
```

## Typography

Sistem tipografi memadukan **Mulish** untuk judul yang tegas dan modern dengan **Instrument Sans** untuk teks isi serta antarmuka yang sangat terbaca di layar kecil (`360px`) maupun desktop (`1366px`). **Source Code Pro** dipakai untuk kode NIM, nomor registrasi alumni, dan angka tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Mulish"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Mulish"
    fontSize: 28px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Mulish"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Mulish"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Mulish"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Mulish"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak responsif dibangun untuk dua titik acuan utama: **360 px** (mobile satu kolom dengan padding `16px` dan menu drawer/toggle) dan **1366 px** (desktop dengan lebar konten maksimum `1280px` dalam grid 12 kolom dengan gutter `24px`). Skala spasi menggunakan kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 16px
```

## Elevation & Depth

Portal menggunakan **Tonal layers** dan **Low-contrast outlines** (`outline-variant`) untuk memisahkan kartu dari latar belakang tanpa bayangan berat. Kartu interaktif memakai latar `surface-container-lowest` (`#FFFFFF`) di atas `surface` (`#F8FAF9`) dengan border tipis `1px` dan bayangan halus hanya saat hover.

## Shapes

Sudut membulat sedang memberi kesan ramah namun tetap profesional untuk lingkungan akademik. Kartu dan input menggunakan radius `8px`–`12px`, sedangkan lencana kategori dan chip filter memakai `full`.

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

Transisi cepat dan tidak berlebihan: perubahan status tombol atau kartu berlangsung `150ms` dengan kurva `ease-out`, sedangkan perpindahan panel atau menu berlangsung `250ms`. Tidak ada animasi berulang yang mengganggu fokus membaca.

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
```

## Voice & Content Strategy

Bahasa antarmuka menggunakan **Bahasa Indonesia baku yang ramah, ringkas, dan berorientasi tindakan**.
- **Label tombol:** Gunakan kata kerja aktif yang jelas (`Cari Lowongan`, `Lamar Sekarang`, `Lihat Profil`, `Masuk ke Portal`, `Terbitkan Pengumuman`).
- **Format tanggal & angka:** Gunakan format Indonesia (`24 Des 2026`, `Rp 8.500.000/bulan`, `1.240 Alumni`).
- **Konsistensi istilah:** Gunakan istilah *Lowongan*, *Berita*, *Pengumuman*, *Direktori Alumni*, *Masuk*, dan *Panel Admin* secara konsisten di seluruh navigasi dan judul halaman.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
