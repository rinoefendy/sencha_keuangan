# Prompt Design Laravel

> Acuan tunggal untuk tampilan, UX, dan implementasi frontend semua modul aplikasi berbasis Laravel (monolit Blade + JavaScript vanilla). Gunakan bersama dokumen arsitektur/teknis Laravel proyek Anda.

---

## Daftar Isi

1. [Bahasa & Gaya Visual](#1-bahasa--gaya-visual)
2. [Komponen UI Wajib](#2-komponen-ui-wajib)
3. [Standar UX](#3-standar-ux)
4. [Warna & Tipografi](#4-warna--tipografi)
5. [Struktur File Frontend](#5-struktur-file-frontend)
6. [Blade — Konvensi](#6-blade--konvensi)
7. [JavaScript Vanilla](#7-javascript-vanilla)
8. [CSS — Panduan](#8-css--panduan)
9. [Kebijakan UI Existing](#9-kebijakan-ui-existing)
10. [Checklist Frontend](#10-checklist-frontend)

---

## 1. Bahasa & Gaya Visual

| Aspek | Standar |
|---|---|
| Bahasa UI | **Indonesia** |
| Gaya visual | Modern, bersih, kontras jelas |
| Responsivitas | Mobile-friendly (wajib) |
| Tema | Konsisten di seluruh modul |

---

## 2. Komponen UI Wajib

Setiap halaman/modul wajib memiliki komponen berikut:

- **Topbar** — identitas aplikasi / nama modul aktif
- **Navigasi** — jelas, mudah diakses, menunjukkan posisi aktif (breadcrumb atau highlight menu)
- **Kartu ringkasan** — statistik atau info penting di bagian atas halaman utama
- **Tabel responsif** — data ditampilkan rapi, bisa di-scroll horizontal di layar kecil
- **Form validasi** — field error ditampilkan jelas per-input
- **Notifikasi sukses/gagal** — flash message atau alert yang muncul setelah aksi

### Struktur Layout Halaman Tipikal

```
┌─────────────────────────────────────┐
│              TOPBAR                 │
├──────────┬──────────────────────────┤
│          │   Breadcrumb / Judul     │
│   SIDE   ├──────────────────────────┤
│   NAV    │   Kartu Ringkasan        │
│          ├──────────────────────────┤
│          │   Tabel / Form / Konten  │
│          │                         │
└──────────┴─────────────────────────┘
```

---

## 3. Standar UX

### Alur Cepat
- **Klik minimal** — hindari langkah yang tidak perlu untuk aksi umum
- Shortcut atau tombol cepat untuk aksi yang sering dipakai

### Error & Validasi
- Pesan error harus **mudah dipahami pengguna awam** (bukan pesan teknis)
- Error field form ditampilkan **tepat di bawah field** terkait
- Error global ditampilkan di bagian atas form atau dalam notifikasi

### Konfirmasi Aksi Penting
- Hapus data → **dialog konfirmasi wajib**
- Submit form berdampak besar → konfirmasi sebelum submit
- Aksi tidak bisa dibatalkan → beri peringatan eksplisit

---

## 4. Warna & Tipografi

### Palet dasar (tema terang umum)

```css
/* Palet warna — sesuaikan dengan tema proyek */
:root {
    --color-primary:  #2563EB;  /* Biru utama */
    --color-success:  #16A34A;  /* Hijau sukses */
    --color-danger:   #DC2626;  /* Merah error/hapus */
    --color-warning:  #D97706;  /* Kuning peringatan */
    --color-neutral:  #6B7280;  /* Abu teks sekunder */
    --color-bg:       #F9FAFB;  /* Background halaman */
    --color-card:     #FFFFFF;  /* Background kartu */
}

/* Tipografi */
font-family: 'Inter', 'Segoe UI', sans-serif;
font-size: 14px;
line-height: 1.5;
```

### Ketentuan gradien & aksen biru (wajib dipatuhi AI & implementasi)

| Aturan | Detail |
|--------|--------|
| **Gradien aksen utama** | Hanya **gradasi biru → biru** (dua nuansa biru), misalnya `#3B82F6` → `#1D4ED8` atau `#60A5FA` → `#2563EB`. Dipakai untuk: judul brand, tombol primer, highlight pagination aktif, dll. |
| **Larangan warna** | **Jangan** memakai **ungu/violet** (`#8B5CF6`, `#A855F7`, dan setara) sebagai warna sekunder dalam gradien atau sebagai aksen utama UI. |
| **Glow / radial di latar gelap** | Jika halaman memakai tema gelap, efek radial di background hanya **biru** (mis. `rgba(59,130,246,…)`, `rgba(37,99,235,…)`), **bukan** ungu. |
| **Konsistensi token** | Di CSS gunakan variabel semantik (mis. `--color-primary` + `--color-primary-deep` atau `--billing-primary` + `--billing-secondary` dengan nilai biru), bukan hard-code ungu di komponen. |

Contoh token untuk tema gelap dengan nuansa Billing-like (tanpa ungu):

```css
:root {
    --billing-primary: #3b82f6;
    --billing-secondary: #1d4ed8; /* ujung gelap gradien biru, bukan ungu */
}
```

Tipografi proyek **Keuangan Sencha** pada layout aplikasi: **`Outfit`** (judul/aksi); halaman tamu mengikuti pola yang sama. Proyek lain boleh tetap **Inter** selaras baris tipografi di atas.

---

## 5. Struktur File Frontend

```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php       ← layout utama (topbar, nav, footer)
│   ├── components/             ← komponen Blade berulang
│   │   ├── alert.blade.php
│   │   ├── card.blade.php
│   │   └── table.blade.php
│   └── [modul]/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── css/
│   ├── app.css                 ← style global
│   └── [modul].css             ← style per modul (bila perlu)
└── js/
    ├── app.js                  ← inisialisasi global
    └── [fitur].js              ← script per fitur (PISAH!)
```

> **Aturan:** Script dipisah per fitur. Hindari satu file JS besar yang campur semua logika.

---

## 6. Blade — Konvensi

### Layout Utama

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Suport APP')</title>
    @stack('styles')
</head>
<body>
    @include('layouts.topbar')
    @include('layouts.sidebar')

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
```

### Komponen Berulang

```blade
{{-- Penggunaan @include --}}
@include('components.alert')
@include('components.card', ['judul' => 'Total Barang', 'nilai' => $total])

{{-- Atau class-based component --}}
<x-card judul="Total Barang" :nilai="$total" />
```

### Halaman Isi

```blade
{{-- resources/views/barang/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
    <h1>Daftar Barang</h1>
    @include('components.alert')
    {{-- konten halaman --}}
@endsection

@push('scripts')
    <script src="{{ asset('js/barang.js') }}"></script>
@endpush
```

---

## 7. JavaScript Vanilla

### Satu File Per Fitur

```javascript
// resources/js/barang.js — khusus modul barang
document.addEventListener('DOMContentLoaded', function () {
    initTabelBarang();
    initFormValidasi();
    initKonfirmasiHapus();
});

function initTabelBarang() { /* ... */ }
function initFormValidasi() { /* ... */ }
function initKonfirmasiHapus() { /* ... */ }
```

### AJAX / Polling Near-Realtime

```javascript
// Polling setiap 5 detik (near-realtime)
function pollData() {
    fetch('/dashboard/ringkasan', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => updateUI(data))
    .catch(err => console.error('Poll error:', err));
}

setInterval(pollData, 5000);
```

### Konfirmasi Hapus

```javascript
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function (e) {
        if (!confirm('Yakin ingin menghapus data ini? Aksi tidak bisa dibatalkan.')) {
            e.preventDefault();
        }
    });
});
```

### Validasi Form Client Side

```javascript
document.querySelector('#form-barang').addEventListener('submit', function (e) {
    const nama  = document.querySelector('#nama').value.trim();
    const harga = document.querySelector('#harga').value;
    let errors  = [];

    if (!nama)               errors.push('Nama barang wajib diisi.');
    if (!harga || harga < 0) errors.push('Harga tidak valid.');

    if (errors.length > 0) {
        e.preventDefault();
        document.querySelector('#error-box').innerHTML =
            errors.map(err => `<p>${err}</p>`).join('');
        document.querySelector('#error-box').style.display = 'block';
    }
});
```

> **Ingat:** Validasi client hanya untuk UX — validasi server (Laravel) **tetap wajib** dan bersifat final.

---

## 8. CSS — Panduan

```css
/* Tabel responsif */
.table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Card ringkasan */
.card-summary {
    background: var(--color-card);
    border-radius: 8px;
    padding: 1.25rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
}

/* Alert / notifikasi */
.alert {
    padding: .75rem 1rem;
    border-radius: 6px;
    margin-bottom: 1rem;
}
.alert-success { background: #d1fae5; color: #065f46; }
.alert-danger   { background: #fee2e2; color: #991b1b; }
.alert-warning  { background: #fef3c7; color: #92400e; }

/* Tombol utama */
.btn-primary {
    background: var(--color-primary);
    color: #fff;
    border: none;
    padding: .5rem 1.25rem;
    border-radius: 6px;
    cursor: pointer;
}
.btn-primary:hover { opacity: .9; }
```

---

## 9. Kebijakan UI Existing

Jika modul/halaman sudah memiliki tampilan yang berjalan:

- **Utamakan parity** — jangan rombak tampilan tanpa persetujuan pengguna/admin
- Perubahan UI hanya dilakukan bila ada permintaan eksplisit atau ada bug tampilan
- Perubahan minor (warna, spacing) boleh diusulkan tapi tetap butuh persetujuan

---

## 10. Checklist Frontend

```
[ ] Layout utama pakai @extends / @yield (bukan copy-paste per halaman)
[ ] @csrf ada di semua form POST/PUT/DELETE
[ ] meta[name="csrf-token"] ada di <head> layout utama
[ ] Script dipisah per fitur (bukan 1 file global besar)
[ ] Validasi form ada di client DAN server
[ ] Konfirmasi dialog untuk aksi hapus / irreversible
[ ] Tabel punya wrapper overflow-x untuk responsivitas
[ ] Flash message (sukses/gagal) ditampilkan setelah redirect
[ ] CSRF token disertakan di semua AJAX request
[ ] Pesan error menggunakan bahasa Indonesia yang mudah dipahami
[ ] Tidak ada framework frontend berat yang tidak diperlukan
[ ] Gradien aksen utama hanya biru→biru; tidak memakai ungu/violet sebagai warna sekunder
[ ] Di tema gelap, radial glow latar hanya biru (bukan ungu)
```
