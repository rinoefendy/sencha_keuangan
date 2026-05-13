<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountCategoryRequest;
use App\Models\Account;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountCategoryController extends Controller
{
    public function index(Account $account): View
    {
        $categories = $account->categories()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $rootsIn = $categories->where('type', Category::TYPE_IN)->whereNull('parent_id')->values();
        $rootsOut = $categories->where('type', Category::TYPE_OUT)->whereNull('parent_id')->values();

        $peerRows = Category::query()
            ->where('account_id', '!=', $account->id)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->whereHas('account', fn ($q) => $q->where('is_active', true))
            ->with('account:id,name')
            ->orderBy('type')
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'account_id']);

        $localRootKeysIn = $categories->where('type', Category::TYPE_IN)->whereNull('parent_id')
            ->pluck('name')->map(fn ($n) => mb_strtolower(trim((string) $n)));
        $localRootKeysOut = $categories->where('type', Category::TYPE_OUT)->whereNull('parent_id')
            ->pluck('name')->map(fn ($n) => mb_strtolower(trim((string) $n)));

        $peerSuggestions = $peerRows
            ->groupBy(fn (Category $c) => $c->type.'|'.mb_strtolower(trim((string) $c->name)))
            ->map(function ($group) {
                /** @var \Illuminate\Support\Collection<int, Category> $group */
                $first = $group->first();
                $from = $group->map(fn (Category $c) => $c->account?->name)->filter()->unique()->sort()->values()->implode(', ');

                return (object) [
                    'name' => $first->name,
                    'type' => $first->type,
                    'from_accounts' => $from,
                ];
            })
            ->values()
            ->reject(function (object $s) use ($localRootKeysIn, $localRootKeysOut) {
                $k = mb_strtolower(trim((string) $s->name));
                $set = $s->type === Category::TYPE_IN ? $localRootKeysIn : $localRootKeysOut;

                return $set->contains($k);
            })
            ->values();

        return view('accounts.categories.index', [
            'account' => $account,
            'categories' => $categories,
            'rootsIn' => $rootsIn,
            'rootsOut' => $rootsOut,
            'peerSuggestions' => $peerSuggestions,
        ]);
    }

    public function store(StoreAccountCategoryRequest $request, Account $account): RedirectResponse
    {
        $data = $request->validated();
        $data['account_id'] = $account->id;
        $data['is_active'] = true;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if (empty($data['parent_id'])) {
            $data['parent_id'] = null;
        }

        Category::create($data);

        return redirect()
            ->route('pengaturan.akun.categories.index', $account)
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Account $account, Category $category): RedirectResponse
    {
        if ((int) $category->account_id !== (int) $account->id) {
            abort(404);
        }

        if ($category->children()->exists()) {
            return redirect()
                ->route('pengaturan.akun.categories.index', $account)
                ->with('error', 'Hapus subkategori di bawahnya terlebih dahulu.');
        }

        $category->delete();

        return redirect()
            ->route('pengaturan.akun.categories.index', $account)
            ->with('success', 'Kategori dihapus.');
    }
}
