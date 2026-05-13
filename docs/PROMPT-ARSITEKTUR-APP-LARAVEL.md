# AI Guidelines — Laravel Project

> Dokumen tunggal sebagai acuan AI untuk semua saran, coding, refactor, dan troubleshooting proyek berbasis Laravel. Mencakup: panduan AI, arsitektur, keamanan backend, dan standar database.

---

## Daftar Isi

1. [Konteks Lingkungan](#1-konteks-lingkungan)
2. [Format Jawaban AI](#2-format-jawaban-ai)
3. [Preferensi Eksekusi](#3-preferensi-eksekusi)
4. [Arsitektur](#4-arsitektur)
5. [Backend & Keamanan](#5-backend--keamanan)
6. [Database & Migration](#6-database--migration)
7. [Checklist Go-Live](#7-checklist-go-live)

---

## 1. Konteks Lingkungan

| Aspek | Nilai |
|---|---|
| OS | Windows 10/11 |
| Server lokal | XAMPP (Apache + MySQL) |
| Folder kerja | `D:\Suport APP` |
| Deploy | Local server (LAN/offline-first) |
| PC | Selalu ON |

---

## 2. Format Jawaban AI

Setiap respons AI **wajib** mengikuti urutan berikut:

1. **Ringkasan solusi singkat** — Jelaskan apa yang akan dilakukan, dalam 2–4 kalimat.
2. **Rencana / langkah eksekusi bertahap** — Langkah-langkah berurutan yang jelas.
3. **Perubahan file** — Sertakan path lengkap + fungsi tiap file; termasuk migration, route, controller bila relevan.
4. **Cara uji** — Perintah `artisan`, skenario browser, atau curl bila perlu.
5. **Risiko, mitigasi, rollback** — Apa yang bisa salah dan bagaimana pemulihannya.

---

## 3. Preferensi Eksekusi

- Utamakan solusi **sederhana, stabil, mudah dirawat** (idempotent migration, test ringan untuk logika kritis).
- Jelaskan **dampak perubahan ke operasional harian admin** (cache config, `php artisan migrate`, permission `storage/`, `bootstrap/cache/`, dll.).
- Jika ada **beberapa opsi**, rekomendasikan **1 opsi terbaik** + alasan singkat.
- Berikan **checklist final** sebelum go-live.

### Batasan yang Tidak Boleh Dilanggar AI

| ❌ Jangan | ✅ Lakukan sebagai gantinya |
|---|---|
| Ubah arsitektur monolit tanpa persetujuan | Ajukan pertanyaan klarifikasi dulu |
| Tambah paket Composer tanpa evaluasi | Evaluasi kebutuhan + aktif dipelihara |
| Pindah ke full SPA / microservices | Tetap Laravel + Blade + MySQL |
| Gunakan Node.js sebagai backend utama | Node.js hanya untuk modul realtime bila perlu |
| Expose error teknis ke browser pengguna | Log ke `storage/logs`, tampilkan pesan ramah |

---

## 4. Arsitektur

### Stack Utama

| Layer | Teknologi |
|---|---|
| Backend | **Laravel** (PHP) — framework utama |
| Database | **MySQL** via XAMPP |
| ORM | **Eloquent** + Query Builder |
| View/Template | **Blade** (server-rendered) |
| Web Server | **Apache** (XAMPP) — entry: `public/index.php` |
| Dependency Manager | **Composer** (wajib, bukan opsional) |
| Frontend Interaksi | **JavaScript Vanilla** |
| Asset Build (opsional) | Vite/NPM — hanya untuk build dev, artefak statis di-deploy |

### Model Aplikasi

```
┌─────────────────────────────────────────────────────────────┐
│                    MONOLITHIC WEB APP                       │
│                                                             │
│  Browser → Apache → Laravel Router → Controller            │
│                                  ↓                         │
│                           Service Layer (bila perlu)        │
│                                  ↓                         │
│                    Eloquent / Query Builder                  │
│                                  ↓                         │
│                              MySQL DB                       │
│                                  ↓                         │
│                          Blade View (HTML)                  │
│                                  ↓                         │
│                           Browser (render)                  │
└─────────────────────────────────────────────────────────────┘
```

### Prinsip Arsitektur

**✅ Wajib Diikuti**
- Monolitik server-rendered — bukan SPA, bukan microservices
- Semua logika bisnis di backend Laravel (PHP)
- Data final selalu disimpan di MySQL
- Entry publik hanya melalui `public/index.php`
- JavaScript vanilla untuk interaksi UI — hindari framework frontend berat

**❌ Dilarang**
- Node.js/Express sebagai backend utama pengganti Laravel
- Full SPA (React/Vue/Angular sebagai inti aplikasi)
- Full microservices tanpa persetujuan
- Runtime Node.js di server produksi untuk fitur inti

### Struktur Folder Laravel

```
D:\Suport APP\[nama-proyek]\
├── app/
│   ├── Http/
│   │   ├── Controllers/       ← logika request-response
│   │   ├── Middleware/        ← auth, CSRF, dll.
│   │   └── Requests/          ← Form Request validation
│   ├── Models/                ← Eloquent models
│   ├── Services/              ← service layer (bila perlu)
│   └── Policies/              ← RBAC policies
├── database/
│   ├── migrations/            ← perubahan skema (versi terkontrol)
│   └── seeders/               ← data awal/dev
├── resources/
│   ├── views/                 ← Blade templates
│   │   ├── layouts/
│   │   └── components/
│   ├── css/                   ← sumber CSS
│   └── js/                    ← sumber JS per fitur
├── routes/
│   ├── web.php                ← route utama (CSRF enabled)
│   └── api.php                ← route API (bila ada)
├── public/                    ← entry point + asset statis
├── storage/logs/              ← log aplikasi
└── .env                       ← konfigurasi sensitif (TIDAK di-commit)
```

### Kebijakan Realtime

| Kebutuhan | Solusi |
|---|---|
| Near-realtime (3–10 detik) | **Polling/AJAX** ke route Laravel |
| Realtime murni | **Node.js terpisah** (WebSocket saja) + integrasi ke Laravel broadcasting/queue |

> Node.js realtime hanya sebagai modul tambahan — **tidak menggantikan Laravel** sebagai backend inti.

---

## 5. Backend & Keamanan

### Akses Database

```php
// ✅ Aman — Eloquent (diutamakan)
$users = User::where('status', $status)->get();

// ✅ Aman — Query Builder dengan binding
DB::table('orders')->where('user_id', $userId)->get();

// ✅ Raw dengan binding eksplisit (bila terpaksa)
DB::select('SELECT * FROM users WHERE id = ?', [$request->id]);

// ❌ HINDARI — raw query dari input user tanpa binding
DB::statement("SELECT * FROM users WHERE id = " . $request->id); // BERBAHAYA
```

### Output HTML (Blade)

```blade
{{-- ✅ Escape otomatis — default untuk semua output --}}
{{ $data->nama }}

{{-- ⚠️ Raw output — HANYA untuk sumber tepercaya yang sudah disetujui --}}
{!! $html_tepercaya !!}
```

### CSRF

```blade
{{-- Wajib di setiap form Blade --}}
<form method="POST" action="/simpan">
    @csrf
    ...
</form>
```

```javascript
// AJAX ke route web — sertakan CSRF token
fetch('/route', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json'
    },
    body: JSON.stringify(data)
});
```

> Endpoint yang dikecualikan dari CSRF **wajib didokumentasikan** di `VerifyCsrfToken.php`.

### Validasi Input

```php
// Form Request (diutamakan untuk form kompleks)
class SimpanBarangRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama'  => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama barang wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
        ];
    }
}

// Inline validation (form sederhana)
$validated = $request->validate([
    'nama'  => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
]);
```

> **Wajib:** Validasi di **client (JS)** dan **server (Laravel)** — jangan andalkan salah satu saja.

### Autentikasi & Otorisasi

```php
// Middleware auth di routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('/barang', BarangController::class);
});

// Policy (RBAC)
class BarangPolicy
{
    public function update(User $user, Barang $barang): bool
    {
        return $user->role === 'admin' || $user->id === $barang->user_id;
    }
}

// Penggunaan di Controller
public function update(Request $request, Barang $barang)
{
    $this->authorize('update', $barang); // Lempar 403 bila tidak berhak
}
```

> **Aturan:** Jangan hanya sembunyikan tombol di UI. Otorisasi **wajib di backend**.

### Konfigurasi Sensitif

```dotenv
# .env — TIDAK BOLEH di-commit ke repository
APP_KEY=base64:xxxx...
DB_PASSWORD=password_rahasia
APP_ENV=production
APP_DEBUG=false   # WAJIB false di produksi
```

```gitignore
# .gitignore
.env
.env.*
!.env.example
```

### Error Handling

```php
try {
    // proses bisnis
} catch (\Exception $e) {
    Log::error('Gagal simpan barang: ' . $e->getMessage());

    return back()
        ->withInput()
        ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
}
```

```blade
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
```

> Detail teknis hanya ke `storage/logs/laravel.log` — **tidak pernah** tampil di browser pengguna akhir.

---

## 6. Database & Migration

### Konvensi Penamaan

| Elemen | Konvensi | Contoh |
|---|---|---|
| Tabel | `snake_case` plural | `detail_transaksi` |
| Kolom | `snake_case` | `tanggal_masuk`, `harga_jual` |
| Foreign key | `[tabel_singular]_id` | `barang_id`, `user_id` |
| Model | `PascalCase` singular | `Barang`, `DetailTransaksi` |
| Route | `kebab-case` | `/detail-transaksi` |
| Controller | `PascalCase` + Controller | `BarangController` |

### Template Migration

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 255);
            $table->decimal('harga', 12, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->foreignId('kategori_id')->constrained('kategori')->onDelete('restrict');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
```

### Perintah Migration

```bash
php artisan migrate               # jalankan migration baru
php artisan migrate --force       # produksi (non-interaktif)
php artisan migrate:rollback      # rollback 1 batch terakhir
php artisan migrate:status        # cek status migration
php artisan migrate:fresh --seed  # reset total (DEV ONLY)
```

### Eloquent — Best Practice

```php
class Barang extends Model
{
    use SoftDeletes;

    protected $fillable = ['nama', 'harga', 'stok', 'kategori_id', 'aktif'];

    protected $casts = [
        'harga' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}

// Query umum
$barang = Barang::with('kategori')
    ->where('aktif', true)
    ->orderBy('nama')
    ->paginate(20);

// Soft delete
$barang->delete();            // soft delete
Barang::withTrashed()->get(); // termasuk yang dihapus
$barang->restore();           // pulihkan
```

### Seeder

```php
class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Elektronik', 'aktif' => true],
            ['nama' => 'Pakaian',    'aktif' => true],
        ];

        foreach ($data as $item) {
            Kategori::firstOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
```

```bash
php artisan db:seed                         # semua seeder
php artisan db:seed --class=KategoriSeeder  # seeder tertentu
```

> ⚠️ Jangan masukkan data sensitif produksi ke seeder yang ikut ke repository.

### Migrasi dari Sistem Lama

1. **Backup** database lama sebelum apapun
2. Buat migration Laravel untuk skema baru
3. Buat script import yang **idempotent** (aman dijalankan berulang)
4. Validasi data setelah import (jumlah record, sample data)
5. Dokumentasikan mapping kolom lama → kolom baru
6. Siapkan rollback: backup restore atau `migration down()`

---

## 7. Checklist Go-Live

```
[ ] php artisan config:cache
[ ] php artisan route:cache
[ ] php artisan view:cache
[ ] php artisan migrate --force
[ ] Storage & bootstrap/cache permission: 775
[ ] APP_DEBUG=false di .env produksi
[ ] APP_KEY sudah di-set
[ ] .env tidak ikut ke repo (.gitignore)
[ ] Backup database sebelum deploy
[ ] Semua input divalidasi di server (Form Request / validate())
[ ] Output Blade pakai {{ }} bukan {!! !!}
[ ] @csrf ada di semua form POST/PUT/DELETE
[ ] Middleware auth melindungi semua route sensitif
[ ] Policy/Gate untuk otorisasi per aksi (bukan hanya UI)
[ ] Error teknis hanya ke log, bukan ke browser user
[ ] Semua perubahan skema via migration (tidak manual phpMyAdmin)
[ ] Seeder tidak mengandung data sensitif produksi
```
