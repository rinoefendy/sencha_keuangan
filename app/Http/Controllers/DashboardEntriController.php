<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardEntriController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $type = $request->input('flow') === 'in' ? Category::TYPE_IN : Category::TYPE_OUT;

        $request->validate([
            'account_id' => [
                'required',
                Rule::exists('accounts', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'flow' => 'required|in:in,out',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($q) use ($request, $type) {
                    return $q->where('account_id', $request->input('account_id'))
                        ->where('type', $type)
                        ->where('is_active', true);
                }),
            ],
            'posted_at' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:2000',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Entri tervalidasi. Penyimpanan jurnal menyusul.');
    }
}
