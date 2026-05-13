<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardEntriTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_store_dashboard_entri(): void
    {
        $account = Account::query()->create([
            'code' => 'X1',
            'name' => 'Akun Uji',
            'is_active' => true,
        ]);
        $category = Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => null,
            'type' => Category::TYPE_IN,
            'name' => 'Penjualan',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->post(route('dashboard.entri.store', absolute: false), [
            'account_id' => $account->id,
            'flow' => 'in',
            'category_id' => $category->id,
            'posted_at' => '2026-05-13',
            'amount' => 1000,
        ]);

        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_authenticated_user_can_submit_valid_entri_payload(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'X2',
            'name' => 'Oprasional',
            'is_active' => true,
        ]);
        $category = Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => null,
            'type' => Category::TYPE_OUT,
            'name' => 'Bahan',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('dashboard.entri.store', absolute: false), [
            'account_id' => $account->id,
            'flow' => 'out',
            'category_id' => $category->id,
            'posted_at' => '2026-05-13',
            'amount' => 250000.5,
            'notes' => 'Belanja uji',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $response->assertSessionHas('success');
    }

    public function test_entri_validation_requires_active_account(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'X3',
            'name' => 'Nonaktif',
            'is_active' => false,
        ]);
        $category = Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => null,
            'type' => Category::TYPE_IN,
            'name' => 'X',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->from(route('dashboard', absolute: false))->post(route('dashboard.entri.store', absolute: false), [
            'account_id' => $account->id,
            'flow' => 'in',
            'category_id' => $category->id,
            'posted_at' => '2026-05-13',
            'amount' => 100,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $response->assertSessionHasErrors('account_id');
    }

    public function test_entri_rejects_category_wrong_type(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'X4',
            'name' => 'Aktif',
            'is_active' => true,
        ]);
        $catIn = Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => null,
            'type' => Category::TYPE_IN,
            'name' => 'Masuk',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->from(route('dashboard', absolute: false))->post(route('dashboard.entri.store', absolute: false), [
            'account_id' => $account->id,
            'flow' => 'out',
            'category_id' => $catIn->id,
            'posted_at' => '2026-05-13',
            'amount' => 100,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $response->assertSessionHasErrors('category_id');
    }
}
