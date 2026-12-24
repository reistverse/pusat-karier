# Ekspor Desain Google Stitch — Pusat Karier dan Alumni

- **Proyek Stitch:** portal Pusat Karier dan Alumni
- **Project ID:** `7877861958111728644`
- **Resource Name:** `projects/7877861958111728644`
- **Design System:** Pusat Karier & Alumni — Design System (`assets/canvas_node_node_873583265497224879`)
- **Terakhir diperbarui (UTC):** `2026-12-24T18:44:11.404279Z`

## Berkas Design System

- `DESIGN.md` — panduan sistem desain (warna, tipografi, spasi, elevasi, radius, motion, strategi suara, dan referensi komponen).
- `design-system.json` — data mentah lengkap dari `StitchMCP.list_design_systems` (token warna/tipografi/spasi/radius, identitas, dan manifest komponen).
- `project-thumbnail.png` — tangkapan pratinjau kanvas proyek (`2560×1600`).
- `components/` — potongan HTML kanonik tiap komponen:
  - `components/badge.html` — **Badge** (Numeric &amp; Status, Dot)
  - `components/button.html` — **Button** (Primary, Icon, With Icon)
  - `components/card.html` — **Card** (Elevated, Action, Interactive)
  - `components/input-field.html` — **Input Field** (Text, With Icon)
  - `components/table.html` — **Table** (Standard, Interactive, Selectable)

## Daftar Screen

| No | Berkas | Judul Screen | Screen ID | Ukuran (px) |
|---|---|---|---|---|
| 1 | `screens/01-beranda.html` | Beranda — Pusat Karier & Alumni | `node_4674259225901803945` | 1366×2181 |
| 2 | `screens/02-berita.html` | Berita Karier & Kampus | `node_6721218216346868418` | 1366×1279 |
| 3 | `screens/03-pengumuman.html` | Pengumuman Resmi | `node_2524713480109776036` | 1366×1029 |
| 4 | `screens/04-lowongan.html` | Lowongan Kerja & Magang | `node_9227152344510665083` | 1366×1181 |
| 5 | `screens/05-detail-lowongan.html` | Detail Lowongan | `node_6547096489945802629` | 1366×1126 |
| 6 | `screens/06-direktori-alumni.html` | Direktori Alumni | `node_12808409550210187802` | 1366×1099 |
| 7 | `screens/07-masuk.html` | Masuk Portal | `node_11594413114093749790` | 1366×1024 |
| 8 | `screens/08-panel-admin.html` | Panel Admin PKA | `node_15241674780912994137` | 1366×1123 |

> Catatan: `StitchMCP.list_screens` dan `get_screen` tidak menyertakan resource screenshot terpisah (`screenshot: {}`), sehingga ekspor per layar berisi kode HTML lengkap (beserta aset yang tersemat di dalamnya), ditambah `project-thumbnail.png` sebagai pratinjau kanvas keseluruhan.
