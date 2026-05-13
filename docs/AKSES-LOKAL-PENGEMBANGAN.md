# Akses lokal saat membangun aplikasi (paling sederhana)

Selama development di **komputer Anda saja**, Anda **tidak perlu** mengatur IP HP, Virtual Host khusus LAN, atau firewall. Cukup pola berikut.

---

## Yang biasanya sudah jalan

1. **XAMPP** — nyalakan **MySQL** saja (kalau database pakai MySQL di XAMPP). **Apache bisa dimatikan** jika Anda tidak memakai XAMPP untuk membuka Laravel.
2. **Folder project:** `...\Keuangan Sencha`

---

## Cara buka aplikasi di browser (PC)

### Opsi A — Tanpa mengatur Apache (disarankan saat coding)

Di folder project, jalankan di **Command Prompt** atau **PowerShell**:

```bat
php artisan serve
```

Lalu di browser buka:

**http://127.0.0.1:8000**

atau **http://localhost:8000**

Ini yang paling biasa dipakai saat Laravel masih dikembangkan.

---

### Opsi B — Pakai Apache XAMPP

Hanya kalau Anda sudah mengarahkan Virtual Host Apache ke folder **`public`** project ini.  
Lalu buka sesuai alamat yang Anda pakai di XAMPP, misalnya:

**http://localhost** atau **http://127.0.0.1**

---

## Tampilan (CSS/JS): pilih satu

| Cara | Perintah | Kapan |
|------|-----------|--------|
| **Ada hot reload** | `npm run dev` (terminal terpisah) | Saat sering mengubah tampilan |
| **Cukup build sekali** | `npm run build` | Kalau tidak mau jalankan Node terus |

`APP_URL` di `.env` untuk mode ini biasanya tetap **`http://localhost`** atau **`http://127.0.0.1:8000`** jika Anda pakai `php artisan serve` dengan port default.

---

## Hal yang **belum** perlu Anda pikirkan sekarang

- Akses dari **HP / IP LAN**
- Mengisi **`VITE_DEV_SERVER_PUBLIC`**
- File **`apache-vhost-keuangan-sencha.conf`** untuk HP  
Itu baru ketika Anda sengaja mau tes dari WiFi lain. Panduan ada di **`XAMPP-AKSES-DARI-HP.md`**.

---

## Ringkas

1. Nyalakan **MySQL** (XAMPP).  
2. `php artisan serve`  
3. Buka **http://127.0.0.1:8000**  
4. (Opsional) `npm run dev` atau `npm run build` untuk aset front-end.

Itu pola “seperti biasa” selama masa pembangunan.
