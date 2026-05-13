<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountCategoryPeerDisclosure;
use App\Models\Category;
use App\Support\CategoryPeerCatalog;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $accounts = Account::query()
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'opening_balance']);

        $accountsForJs = $accounts->map(fn (Account $a) => [
            'id' => (string) $a->id,
            'name' => $a->name,
            'opening_balance' => $a->opening_balance !== null ? (float) $a->opening_balance : 0.0,
            'categories_url' => route('pengaturan.akun.categories.index', $a),
        ])->values()->all();

        $allBalanceSum = (float) $accounts->sum(
            fn (Account $a) => $a->opening_balance !== null ? (float) $a->opening_balance : 0.0
        );

        $dummyMetrics = [
            'semua' => [
                'income_month' => 12_400_000,
                'expense_month' => 8_450_000,
                'budget_cap' => 12_000_000,
                'budget_used_pct' => 68,
            ],
        ];
        foreach ($accounts as $a) {
            $seed = (int) $a->id;
            $dummyMetrics[(string) $a->id] = [
                'income_month' => 900_000 + ($seed * 149_000 % 4_200_000),
                'expense_month' => 600_000 + ($seed * 137_000 % 3_200_000),
                'budget_cap' => max(4_500_000, (int) round(((float) ($a->opening_balance ?? 0)) * 1.15) ?: 6_000_000),
                'budget_used_pct' => min(92, 28 + ($seed * 11 % 58)),
            ];
        }

        $flowMetrics = [
            'semua' => [
                'inc_week' => 2_100_000,
                'inc_month' => 8_900_000,
                'inc_ytd' => 24_000_000,
                'exp_today' => 450_000,
                'exp_week' => 1_200_000,
                'exp_month' => 3_100_000,
                'exp_ytd' => 18_000_000,
            ],
        ];
        foreach ($accounts as $a) {
            $seed = (int) $a->id;
            $flowMetrics[(string) $a->id] = [
                'inc_week' => 400_000 + ($seed * 89_000 % 1_800_000),
                'inc_month' => 1_200_000 + ($seed * 211_000 % 5_000_000),
                'inc_ytd' => 5_000_000 + ($seed * 333_000 % 12_000_000),
                'exp_today' => 50_000 + ($seed * 17_000 % 400_000),
                'exp_week' => 200_000 + ($seed * 53_000 % 900_000),
                'exp_month' => 500_000 + ($seed * 97_000 % 2_500_000),
                'exp_ytd' => 2_000_000 + ($seed * 151_000 % 8_000_000),
            ];
        }

        $recentActivities = $this->dummyRecentActivities();
        $groupedRecentActivities = $this->groupRecentActivities($recentActivities);

        $categoriesForJs = $this->categoriesForJs($accounts);

        return view('dashboard.index', [
            'accounts' => $accounts,
            'accountsForJs' => $accountsForJs,
            'allBalanceSum' => $allBalanceSum,
            'dummyMetrics' => $dummyMetrics,
            'flowMetrics' => $flowMetrics,
            'categoriesForJs' => $categoriesForJs,
            'groupedRecentActivities' => $groupedRecentActivities,
        ]);
    }

    /**
     * @return list<array{at: Carbon, type: string, title: string, detail: string, amount: float, category: string}>
     */
    private function dummyRecentActivities(): array
    {
        $now = Carbon::now();

        return [
            ['at' => $now->copy()->setTime(14, 20), 'type' => 'in', 'title' => 'Setoran tunai shift 2', 'detail' => 'Kasir — QRIS & tunai', 'amount' => 1_250_000, 'category' => 'Pemasukan'],
            ['at' => $now->copy()->setTime(11, 5), 'type' => 'out', 'title' => 'Belanja bahan baku', 'detail' => 'Supplier Sencha — invoice #1042', 'amount' => -890_000, 'category' => 'Pengeluaran'],
            ['at' => $now->copy()->setTime(9, 40), 'type' => 'out', 'title' => 'Bayar listrik & air', 'detail' => 'Tagihan rutin cabang', 'amount' => -420_000, 'category' => 'Pengeluaran'],
            ['at' => $now->copy()->setTime(8, 15), 'type' => 'in', 'title' => 'Pendapatan harian', 'detail' => 'Shift 1 — gabung channel', 'amount' => 2_100_000, 'category' => 'Pemasukan'],
            ['at' => $now->copy()->subDay()->setTime(16, 30), 'type' => 'xfer', 'title' => 'Transfer antar akun', 'detail' => 'Operasional → Owner (profit)', 'amount' => -500_000, 'category' => 'Transfer'],
            ['at' => $now->copy()->subDay()->setTime(13, 0), 'type' => 'out', 'title' => 'Gaji harian kasir', 'detail' => 'Minggu ke-19', 'amount' => -350_000, 'category' => 'Pengeluaran'],
            ['at' => $now->copy()->subDay()->setTime(10, 22), 'type' => 'in', 'title' => 'Top-up e-wallet operasional', 'detail' => 'Rekonsiliasi otomatis', 'amount' => 750_000, 'category' => 'Pemasukan'],
            ['at' => $now->copy()->subDays(2)->setTime(15, 45), 'type' => 'out', 'title' => 'Perawatan peralatan', 'detail' => 'Teknisi — servis mesin', 'amount' => -275_000, 'category' => 'Pengeluaran'],
            ['at' => $now->copy()->subDays(2)->setTime(9, 0), 'type' => 'out', 'title' => 'Iklan digital', 'detail' => 'Meta ads — saldo', 'amount' => -600_000, 'category' => 'Pengeluaran'],
            ['at' => $now->copy()->subDays(3)->setTime(11, 10), 'type' => 'in', 'title' => 'Penjualan catering', 'detail' => 'Pelanggan korporat', 'amount' => 3_400_000, 'category' => 'Pemasukan'],
        ];
    }

    /**
     * @param  list<array{at: Carbon, type: string, title: string, detail: string, amount: float, category: string}>  $activities
     * @return list<array{label: string, items: list<array{at: Carbon, type: string, title: string, detail: string, amount: float, category: string}>}>
     */
    private function groupRecentActivities(array $activities): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $buckets = [];

        foreach ($activities as $row) {
            $day = $row['at']->copy()->startOfDay();
            if ($day->equalTo($today)) {
                $label = 'Hari ini';
            } elseif ($day->equalTo($yesterday)) {
                $label = 'Kemarin';
            } else {
                $label = $row['at']->translatedFormat('d M Y');
            }
            if (! isset($buckets[$label])) {
                $buckets[$label] = ['label' => $label, 'items' => []];
            }
            $buckets[$label]['items'][] = $row;
        }

        return array_values($buckets);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, Account>  $accounts
     * @return array<string, array<string, mixed>>
     */
    private function categoriesForJs(Collection $accounts): array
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

        $pools = CategoryPeerCatalog::peerPoolsByAccount($accounts);

        $disclosures = AccountCategoryPeerDisclosure::query()
            ->whereIn('account_id', $ids)
            ->get(['account_id', 'type', 'peer_name', 'peer_key']);

        $discKeysByAccount = [];
        foreach ($disclosures as $d) {
            $aid = (string) $d->account_id;
            if (! isset($discKeysByAccount[$aid])) {
                $discKeysByAccount[$aid] = ['in' => [], 'out' => []];
            }
            $flow = $d->type === Category::TYPE_IN ? 'in' : 'out';
            $discKeysByAccount[$aid][$flow][$d->peer_key] = $d->peer_name;
        }

        $out = [];
        foreach ($accounts as $account) {
            $aid = (string) $account->id;
            $localIn = $this->categoryRootsForAccount($rows, (int) $account->id, Category::TYPE_IN);
            $localOut = $this->categoryRootsForAccount($rows, (int) $account->id, Category::TYPE_OUT);

            $poolIn = $pools[$aid]['in'] ?? [];
            $poolOut = $pools[$aid]['out'] ?? [];

            $mapIn = $discKeysByAccount[$aid]['in'] ?? [];
            $mapOut = $discKeysByAccount[$aid]['out'] ?? [];

            $peerIn = [];
            foreach ($poolIn as $n) {
                $k = CategoryPeerCatalog::peerKey($n);
                if (isset($mapIn[$k])) {
                    $peerIn[] = $mapIn[$k];
                }
            }
            $peerOut = [];
            foreach ($poolOut as $n) {
                $k = CategoryPeerCatalog::peerKey($n);
                if (isset($mapOut[$k])) {
                    $peerOut[] = $mapOut[$k];
                }
            }

            $out[$aid] = [
                'in' => $localIn,
                'out' => $localOut,
                'peer_in' => $peerIn,
                'peer_out' => $peerOut,
                'peer_in_pool' => $poolIn,
                'peer_out_pool' => $poolOut,
            ];
        }

        return $out;
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, Category>  $rows
     * @return list<array{id: string, name: string, children: list<array{id: string, name: string}>}>
     */
    private function categoryRootsForAccount(Collection $rows, int $accountId, string $type): array
    {
        $forAcc = $rows->where('account_id', $accountId)->where('type', $type);
        $roots = [];
        foreach ($forAcc->whereNull('parent_id') as $root) {
            $children = $forAcc->where('parent_id', $root->id)->values()->map(fn (Category $c) => [
                'id' => (string) $c->id,
                'name' => $c->name,
            ])->all();
            $roots[] = [
                'id' => (string) $root->id,
                'name' => $root->name,
                'children' => $children,
            ];
        }

        return $roots;
    }
}
