<x-app-layout>
    <x-slot name="header">
        <x-sencha-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan'],
        ]" />
        <div class="sencha-header-row">
            <h2 class="sencha-header-title">Laporan</h2>
        </div>
    </x-slot>

    <x-module-placeholder-note />

    <section class="sencha-card sencha-section-card mb-4">
        <h3 class="sencha-section-title">Rencana keluaran</h3>
        <ul class="sencha-steps-list text-muted mb-0">
            <li>Filter <strong>tanggal</strong>, <strong>shift</strong>, <strong>kasir</strong> — ringkasan pemasukan (per channel), pengeluaran, detail baris.</li>
            <li>Agregat <strong>lintas bucket</strong> per kategori (“Semua akun”) bila diperlukan.</li>
            <li>Ekspor PDF/Excel — tahap setelah laporan web stabil.</li>
        </ul>
    </section>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="sencha-card">
            <h4 class="text-sm font-semibold text-gray-800 mb-2">Contoh daftar laporan</h4>
            <ul class="text-sm text-muted space-y-1 mb-0 list-disc ps-5">
                <li>Buku kas harian / bulanan</li>
                <li>Arus kas sederhana</li>
                <li>Antrean persetujuan (admin)</li>
            </ul>
        </div>
        <div class="sencha-card">
            <h4 class="text-sm font-semibold text-gray-800 mb-2">Yang akan Anda koreksi</h4>
            <p class="text-sm text-muted mb-0">Urutan prioritas laporan, kolom wajib, dan format ekspor bisa ditulis di sini atau di <code class="text-xs">docs/</code> setelah Anda coba navigasi menu.</p>
        </div>
    </div>
</x-app-layout>
