@php
    $isEdit = isset($account);
@endphp

<div>
    <x-input-label for="code" value="Kode akun" />
    <x-text-input id="code" name="code" type="text" class="block mt-1 w-full font-mono" :value="old('code', $account->code ?? '')" required autocomplete="off" />
    <x-input-error :messages="$errors->get('code')" class="mt-2" />
    <p class="mt-1 text-xs text-gray-500">Huruf, angka, titik, strip, garis bawah. Contoh: KAS-OP01</p>
</div>

<div class="mt-4">
    <x-input-label for="name" value="Nama" />
    <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $account->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Keterangan (opsional)" />
    <textarea id="description" name="description" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ old('description', $account->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="opening_balance" value="Saldo awal (opsional)" />
    <x-text-input id="opening_balance" name="opening_balance" type="number" step="0.01" min="0" class="block mt-1 w-full" :value="old('opening_balance', $isEdit && $account->opening_balance !== null ? $account->opening_balance : '')" />
    <x-input-error :messages="$errors->get('opening_balance')" class="mt-2" />
    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak perlu. Dipakai sebagai titik awal sebelum transaksi tercatat.</p>
</div>

<div class="mt-4 block">
    <label for="is_active" class="sencha-account-active-label">
        <input id="is_active" type="checkbox" class="sencha-account-active-input" name="is_active" value="1"
            @checked(old('is_active', $isEdit ? $account->is_active : true))>
        <span class="sencha-account-active-ui" aria-hidden="true"></span>
        <span class="text-sm text-gray-600">Akun aktif</span>
    </label>
    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
</div>
