<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <h2 class="sencha-header-title">Ubah akun</h2>
                <a href="{{ route('pengaturan.akun.index') }}" class="sencha-link">Kembali ke daftar</a>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <div class="sencha-card max-w-xl">
        <form id="form-rekening" method="POST" action="{{ route('pengaturan.akun.update', $account) }}" class="space-y-2">
            @csrf
            @method('PUT')
            @include('accounts._form', ['account' => $account])
            <div class="flex items-center gap-3 pt-4">
                <x-primary-button>Simpan perubahan</x-primary-button>
                <a href="{{ route('pengaturan.akun.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
