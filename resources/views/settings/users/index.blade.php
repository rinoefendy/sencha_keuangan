<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <h2 class="sencha-header-title">Pengguna</h2>
                <a href="{{ route('pengaturan.pengguna.create') }}" class="sencha-btn sencha-btn-primary">Tambah pengguna</a>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <div class="sencha-table-wrap mb-4">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700">Nama</th>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700">Email</th>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700">Peran</th>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700 hidden sm:table-cell">Terdaftar</th>
                    <th scope="col" class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @if ($user->isSuperAdmin())
                                <span class="text-amber-400 font-medium">Superadmin</span>
                            @else
                                <span class="text-gray-600">Pengguna</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 hidden sm:table-cell">{{ $user->created_at?->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pengaturan.pengguna.edit', $user) }}" class="sencha-link text-xs">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

    <p class="text-xs text-muted mb-0">Penghapusan pengguna menyusul; superadmin dapat mengubah data dan kata sandi pengguna.</p>
</x-app-layout>
