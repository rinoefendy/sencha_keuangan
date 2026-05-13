<header class="sencha-topbar" role="banner">
    <div class="sencha-topbar-inner">
        <a href="{{ route('dashboard') }}" class="sencha-topbar-brand">{{ config('app.name') }}</a>

        @auth
            <nav class="sencha-topbar-actions" aria-label="Menu pengguna">
                <a href="{{ route('profile.edit') }}" class="sencha-topbar-link">{{ Auth::user()->name }}@if (Auth::user()->isSuperAdmin()) <span class="text-xs font-normal text-amber-400">(Superadmin)</span>@endif</a>
                <form method="POST" action="{{ route('logout') }}" class="sencha-inline-form">
                    @csrf
                    <button type="submit" class="sencha-topbar-logout">Keluar</button>
                </form>
            </nav>
        @endauth
    </div>
</header>
