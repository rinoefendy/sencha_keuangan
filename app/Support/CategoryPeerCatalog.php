<?php

namespace App\Support;

use App\Models\Account;
use App\Models\Category;
use Illuminate\Support\Collection;

final class CategoryPeerCatalog
{
    /**
     * Nama kategori utama dari akun aktif lain yang belum ada sebagai induk lokal di akun ini (per jenis).
     *
     * @param  Collection<int, Account>  $accounts
     * @return array<string, array{in: list<string>, out: list<string>}>
     */
    public static function peerPoolsByAccount(Collection $accounts): array
    {
        if ($accounts->isEmpty()) {
            return [];
        }

        $ids = $accounts->pluck('id');
        $rows = Category::query()
            ->whereIn('account_id', $ids)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'account_id', 'parent_id', 'type', 'name']);

        $out = [];
        foreach ($accounts as $account) {
            $aid = (string) $account->id;
            $localIn = self::rootNamesForAccount($rows, (int) $account->id, Category::TYPE_IN);
            $localOut = self::rootNamesForAccount($rows, (int) $account->id, Category::TYPE_OUT);

            $out[$aid] = [
                'in' => self::peerNamesForType($rows, (int) $account->id, Category::TYPE_IN, $localIn),
                'out' => self::peerNamesForType($rows, (int) $account->id, Category::TYPE_OUT, $localOut),
            ];
        }

        return $out;
    }

    /**
     * @param  Collection<int, Category>  $rows
     * @return list<string>
     */
    private static function rootNamesForAccount(Collection $rows, int $accountId, string $type): Collection
    {
        return $rows
            ->where('account_id', $accountId)
            ->where('type', $type)
            ->whereNull('parent_id')
            ->pluck('name')
            ->map(fn ($n) => mb_strtolower(trim((string) $n)));
    }

    /**
     * @param  Collection<int, Category>  $rows
     * @param  Collection<int, string>  $localRootKeysLower
     * @return list<string>
     */
    private static function peerNamesForType(Collection $rows, int $accountId, string $type, Collection $localRootKeysLower): array
    {
        return $rows
            ->filter(fn (Category $c) => (int) $c->account_id !== $accountId
                && $c->type === $type
                && $c->parent_id === null)
            ->unique(fn (Category $c) => mb_strtolower(trim((string) $c->name)))
            ->filter(fn (Category $c) => ! $localRootKeysLower->contains(mb_strtolower(trim((string) $c->name))))
            ->pluck('name')
            ->sort()
            ->values()
            ->all();
    }

    public static function peerKey(string $name): string
    {
        return mb_strtolower(trim($name));
    }
}
