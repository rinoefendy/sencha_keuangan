<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountTransferRequest;
use App\Models\Account;
use App\Models\AccountTransfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountTransferController extends Controller
{
    public function create(Request $request): View
    {
        $accounts = Account::query()
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $defaultAt = now()->format('Y-m-d\TH:i');

        $prefillFromId = null;
        $fromQuery = $request->query('from_account');
        if ($fromQuery !== null && $fromQuery !== '') {
            $candidate = Account::query()
                ->whereKey((int) $fromQuery)
                ->where('is_active', true)
                ->first();
            if ($candidate) {
                $prefillFromId = $candidate->id;
            }
        }

        $redirectTo = $request->query('redirect_to');
        if (! is_string($redirectTo) || ! preg_match('#^/pengaturan/akun/\d+$#', $redirectTo)) {
            $redirectTo = null;
        }

        $backHref = $redirectTo ?? route('pengaturan.index');
        $backLabel = $redirectTo ? 'Kembali ke detail akun' : 'Kembali ke daftar akun';

        return view('accounts.transfer', [
            'accounts' => $accounts,
            'defaultAt' => $defaultAt,
            'prefillFromId' => $prefillFromId,
            'redirectTo' => $redirectTo,
            'backHref' => $backHref,
            'backLabel' => $backLabel,
        ]);
    }

    public function store(StoreAccountTransferRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        AccountTransfer::create([
            'from_account_id' => $validated['from_account_id'],
            'to_account_id' => $validated['to_account_id'],
            'amount' => $validated['amount'],
            'note' => $validated['note'] ?? null,
            'transferred_at' => $request->date('transferred_at'),
            'user_id' => $request->user()->id,
        ]);

        $redirectPath = $validated['redirect_to'] ?? null;
        if (is_string($redirectPath) && preg_match('#^/pengaturan/akun/\d+$#', $redirectPath)) {
            return redirect()
                ->to($redirectPath)
                ->with('success', 'Transfer antar akun berhasil dicatat.');
        }

        return redirect()
            ->route('pengaturan.akun.index')
            ->with('success', 'Transfer antar akun berhasil dicatat.');
    }
}
