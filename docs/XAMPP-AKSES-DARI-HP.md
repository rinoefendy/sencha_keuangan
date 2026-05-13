# Akses Keuangan Sencha dari HP (XAMPP + WiFi/LAN sama)

> **Selama masih membangun di PC saja**, Anda tidak perlu dokumen ini.  
> Ikuti panduan ringkas: **[AKSES-LOKAL-PENGEMBANGAN.md](./AKSES-LOKAL-PENGEMBANGAN.md)** (`php artisan serve` → buka http://127.0.0.1:8000).  
> **File ini** hanya untuk nanti ketika Anda ingin buka aplikasi dari **HP** satu WiFi.

---

Anda **tidak** bisa memakai `localhost` di HP — `localhost` di HP artinya **HP sendiri**. Pakai **IP komputer** tempat XAMPP jalan.

## 0) Cek IP PC (boleh berubah setelah restart router)

Buka **CMD** → `ipconfig` → catat **IPv4** (contoh pernah: `192.168.1.4` lewat **Ethernet**).

Di HP, buka: **`http://IP-ANDA`** mis. `http://192.168.1.4`  
Kalau XAMPP Apache pakai port **8080**: `http://192.168.1.4:8080`

---

## 1) Apache harus melayani folder `public` Laravel

Laravel **wajib** entry-nya ke folder **`public`**, bukan root project.

1. Buka file XAMPP (biasanya):
   - `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. **Tambahkan** isi dari file contoh di repo ini (salin seluruh blok):
   - `docs/apache-vhost-keuangan-sencha.conf`
3. Di `C:\xampp\apache\conf\httpd.conf` pastikan baris ini **tidak** dikomentari:

   ```apache
   Include conf/extra/httpd-vhosts.conf
   ```

4. **Restart** Apache dari XAMPP Control Panel.

---

## 2) File `.env` di project (setelah bisa buka dari browser)

```env
APP_URL=http://192.168.1.4
```

(ganti IP sesuai `ipconfig`; tambah `:8080` jika pakai port itu)

Lalu di folder project jalankan:

```text
php artisan config:clear
```

---

## 3) Aset front-end (Vite)

**Paling mudah:** di PC, sekali jalan:

```text
npm run build
```

HP cukup akses Apache saja (port 80/8080), **tanpa** port 5173.

**Kalau** Anda rutin pakai `npm run dev`, isi di `.env`:

```env
VITE_DEV_SERVER_PUBLIC=192.168.1.4
```

(ganti IP) lalu buka firewall untuk port **5173** (lihat skrip opsional di bawah).

---

## 4) Windows Firewall

Apache harus boleh masuk dari jaringan **Private**.

- **Cara cepat uji:** matikan firewall sementara; jika HP langsung bisa, berarti perlu aturan firewall.
- **Cara benar:** izinkan **Apache HTTP Server** untuk jaringan privat, atau jalankan skrip PowerShell **Run as administrator**:
  - `scripts/buka-firewall-xampp.ps1`

---

## 5) Cek di PC dulu

Sebelum HP, di **browser PC** buka:

- `http://127.0.0.1` atau `http://localhost`
- lalu `http://192.168.1.4` (IP Anda)

Kalau `127.0.0.1` jalan tapi IP tidak, biasanya **firewall** atau Apache hanya listen localhost (jarang di XAMPP default).

---

## 6) HP harus satu jaringan

HP WiFi harus **satu router/subnet** dengan PC (bukan data seluler). AP isolation / guest WiFi kadang memblokir antar perangkat.

---

## File bantuan di repo

| File | Fungsi |
|------|--------|
| `docs/apache-vhost-keuangan-sencha.conf` | Contoh VirtualHost, tempel ke `httpd-vhosts.conf` |
| `scripts/buka-firewall-xampp.ps1` | (Opsional) buka port 80, 8080, 5173 di firewall |

Sesuaikan **path** di file vhost jika folder project Anda dipindah.

---

## Kalau yang muncul dashboard XAMPP / folder `htdocs`

Artinya request ke `http://IP-PC` masuk ke **VirtualHost lain** (biasanya `htdocs`). **Letakkan blok Keuangan Sencha di atas** blok default XAMPP di `httpd-vhosts.conf`, atau **komentari** VirtualHost `htdocs` sementara untuk uji.
