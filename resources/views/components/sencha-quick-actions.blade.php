{{-- Aksi cepat: harus berada di dalam x-data Dashboard (event sencha-entri). --}}
@props([
    'entriVia' => 'dashboard',
])
<nav class="sencha-quick-actions" aria-label="Aksi cepat keuangan">
    @if ($entriVia === 'dashboard')
        <button type="button" class="sencha-quick-actions__btn" @click="$dispatch('sencha-entri', { flow: 'in' })">
            <span class="sencha-quick-actions__icon sencha-quick-actions__icon--in" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            </span>
            <span>Pemasukan</span>
        </button>
        <button type="button" class="sencha-quick-actions__btn" @click="$dispatch('sencha-entri', { flow: 'out' })">
            <span class="sencha-quick-actions__icon sencha-quick-actions__icon--out" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg>
            </span>
            <span>Pengeluaran</span>
        </button>
    @else
        <a href="{{ route('oprasional') }}#entri" class="sencha-quick-actions__btn">
            <span class="sencha-quick-actions__icon sencha-quick-actions__icon--in" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            </span>
            <span>Pemasukan</span>
        </a>
        <a href="{{ route('oprasional') }}#entri" class="sencha-quick-actions__btn">
            <span class="sencha-quick-actions__icon sencha-quick-actions__icon--out" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg>
            </span>
            <span>Pengeluaran</span>
        </a>
    @endif
    <a href="{{ route('pengaturan.akun.transfer') }}" class="sencha-quick-actions__btn">
        <span class="sencha-quick-actions__icon sencha-quick-actions__icon--xfer" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3h4v4"/><path d="M3 17v4h4"/><path d="m21 3-9 9"/><path d="m3 21 9-9"/></svg>
        </span>
        <span>Transfer</span>
    </a>
</nav>
