<x-app-layout>
    <x-slot name="header">
        <x-sencha-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Aset'],
        ]" />
        <div class="sencha-header-row">
            <h2 class="sencha-header-title">Aset</h2>
        </div>
    </x-slot>

    <x-module-placeholder-note />

    <section class="sencha-card sencha-section-card mb-4">
        <h3 class="sencha-section-title">Rencana fitur (ringkas)</h3>
        <ul class="sencha-steps-list text-muted mb-0">
            <li>Daftar perlengkapan &amp; aset; <strong>informatif</strong> — penyusutan tidak mengubah saldo kas otomatis.</li>
            <li>Model tampilan: agregat <strong>T ÷ M</strong> (bulan sejak perolehan), <strong>Σ</strong> antar item; bacaan harian ≈ ÷ 30; opsional garis lurus jika masa manfaat diisi.</li>
            <li>Link ke transaksi keuangan: <strong>tidak wajib</strong>.</li>
        </ul>
    </section>

    <div class="sencha-card max-w-xl">
        <p class="text-sm text-muted mb-0">Tabel aset, form tambah, dan laporan akan menyusul sesuai prioritas fase.</p>
    </div>
</x-app-layout>
