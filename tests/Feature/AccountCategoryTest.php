<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_category_index_for_account(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'C1',
            'name' => 'Kas',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('pengaturan.akun.categories.index', $account, absolute: false));

        $response->assertOk();
        $response->assertSee('subkategori', false);
    }

    public function test_user_can_create_root_and_subcategory(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'C2',
            'name' => 'Operasi',
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('pengaturan.akun.categories.store', $account, absolute: false), [
            'name' => 'Penjualan',
            'type' => Category::TYPE_IN,
            'parent_id' => null,
            'sort_order' => 0,
        ])->assertRedirect(route('pengaturan.akun.categories.index', $account, absolute: false));

        $root = Category::query()->where('account_id', $account->id)->whereNull('parent_id')->firstOrFail();

        $this->actingAs($user)->post(route('pengaturan.akun.categories.store', $account, absolute: false), [
            'name' => 'Toko',
            'type' => Category::TYPE_IN,
            'parent_id' => $root->id,
            'sort_order' => 1,
        ])->assertRedirect(route('pengaturan.akun.categories.index', $account, absolute: false));

        $this->assertDatabaseHas('categories', [
            'account_id' => $account->id,
            'parent_id' => $root->id,
            'name' => 'Toko',
            'type' => Category::TYPE_IN,
        ]);
    }

    public function test_cannot_delete_category_with_children(): void
    {
        $user = User::factory()->create();
        $account = Account::query()->create([
            'code' => 'C3',
            'name' => 'A',
            'is_active' => true,
        ]);
        $root = Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => null,
            'type' => Category::TYPE_OUT,
            'name' => 'Operasional',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        Category::query()->create([
            'account_id' => $account->id,
            'parent_id' => $root->id,
            'type' => Category::TYPE_OUT,
            'name' => 'Listrik',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->from(route('pengaturan.akun.categories.index', $account, absolute: false))
            ->delete(route('pengaturan.akun.categories.destroy', [$account, $root], absolute: false));

        $response->assertRedirect(route('pengaturan.akun.categories.index', $account, absolute: false));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $root->id]);
    }

    public function test_peer_root_names_from_other_accounts_show_as_suggestions(): void
    {
        $user = User::factory()->create();
        $other = Account::query()->create([
            'code' => 'OTH',
            'name' => 'Kas Pusat',
            'is_active' => true,
        ]);
        $mine = Account::query()->create([
            'code' => 'MNE',
            'name' => 'Cabang',
            'is_active' => true,
        ]);

        Category::query()->create([
            'account_id' => $other->id,
            'parent_id' => null,
            'type' => Category::TYPE_IN,
            'name' => 'Penjualan Kopi',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('pengaturan.akun.categories.index', $mine, absolute: false));

        $response->assertOk();
        $response->assertSee('Saran induk dari akun lain', false);
        $response->assertSee('Penjualan Kopi', false);
        $response->assertSee('Kas Pusat', false);
    }

    public function test_peer_suggestions_exclude_names_already_root_on_current_account(): void
    {
        $user = User::factory()->create();
        $other = Account::query()->create([
            'code' => 'OTH2',
            'name' => 'Kas Pusat',
            'is_active' => true,
        ]);
        $mine = Account::query()->create([
            'code' => 'MNE2',
            'name' => 'Cabang',
            'is_active' => true,
        ]);

        Category::query()->create([
            'account_id' => $other->id,
            'parent_id' => null,
            'type' => Category::TYPE_OUT,
            'name' => 'Modal',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        Category::query()->create([
            'account_id' => $mine->id,
            'parent_id' => null,
            'type' => Category::TYPE_OUT,
            'name' => 'Modal',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('pengaturan.akun.categories.index', $mine, absolute: false));

        $response->assertOk();
        $response->assertDontSee('data-peer-name="Modal"', false);
    }

    public function test_peer_suggestions_ignore_categories_on_inactive_accounts(): void
    {
        $user = User::factory()->create();
        $inactive = Account::query()->create([
            'code' => 'INA',
            'name' => 'Arsip',
            'is_active' => false,
        ]);
        $mine = Account::query()->create([
            'code' => 'MNE3',
            'name' => 'Aktif',
            'is_active' => true,
        ]);

        Category::query()->create([
            'account_id' => $inactive->id,
            'parent_id' => null,
            'type' => Category::TYPE_IN,
            'name' => 'Hantu',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('pengaturan.akun.categories.index', $mine, absolute: false));

        $response->assertOk();
        $response->assertDontSee('data-peer-name="Hantu"', false);
    }

    public function test_peer_disclosure_json_store_and_destroy(): void
    {
        $user = User::factory()->create();
        $other = Account::query()->create([
            'code' => 'PD1',
            'name' => 'Sumber',
            'is_active' => true,
        ]);
        $mine = Account::query()->create([
            'code' => 'PD2',
            'name' => 'Tujuan',
            'is_active' => true,
        ]);

        Category::query()->create([
            'account_id' => $other->id,
            'parent_id' => null,
            'type' => Category::TYPE_OUT,
            'name' => 'Admin Bank',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->postJson(route('pengaturan.akun.categories.peer-disclosure.store', $mine, absolute: false), [
                'type' => Category::TYPE_OUT,
                'peer_name' => 'admin bank',
            ])
            ->assertOk()
            ->assertJson(['ok' => true, 'peer_name' => 'Admin Bank']);

        $this->assertDatabaseHas('account_category_peer_disclosures', [
            'account_id' => $mine->id,
            'type' => Category::TYPE_OUT,
            'peer_key' => 'admin bank',
        ]);

        $this->actingAs($user)
            ->deleteJson(route('pengaturan.akun.categories.peer-disclosure.destroy', $mine, absolute: false), [
                'type' => Category::TYPE_OUT,
                'peer_name' => 'Admin Bank',
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('account_category_peer_disclosures', [
            'account_id' => $mine->id,
            'type' => Category::TYPE_OUT,
            'peer_key' => 'admin bank',
        ]);
    }

    public function test_peer_disclosure_rejects_name_not_in_candidate_pool(): void
    {
        $user = User::factory()->create();
        $mine = Account::query()->create([
            'code' => 'PD3',
            'name' => 'Solo',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->postJson(route('pengaturan.akun.categories.peer-disclosure.store', $mine, absolute: false), [
                'type' => Category::TYPE_IN,
                'peer_name' => 'Tidak Ada',
            ])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
    }
}
