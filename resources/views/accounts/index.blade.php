@php
    $fmtIdr = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp
<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <h2 class="sencha-header-title">Akun</h2>
                <div class="flex flex-wrap gap-2 items-center">
                    <a href="{{ route('pengaturan.akun.transfer') }}" class="sencha-btn">Transfer antar akun</a>
                    <a href="{{ route('pengaturan.akun.create') }}" class="sencha-btn sencha-btn-primary">Tambah akun</a>
                </div>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    <div class="sencha-table-wrap mb-4">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700">Kode</th>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700">Nama</th>
                    <th scope="col" class="px-4 py-3 text-left font-medium text-gray-700 hidden md:table-cell">Keterangan</th>
                    <th scope="col" class="px-4 py-3 text-center font-medium text-gray-700 hidden sm:table-cell">Kategori</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium text-gray-700 hidden lg:table-cell">Saldo awal</th>
                    <th scope="col" class="px-4 py-3 text-center font-medium text-gray-700">Aktif</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($accounts as $account)
                    <tr>
                        <td class="px-4 py-3 font-mono font-medium text-gray-900">{{ $account->code }}</td>
                        <td class="px-4 py-3 text-gray-900">
                            <a href="{{ route('pengaturan.akun.show', $account) }}" class="sencha-account-name-link">{{ $account->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-gray-600 hidden md:table-cell">{{ $account->description ? \Illuminate\Support\Str::limit($account->description, 60) : '—' }}</td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            <a href="{{ route('pengaturan.akun.categories.index', $account) }}" class="sencha-link text-xs">Kategori</a>
                        </td>
                        <td class="px-4 py-3 text-gray-600 hidden lg:table-cell text-right whitespace-nowrap">{{ $account->opening_balance !== null ? $fmtIdr($account->opening_balance) : '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="sencha-account-status {{ $account->is_active ? 'is-active' : 'is-inactive' }}" title="{{ $account->is_active ? 'Aktif' : 'Tidak aktif' }}" aria-label="{{ $account->is_active ? 'Aktif' : 'Tidak aktif' }}"></span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('pengaturan.akun.edit', $account) }}" class="sencha-link mr-3">Ubah</a>
                            <form action="{{ route('pengaturan.akun.destroy', $account) }}" method="POST" class="sencha-inline-form"
                                  data-sencha-confirm="Yakin ingin menghapus akun ini? Tindakan tidak bisa dibatalkan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sencha-link sencha-link-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada akun. Klik <strong>Tambah akun</strong> untuk membuat yang pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $accounts->links() }}
</x-app-layout>
