<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingsUserRequest;
use App\Http\Requests\UpdateSettingsUserRequest;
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

    public function edit(User $user): View
    {
        return view('settings.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateSettingsUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->except('password');

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $user->update($data);

        return redirect()
            ->route('pengaturan.pengguna.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }
}
