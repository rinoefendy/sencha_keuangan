<x-app-layout>
    <x-slot name="header">
        <x-sencha-settings-header>
            <div class="sencha-header-row">
                <h2 class="sencha-header-title">Transfer antar akun</h2>
                <a href="{{ $backHref }}" class="sencha-link">{{ $backLabel }}</a>
            </div>
        </x-sencha-settings-header>
    </x-slot>

    @if ($accounts->count() < 2)
        <div class="sencha-alert sencha-alert-danger" role="alert">
            Minimal <strong>dua</strong> akun aktif diperlukan untuk transfer. <a href="{{ route('pengaturan.akun.create') }}" class="sencha-link">Tambah akun</a>
        </div>
    @else
        <div class="sencha-card max-w-xl">
            <p class="text-sm text-muted mb-4">Tanggal &amp; waktu diisi otomatis saat buka form; boleh diubah. Pencatatan ini menyimpan jejak transfer; penyesuaian saldo per akun di jurnal akan menyusul.</p>
            <form method="POST" action="{{ route('pengaturan.akun.transfer.store') }}" class="space-y-4">
                @csrf
                @if ($redirectTo)
                    <input type="hidden" name="redirect_to" value="{{ $redirectTo }}" />
                @endif
                <div>
                    <x-input-label for="transferred_at" value="Tanggal &amp; waktu" />
                    <x-text-input id="transferred_at" class="block mt-1 w-full" type="datetime-local" name="transferred_at" :value="old('transferred_at', $defaultAt)" required />
                    <x-input-error :messages="$errors->get('transferred_at')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="from_account_id" value="Dari akun" />
                    <select id="from_account_id" name="from_account_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        <option value="">— Pilih —</option>
                        @foreach ($accounts as $acc)
                            <option value="{{ $acc->id }}" @selected((string) old('from_account_id', $prefillFromId) === (string) $acc->id)>{{ $acc->code }} — {{ $acc->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('from_account_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="to_account_id" value="Ke akun" />
                    <select id="to_account_id" name="to_account_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                        <option value="">— Pilih —</option>
                        @foreach ($accounts as $acc)
                            <option value="{{ $acc->id }}" @selected((string) old('to_account_id') === (string) $acc->id)>{{ $acc->code }} — {{ $acc->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('to_account_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="amount" value="Nominal (Rp)" />
                    <x-text-input id="amount" class="block mt-1 w-full" type="number" name="amount" step="0.01" min="0.01" :value="old('amount')" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="note" value="Keterangan (opsional)" />
                    <textarea id="note" name="note" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ old('note') }}</textarea>
                    <x-input-error :messages="$errors->get('note')" class="mt-2" />
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <x-primary-button>Simpan transfer</x-primary-button>
                    <a href="{{ $backHref }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                </div>
            </form>
        </div>
    @endif
</x-app-layout>
