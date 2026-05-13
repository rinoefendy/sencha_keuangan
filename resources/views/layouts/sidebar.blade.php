@php
    $mainNav = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'match' => 'dashboard'],
        ['label' => 'Oprasional', 'frozen' => true],
        ['route' => 'aset', 'label' => 'Aset', 'match' => 'aset'],
        ['route' => 'laporan', 'label' => 'Laporan', 'match' => 'laporan'],
        ['route' => 'pengaturan.index', 'label' => 'Pengaturan', 'match' => 'pengaturan.*'],
    ];
@endphp
<aside class="sencha-sidebar" aria-label="Menu utama">
    <nav class="sencha-sidebar-nav">
        @foreach ($mainNav as $item)
            @if (! empty($item['frozen']))
                <span class="sencha-sidebar-link is-disabled" title="Sementara dinonaktifkan — entri dari Dashboard">{{ $item['label'] }}</span>
            @elseif (! empty($item['route']) && Route::has($item['route']))
                @php
                    $isActive = isset($item['match']) && request()->routeIs($item['match']);
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="sencha-sidebar-link {{ $isActive ? 'is-active' : '' }}">{{ $item['label'] }}</a>
            @else
                <span class="sencha-sidebar-link is-disabled" title="Rute belum terdaftar">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
    <p class="sencha-sidebar-footnote text-muted">Oprasional <strong>sementara dibekukan</strong>. Modul lain selain Dashboard &amp; Akun masih <strong>kerangka</strong>.</p>
</aside>
