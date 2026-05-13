<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountCategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in([Category::TYPE_IN, Category::TYPE_OUT])],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(
                    fn ($q) => $q->where('account_id', $this->route('account')->id)
                ),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:32767'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('parent_id') === '' || $this->input('parent_id') === null) {
            $this->merge(['parent_id' => null]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function (\Illuminate\Validation\Validator $validator): void {
            $parentId = $this->input('parent_id');
            if (! $parentId) {
                return;
            }
            $parent = Category::query()
                ->whereKey($parentId)
                ->where('account_id', $this->route('account')->id)
                ->first();
            if (! $parent) {
                return;
            }
            if ($parent->type !== $this->input('type')) {
                $validator->errors()->add('parent_id', 'Induk harus sejenis (pemasukan/pengeluaran) dengan kategori yang ditambahkan.');
            }
            if ($parent->parent_id !== null) {
                $validator->errors()->add('parent_id', 'Subkategori hanya satu tingkat; pilih kategori utama sebagai induk.');
            }
        });
    }
}
