<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\View\View;

/**
 * Halaman modul yang masih tahap konsep — isi dapat dikoreksi bersama sebelum logika bisnis diisi.
 */
class ModulePageController extends Controller
{
    public function oprasional(): View
    {
        $accounts = Account::query()
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return view('modules.oprasional', [
            'accounts' => $accounts,
        ]);
    }

    public function aset(): View
    {
        return view('modules.aset');
    }

    public function laporan(): View
    {
        return view('modules.laporan');
    }
}
