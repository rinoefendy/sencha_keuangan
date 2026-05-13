<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingsUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('settings.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('settings.users.create');
    }

    public function store(StoreSettingsUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()
            ->route('pengaturan.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }
}
