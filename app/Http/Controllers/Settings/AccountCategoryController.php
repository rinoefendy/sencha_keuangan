<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountCategoryRequest;
use App\Models\Account;
use App\Models\AccountCategoryPeerDisclosure;
use App\Models\Category;
use App\Support\CategoryPeerCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class AccountCategoryController extends Controller
{
    public function index(Account $account, Request $request): View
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

        $preType = in_array($request->query('type'), [Category::TYPE_IN, Category::TYPE_OUT])
            ? $request->query('type')
            : '';
        $preName = is_string($request->query('name')) ? trim((string) $request->query('name')) : '';

        return view('accounts.categories.index', [
            'account' => $account,
            'categories' => $categories,
            'rootsIn' => $rootsIn,
            'rootsOut' => $rootsOut,
            'peerSuggestions' => $peerSuggestions,
            'preType' => $preType,
            'preName' => $preName,
        ]);
    }

    public function store(StoreAccountCategoryRequest $request, Account $account): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $data['account_id'] = $account->id;
        $data['is_active'] = true;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if (empty($data['parent_id'])) {
            $data['parent_id'] = null;
        }

        $category = Category::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'category' => [
                    'id' => (string) $category->id,
                    'name' => $category->name,
                    'type' => $category->type,
                    'parent_id' => $category->parent_id ? (string) $category->parent_id : null,
                ],
            ]);
        }

        return redirect()
            ->route('pengaturan.akun.categories.index', $account)
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Account $account, Category $category): JsonResponse
    {
        if ((int) $category->account_id !== (int) $account->id) {
            return response()->json(['ok' => false, 'message' => 'Tidak ditemukan.'], 404);
        }

        if (! $request->user()?->can('superadmin')) {
            return response()->json(['ok' => false, 'message' => 'Tidak diizinkan.'], 403);
        }

        $validated = $request->validate([
            'name'      => ['sometimes', 'required', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update($validated);

        return response()->json([
            'ok' => true,
            'category' => [
                'id'        => (string) $category->id,
                'name'      => $category->name,
                'is_active' => $category->is_active,
            ],
        ]);
    }

    public function destroy(Account $account, Category $category, Request $request): RedirectResponse|JsonResponse
    {
        if ((int) $category->account_id !== (int) $account->id) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Tidak ditemukan.'], 404);
            }
            abort(404);
        }

        if ($category->children()->exists()) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Hapus subkategori terlebih dahulu.']);
            }

            return redirect()
                ->route('pengaturan.akun.categories.index', $account)
                ->with('error', 'Hapus subkategori di bawahnya terlebih dahulu.');
        }

        $category->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('pengaturan.akun.categories.index', $account)
            ->with('success', 'Kategori dihapus.');
    }

    public function storePeerDisclosure(Request $request, Account $account): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([Category::TYPE_IN, Category::TYPE_OUT])],
            'peer_name' => ['required', 'string', 'max:120'],
        ]);

        $accounts = Account::query()->where('is_active', true)->orderBy('code')->get();
        $pools = CategoryPeerCatalog::peerPoolsByAccount($accounts);
        $aid = (string) $account->id;
        $candidates = $validated['type'] === Category::TYPE_IN
            ? ($pools[$aid]['in'] ?? [])
            : ($pools[$aid]['out'] ?? []);

        $key = CategoryPeerCatalog::peerKey($validated['peer_name']);
        $canonical = collect($candidates)->first(fn (string $n) => CategoryPeerCatalog::peerKey($n) === $key);
        if ($canonical === null) {
            return response()->json(['ok' => false, 'message' => 'Nama tidak termasuk saran yang valid untuk akun ini.'], 422);
        }

        AccountCategoryPeerDisclosure::query()->updateOrCreate(
            [
                'account_id' => $account->id,
                'type' => $validated['type'],
                'peer_key' => CategoryPeerCatalog::peerKey($canonical),
            ],
            ['peer_name' => $canonical]
        );

        return response()->json(['ok' => true, 'peer_name' => $canonical]);
    }

    public function destroyPeerDisclosure(Request $request, Account $account): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([Category::TYPE_IN, Category::TYPE_OUT])],
            'peer_name' => ['required', 'string', 'max:120'],
        ]);

        AccountCategoryPeerDisclosure::query()
            ->where('account_id', $account->id)
            ->where('type', $validated['type'])
            ->where('peer_key', CategoryPeerCatalog::peerKey($validated['peer_name']))
            ->delete();

        return response()->json(['ok' => true]);
    }
}
