# Diskusi App Sencha — konsep akun, bucket, dan kategori

Dokumen ini **menyatukan**:
- tabel **tiga bucket** seperti di materi diskusi (Operasional, Owner, Cashflow/mengendap);
- pembahasan chat: **satu akun operasional inti**, pembagian **manual**, alur **transfer** (mis. 100 → 90 Profit + 10 mengendap);
- model **hierarki per bucket**: akun punya **kategori** dan **sub kategori** (boleh beda antar bucket; sub boleh nol).

**Sumber rencana panjang (backlog PR, checklist, shift Triyas, aset, dll.)** tetap di file Cursor:

`c:\Users\USER\.cursor\plans\diskusi_app_sencha_e6b9c9b5.plan.md`

Salinan **fokus konsep bucket + kategori** ada di repo ini agar tim dan implementasi Laravel merujuk satu file di **`docs/`**.

Rujukan terkait di repo: [Profil-Rino-Nur-Efendi.md](Profil-Rino-Nur-Efendi.md), [Laporan Porsi Kepemilikan Modal.md](Laporan%20Porsi%20Kepemilikan%20Modal.md), [PROMPT-ARSITEKTUR-APP-LARAVEL.md](PROMPT-ARSITEKTUR-APP-LARAVEL.md), **[REFERENSI-UI-DASHBOARD-AKUN.md](REFERENSI-UI-DASHBOARD-AKUN.md)** (contoh layar mobile ringkasan per akun + adaptasi PC).

---

## 1. Tiga bucket (sama dengan gambar / bagian rencana)

| Bucket | Peran | Catatan |
|--------|--------|--------|
| **Operasional** | Arus kas & biaya rutin bisnis | Penjualan, bahan, gaji, utilitas, dll. |
| **Owner** | Cabang pemilik (mis. **Rino** / **Yahya**) atau sub-bucket per pemilik | Modal, posting bagi hasil **manual**, jejak per pemilik. **Tidak wajib** mencatat nomor rekening bank per orang di level ini. |
| **Cashflow / dana cadangan / mengendap** | Dana yang **dialokasikan** menumpuk; rencana pengeluaran mengurangi saldo **bucket ini** | Riwayat di operasional/owner **tidak diubah**; setiap gerak = **transaksi baru** (alokasi masuk, transfer, pengeluaran dari cadangan). |

**Satu rekening bank vs banyak bucket:** di lapangan bisa **satu rekening fisik**; bucket di aplikasi = **pecahan pembukuan** (berapa “dianggap” operasional, owner, cadangan). **Transfer antar bucket** boleh hanya jurnal di aplikasi atau disertai mutasi bank — yang penting **dua sisi** tercatat (keluar sumber, masuk tujuan). Lihat penjelasan **Transfer eksplisit** di rencana asli.

---

## 2. Penyelarasan dengan pembahasan chat (Mei 2026)

| Topik | Keputusan bersama |
|--------|-------------------|
| Operasional | **Satu** bucket inti untuk **manajemen keuangan harian**: keluar masuk uang + riwayat (termasuk pembelian, dll.). |
| Akhir periode | Pembagian **selalu manual** (tidak ada rumus otomatis bawaan). |
| Alur uang | Contoh: saldo operasional **100** → **90** **transfer** ke **Profit/Owner**, lalu di sana dibagi manual ke kategori pemilik A & B; **10** **transfer** ke **mengendap** (nama akhir fleksibel). |
| Istilah “akun” di chat | **Bukan** login user (**users** di Laravel). **Akun** di sini = **bucket / wadah saldo** + hierarki kategori. |

Ini **tidak menghapus** tiga baris bucket di tabel atas: **satu operasional** = **satu** “wadah” operasional di aplikasi, bukan banyak outlet tanpa keputusan eksplisit nanti.

---

## 3. Model hierarki: Akun A / B / C (kategori & sub)

Digunakan untuk menjelaskan bahwa **setiap bucket punya pohon klasifikasi sendiri**:

- **Akun A**: mis. kategori **1–10**, masing-masing **3** sub.
- **Akun B**: overlap kategori dengan A (mis. **1, 4, 6**), plus kategori **11, 12**; masing-masing **2** sub.
- **Akun C**: hanya kategori **20** dan **21**; **20** punya **3** sub; **21** **tanpa** sub.

**Penjajaran dengan tiga bucket:** secara konsep, **A / B / C** bisa dipetakan ke **Operasional / Owner / Mengendap** (urutan dan nama final disepakati saat desain layar). Yang penting aturan desain:

- **Kategori + sub** boleh **berbeda per bucket**.
- Satu kategori boleh **0 sub** (transaksi/klasifikasi langsung di kategori).

**Selaras dengan rencana teknis di file Cursor:** *master kategori global* + **matriks visibilitas per bucket** (kategori mana aktif di bucket mana); opsi “aktifkan di semua bucket” untuk kategori umum (mis. biaya admin bank).

---

## 4. Ringkasan satu kalimat

**Operasional (satu inti)** mencatat harian; **manual** Anda **transfer** ke **Owner (profit per kategori pemilik)** dan ke **mengendap**; semua pergerakan **append-only** lewat transaksi/transfer; **kategori/sub** disetup **per bucket** seperti contoh A/B/C.

---

## 5. Yang masih utuh di rencana Cursor saja

Bagian berikut **tidak diduplikasi penuh** di file ini — buka plan Cursor:

- PR backlog (PR-01 … PR-08), shift & channel, Triyas, draft 1 jam, aset T÷M, stok, hutang, checklist bisnis lengkap.

---

## 6. Riwayat singkat file

| Versi | Catatan |
|-------|---------|
| 2026-05 | Gabungan foto bucket + chat penyelarasan + model A/B/C; rujuk plan Cursor untuk konteks penuh. |
