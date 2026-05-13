@php
    $fmtIdr = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp
<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <div>
                    <h2 class="sencha-header-title mb-1">{{ $account->name }}</h2>
                    <p class="text-sm text-muted mb-0 font-mono">{{ $account->code }}
                        <span class="inline-flex align-middle ms-2" title="{{ $account->is_active ? 'Aktif' : 'Tidak aktif' }}">
                            <span class="sencha-account-status {{ $account->is_active ? 'is-active' : 'is-inactive' }}" aria-hidden="true"></span>
                        </span>
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 items-center">
                    <a href="{{ route('pengaturan.akun.categories.index', $account) }}" class="sencha-btn">Kategori &amp; subkategori</a>
                    <a href="{{ route('pengaturan.akun.transfer', ['from_account' => $account->id, 'redirect_to' => '/pengaturan/akun/'.$account->id]) }}" class="sencha-btn">Transfer antar akun</a>
                    <a href="{{ route('pengaturan.akun.edit', $account) }}" class="sencha-link">Ubah akun</a>
                </div>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <div class="sencha-card sencha-summary-grid mb-4" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(12rem, 1fr)); gap: 1rem;">
        <article>
            <h3 class="sencha-card-title text-sm">Saldo awal</h3>
            <p class="sencha-card-value text-xl">{{ $account->opening_balance !== null ? $fmtIdr($account->opening_balance) : '—' }}</p>
            <p class="sencha-card-hint text-muted text-xs mb-0">{{ $account->opening_balance === null ? 'Belum diisi saat pembuatan akun.' : 'Dari formulir tambah/ubah akun.' }}</p>
        </article>
        <article>
            <h3 class="sencha-card-title text-sm">Perkiraan saldo</h3>
            <p class="sencha-card-value text-xl">{{ $account->opening_balance !== null ? $fmtIdr($account->opening_balance) : '—' }}</p>
            <p class="sencha-card-hint text-muted text-xs mb-0">Sementara sama dengan saldo awal. Nanti dihitung dari pemasukan, pengeluaran, dan transfer.</p>
        </article>
    </div>

    @if ($account->description)
        <p class="text-sm text-muted mb-6">{{ $account->description }}</p>
    @endif

    <section id="entri-akun" class="sencha-card mb-4">
        <div class="sencha-header-row mb-4" style="border: none; padding: 0;">
            <h3 class="sencha-section-title mb-0">Entri untuk akun ini</h3>
            <div class="flex gap-2">
                <a href="#form-pemasukan-akun" class="sencha-btn sencha-btn-primary text-sm py-2">Pemasukan</a>
                <a href="#form-pengeluaran-akun" class="sencha-btn text-sm py-2">Pengeluaran</a>
            </div>
        </div>
        <p class="text-sm text-muted mb-4">Nomor akun sudah tertuju ke <strong>{{ $account->code }}</strong>. Pengiriman formulir akan dihubungkan ke modul transaksi pada tahap berikutnya.</p>

        <div id="form-pemasukan-akun" class="mb-6 pb-6 border-b border-[var(--billing-border)]">
            <h4 class="text-sm font-semibold mb-3" style="color: var(--billing-text);">Pemasukan</h4>
            <div class="grid gap-3 max-w-md opacity-75 pointer-events-none select-none" aria-hidden="true">
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Tanggal &amp; waktu</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Nominal (Rp)</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Keterangan</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
            </div>
            <p class="text-xs text-muted mt-2 mb-0">Form aktif menyusul.</p>
        </div>

        <div id="form-pengeluaran-akun">
            <h4 class="text-sm font-semibold mb-3" style="color: var(--billing-text);">Pengeluaran</h4>
            <div class="grid gap-3 max-w-md opacity-75 pointer-events-none select-none" aria-hidden="true">
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Tanggal &amp; waktu</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Nominal (Rp)</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
                <div>
                    <span class="block text-sm text-gray-600 mb-1">Keterangan</span>
                    <div class="border border-[var(--billing-border)] rounded-md px-3 py-2 text-sm bg-[rgba(15,23,42,0.5)]">—</div>
                </div>
            </div>
            <p class="text-xs text-muted mt-2 mb-0">Form aktif menyusul.</p>
        </div>
    </section>

    <section class="sencha-card">
        <h3 class="sencha-section-title">Riwayat transaksi</h3>
        <p class="text-sm text-muted mb-0">Daftar pemasukan, pengeluaran, dan transfer untuk akun ini akan tampil di sini setelah modul jurnal siap.</p>
    </section>
</x-app-layout>
