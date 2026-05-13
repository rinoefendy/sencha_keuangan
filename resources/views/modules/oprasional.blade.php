@php
    $accountLabels = $accounts->mapWithKeys(fn ($a) => [$a->id => $a->code.' — '.$a->name]);
@endphp
<x-app-layout>
    <x-slot name="header">
        <x-sencha-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Oprasional'],
        ]" />
        <div class="sencha-header-row">
            <h2 class="sencha-header-title">Oprasional</h2>
        </div>
    </x-slot>

    <section class="sencha-card sencha-section-card mb-6">
        <h3 class="sencha-section-title">Konteks akun (ALL)</h3>
        <p class="text-sm text-muted mb-3">Di layar ini Anda dalam mode <strong>semua akun</strong>. Untuk pemasukan atau pengeluaran, pilih dulu akun tujuan di bawah. Di <a href="{{ route('pengaturan.akun.index') }}" class="sencha-link">daftar akun</a> buka nama akun untuk detail.</p>
        <div class="max-w-md">
            <x-input-label for="oprasional_account_id" value="Akun untuk entri berikutnya" />
            <select id="oprasional_account_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                <option value="">— Semua akun: pilih tujuan —</option>
                @foreach ($accounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                @endforeach
            </select>
        </div>
        <p id="oprasional-account-hint" class="text-sm mt-3 mb-0 text-amber-400/90"></p>
    </section>

    <section id="entri" class="sencha-card mb-6">
        <h3 class="sencha-section-title mb-4">Entri pemasukan / pengeluaran</h3>
        <p id="oprasional-form-lock" class="text-sm text-muted mb-4">Form di bawah mengikuti akun yang dipilih di atas. Menyusul: shift, channel, dan alur persetujuan.</p>
        <div class="grid gap-4 md:grid-cols-2 opacity-60 pointer-events-none select-none" aria-hidden="true">
            <div class="border border-dashed border-[var(--billing-border)] rounded-lg p-4">
                <h4 class="text-sm font-semibold mb-2" style="color: var(--billing-text);">Pemasukan</h4>
                <div class="space-y-2 text-sm text-muted">Tanggal · Nominal · Keterangan — placeholder</div>
            </div>
            <div class="border border-dashed border-[var(--billing-border)] rounded-lg p-4">
                <h4 class="text-sm font-semibold mb-2" style="color: var(--billing-text);">Pengeluaran</h4>
                <div class="space-y-2 text-sm text-muted">Tanggal · Nominal · Keterangan — placeholder</div>
            </div>
        </div>
    </section>

    <x-module-placeholder-note />

    <section class="sencha-card sencha-section-card mb-4">
        <h3 class="sencha-section-title">Rencana fitur (sesuai diskusi)</h3>
        <ul class="sencha-steps-list text-muted mb-0">
            <li><strong>Shift 1 & Shift 2</strong> — pembeda pencatatan (tanpa jam wajib di master).</li>
            <li><strong>Channel pemasukan</strong> — tunai, QRIS, transfer, e-wallet (master channel).</li>
            <li><strong>Status</strong> — draf → menunggu persetujuan (Triyas) → terposting; edit kasir dalam jendela 1 jam setelah submit ke antrean.</li>
            <li><strong>Kasir</strong> — input per shift; <strong>admin</strong> — acc / koreksi pasca acc dengan jejak audit.</li>
        </ul>
    </section>

    <p class="text-muted text-sm mb-0">
        Untuk gambaran alur layar, buka file <code class="text-xs">docs/REFERENSI-UI-DASHBOARD-AKUN.md</code> di folder proyek — bagian <em>KEGIATAN</em> dan tombol pendapatan/belanja.
    </p>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sel = document.getElementById('oprasional_account_id');
                const hint = document.getElementById('oprasional-account-hint');
                const lock = document.getElementById('oprasional-form-lock');
                const labels = @json($accountLabels);
                if (!sel || !hint) {
                    return;
                }
                const sync = () => {
                    const v = sel.value;
                    if (!v) {
                        hint.textContent = 'Pilih akun tujuan terlebih dahulu — entri pemasukan/pengeluaran di modul ini akan mengarah ke akun tersebut.';
                        hint.classList.add('text-amber-400/90');
                        if (lock) {
                            lock.textContent = 'Pilih akun di atas agar konteks entri jelas (menyambung ke modul transaksi).';
                        }
                        return;
                    }
                    const label = labels[v] || '';
                    hint.textContent = 'Entri berikutnya akan ditujukan ke: ' + label + '.';
                    hint.classList.remove('text-amber-400/90');
                    if (lock) {
                        lock.textContent = 'Konteks aktif: ' + label + '. Form aktif dan penyimpanan menyusul.';
                    }
                };
                sel.addEventListener('change', sync);
                sync();
            });
        </script>
    @endpush
</x-app-layout>
