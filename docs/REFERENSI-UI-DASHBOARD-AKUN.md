# Referensi UI — dashboard per akun (contoh mobile, adaptasi PC)

> **Tujuan:** Menjaga **satu bahasa desain** antara konsep bucket ([DISKUSI-APP-SENCHA.md](DISKUSI-APP-SENCHA.md)) dan **layar ringkasan** yang mirip aplikasi keuangan pribadi/usaha kecil di HP. Ini **contoh**: nama akun di screenshot (RINONET, SENCHA, MDC, STB, ALL) **boleh berbeda** dengan produk akhir; yang dipegang adalah **pola struktur**.

**Platform:** Pola dirancang **mobile-first** (scroll horizontal tab, tombol besar); **PC** menyesuaikan tanpa mengubah alur (lihat adaptasi di bawah).

---

## 1. Susunan layar (dari atas ke bawah)

| Zona | Isi | Fungsi |
|------|-----|--------|
| **Header** | Judul akun aktif + mata uang (mis. `Sencha (IDR)`), menu, cari, daftar | Konteks “sedang melihat akun mana” |
| **Tab akun (horizontal)** | `ALL` + daftar akun/bucket (contoh: RINONET, SENCHA, MDC, STB) | Pindah **wadah saldo** / gabungan ALL; setiap tab = filter data ringkasan & aksi |
| **Tab mode (3 besar)** | **RINGKASAN** · **ANGGARAN** · **KEGIATAN** | Ringkasan angka; anggaran/plafon kategori; riwayat transaksi |
| **Blok angka** | **Hijau:** saldo saat ini, saldo bulan, pendapatan minggu/bulan/YTD · **Merah:** belanja hari/minggu/bulan/YTD | Sama konsep untuk tiap tab akun yang dipilih |
| **Aksi transaksi (baris 1)** | **BERULANG** · **PENDAPATAN** · **BELANJA** | Entri cepat: tetap, masuk, keluar |
| **Aksi alat (baris 2)** | **KALENDER** · **BAGAN** · **TRANSFER** | Lihat per tanggal; grafik; **Transfer antar akun/bucket** (selaras konsep transfer manual akhir bulan) |

---

## 2. Pemetaan ke konsep produk Sencha

| Elemen UI contoh | Arti di produk (disesuaikan) |
|------------------|-------------------------------|
| Tab **ALL** | Agregat lintas bucket yang diizinkan untuk user ini |
| Tab **RINONET / SENCHA / …** | **Bucket** atau **sub-usaha** / proyek dengan saldo terpisah (bukan login user) |
| **RINGKASAN** | Angka kunci per bucket terpilih |
| **ANGGARAN** | Plafon/target per **kategori** (dan sub jika ada) — sesuai matriks per bucket |
| **KEGIATAN** | Jurnal baris: pemasukan, pengeluaran, transfer |
| **TRANSFER** | **Transfer Akun** (pasangan keluar–masuk antar bucket), **manual** |

**Kategori & subkategori** tidak wajib tampil di layar **RINGKASAN**; masuk utamanya lewat **ANGGARAN**, filter **KEGIATAN**, atau form entri **BELANJA** / **PENDAPATAN**.

---

## 3. Adaptasi **PC** (tanpa mengubah alur)

| Mobile | PC (usul) |
|--------|-----------|
| Tab akun scroll horizontal | **Tab horizontal** tetap di atas konten utama, atau **dropdown “Akun aktif”** + daftar samping **opsional** jika akun banyak |
| Tiga tombol RINGKASAN / ANGGARAN / KEGIATAN | **Tab** atau **sub-nav** horizontal di bawah header; lebar besar = jarak dan ikon kecil boleh |
| Dua baris tombol berwarna | **Toolbar** sama isinya; bisa **grup kanan** (Pendapatan/Belanja) dan **grup kiri** (Kalender/Bagan/Transfer) |
| Satu kolom angka | **Grid 2 kolom** pada layar lebar (mis. pendapatan kiri, pengeluaran kanan) agar tidak terlalu panjang |
| Sentuh | Mouse + **keyboard** (tab order) untuk aksesibilitas |

Prinsip dari [PROMPT-DESIGN-LARAVEL.md](PROMPT-DESIGN-LARAVEL.md): **responsif**, **kontras jelas** (hijau/merah untuk alur dana), **Bahasa Indonesia**.

---

## 4. Yang belum ditentukan di contoh (untuk fase berikut)

- Urutan pasti tab akun vs **hanya** tiga bucket (Operasional / Owner / Mengendap) vs **lebih banyak** sub-akun seperti contoh.
- Apakah **BERULANG** menjadi fitur fase 1 atau ditunda.
- Detail layar **BAGAN** dan **KALENDER** (cukup link ke laporan Blade dulu atau modul penuh nanti).

---

## 5. Riwayat

| Tanggal | Catatan |
|---------|---------|
| 2026-05 | Dokumen dari contoh screenshot mobile user; diselaraskan dengan diskusi bucket + transfer. |
