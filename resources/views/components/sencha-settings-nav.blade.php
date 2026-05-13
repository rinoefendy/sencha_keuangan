@props([
    'navClass' => '',
])

<nav {{ $attributes->merge(['class' => 'sencha-pengaturan-subnav '.$navClass]) }} aria-label="Navigasi Pengaturan">
    @if (Route::has('pengaturan.index'))
        @php $hubActive = request()->routeIs('pengaturan.index'); @endphp
        <a href="{{ route('pengaturan.index') }}"
           class="sencha-pengaturan-subnav-link {{ $hubActive ? 'is-active' : '' }}">Ringkasan</a>
    @endif
    @can('superadmin')
        @if (Route::has('pengaturan.pengguna.index'))
            @php $usersActive = request()->routeIs('pengaturan.pengguna.*'); @endphp
            <a href="{{ route('pengaturan.pengguna.index') }}"
               class="sencha-pengaturan-subnav-link {{ $usersActive ? 'is-active' : '' }}">Pengguna</a>
        @endif
    @endcan
    @if (Route::has('pengaturan.akun.index'))
        @php $akunActive = request()->routeIs('pengaturan.akun.*'); @endphp
        <a href="{{ route('pengaturan.akun.index') }}"
           class="sencha-pengaturan-subnav-link {{ $akunActive ? 'is-active' : '' }}">Akun</a>
    @endif
</nav>
