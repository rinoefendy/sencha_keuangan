<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'from_account_id' => ['required', 'integer', Rule::exists('accounts', 'id')],
            'to_account_id' => ['required', 'integer', Rule::exists('accounts', 'id'), 'different:from_account_id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transferred_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:5000'],
            'redirect_to' => ['nullable', 'string', 'regex:/^\\/pengaturan\\/akun\\/\\d+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'from_account_id' => 'akun sumber',
            'to_account_id' => 'akun tujuan',
            'amount' => 'nominal',
            'transferred_at' => 'tanggal & waktu',
            'note' => 'keterangan',
            'redirect_to' => 'tujuan kembali',
        ];
    }
}
