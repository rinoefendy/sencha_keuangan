@php
    use App\Models\User;
@endphp
<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <h2 class="sencha-header-title">Edit pengguna</h2>
                <a href="{{ route('pengaturan.pengguna.index') }}" class="sencha-link">Kembali ke daftar</a>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <div class="sencha-card max-w-xl">
        <form method="POST" action="{{ route('pengaturan.pengguna.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $user->name)" required autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="role" value="Peran" />
                <select id="role" name="role" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                    <option value="{{ User::ROLE_USER }}" @selected(old('role', $user->role) === User::ROLE_USER)>Pengguna</option>
                    <option value="{{ User::ROLE_SUPERADMIN }}" @selected(old('role', $user->role) === User::ROLE_SUPERADMIN)>Superadmin</option>
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <hr class="border-gray-200">

            <p class="text-sm text-gray-500">Kosongkan kolom kata sandi jika tidak ingin mengubahnya.</p>

            <div>
                <x-input-label for="password" value="Kata sandi baru" />
                <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Ulangi kata sandi baru" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" autocomplete="new-password" />
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Simpan perubahan</x-primary-button>
                <a href="{{ route('pengaturan.pengguna.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
