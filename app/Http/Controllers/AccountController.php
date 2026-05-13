<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $accounts = Account::query()
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        return view('accounts.index', [
            'accounts' => $accounts,
        ]);
    }

    public function show(Account $account): View
    {
        return view('accounts.show', [
            'account' => $account,
        ]);
    }

    public function create(): View
    {
        return view('accounts.create');
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Account::create($data);

        return redirect()
            ->route('pengaturan.akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Account $account): View
    {
        return view('accounts.edit', [
            'account' => $account,
        ]);
    }

    public function update(UpdateAccountRequest $request, Account $account): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $account->update($data);

        return redirect()
            ->route('pengaturan.akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        $account->delete();

        return redirect()
            ->route('pengaturan.akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
