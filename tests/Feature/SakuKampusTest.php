<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SakuKampusTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_and_health_endpoint_render(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('SakuKampus');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar Sekarang');

        $this->get(route('health'))
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'database' => 'connected',
            ]);
    }

    public function test_user_can_register_and_logout_and_login(): void
    {
        $registerResponse = $this->post(route('register'), [
            'name' => 'Raka Pratama',
            'email' => 'raka@kampus.ac.id',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'raka@kampus.ac.id']);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'raka@kampus.ac.id',
            'password' => 'wrong-pass',
        ])->assertSessionHasErrors('email');

        $this->post(route('login'), [
            'email' => 'raka@kampus.ac.id',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_dashboard_computes_monthly_summary_and_isolates_users(): void
    {
        $user = User::factory()->create(['name' => 'Raka Pratama']);
        $otherUser = User::factory()->create(['name' => 'Budi Santoso']);

        $today = Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString();

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_INCOME,
            'category' => 'Kiriman Ortu',
            'amount' => 2500000,
            'transaction_date' => $today,
            'note' => 'Uang saku',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_EXPENSE,
            'category' => 'Sewa Kos',
            'amount' => 1450000,
            'transaction_date' => $today,
            'note' => 'Kos bulan ini',
        ]);

        Transaction::create([
            'user_id' => $otherUser->id,
            'type' => Transaction::TYPE_INCOME,
            'category' => 'Beasiswa Rahasia',
            'amount' => 9999000,
            'transaction_date' => $today,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 2.500.000')
            ->assertSee('Rp 1.450.000')
            ->assertSee('Rp 1.050.000')
            ->assertSee('Saldo Aman')
            ->assertSee('58% dari total pemasukan')
            ->assertDontSee('Beasiswa Rahasia');
    }

    public function test_user_can_create_update_and_delete_own_transactions(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->toDateString();

        $this->actingAs($user)
            ->post(route('transactions.store'), [
                'type' => Transaction::TYPE_EXPENSE,
                'category' => 'Makan Siang',
                'amount' => 25000,
                'transaction_date' => $date,
                'note' => 'Warteg depan kampus',
            ])
            ->assertRedirect(route('dashboard'));

        $transaction = Transaction::firstOrFail();

        $this->actingAs($user)
            ->get(route('transactions.edit', $transaction))
            ->assertOk()
            ->assertSee('Makan Siang');

        $this->actingAs($user)
            ->put(route('transactions.update', $transaction), [
                'type' => Transaction::TYPE_EXPENSE,
                'category' => 'Makan Malam',
                'amount' => 30000,
                'transaction_date' => $date,
                'note' => 'Ayam geprek',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'category' => 'Makan Malam',
            'amount' => 30000,
        ]);

        $this->actingAs($user)
            ->delete(route('transactions.destroy', $transaction))
            ->assertRedirect();

        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }

    public function test_user_cannot_modify_other_users_transaction(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $transaction = Transaction::create([
            'user_id' => $owner->id,
            'type' => Transaction::TYPE_INCOME,
            'category' => 'Kiriman Ortu',
            'amount' => 1000000,
            'transaction_date' => Carbon::now('Asia/Jakarta')->toDateString(),
        ]);

        $this->actingAs($intruder)
            ->get(route('transactions.edit', $transaction))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('transactions.update', $transaction), [
                'type' => Transaction::TYPE_INCOME,
                'category' => 'Diubah',
                'amount' => 1,
                'transaction_date' => Carbon::now('Asia/Jakarta')->toDateString(),
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('transactions.destroy', $transaction))
            ->assertForbidden();
    }

    public function test_history_filtering_and_csv_export_work(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->toDateString();

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_INCOME,
            'category' => 'Freelance Desain',
            'amount' => 500000,
            'transaction_date' => $date,
            'note' => 'Poster himpunan',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_EXPENSE,
            'category' => 'Print Tugas',
            'amount' => 35000,
            'transaction_date' => $date,
            'note' => 'Laporan praktikum',
        ]);

        $this->actingAs($user)
            ->get(route('transactions.index', ['search' => 'poster', 'type' => 'income']))
            ->assertOk()
            ->assertSee('Freelance Desain')
            ->assertDontSee('Laporan praktikum');

        $csvResponse = $this->actingAs($user)
            ->get(route('transactions.export'));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $content = $csvResponse->streamedContent();
        $this->assertStringContainsString('Freelance Desain', $content);
        $this->assertStringContainsString('Print Tugas', $content);
    }

    public function test_profile_budget_target_and_password_update_work(): void
    {
        $user = User::factory()->create([
            'name' => 'Raka Pratama',
            'monthly_budget' => 2000000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_INCOME,
            'category' => 'Kiriman Ortu',
            'amount' => 2500000,
            'transaction_date' => Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString(),
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_EXPENSE,
            'category' => 'Sewa Kos',
            'amount' => 1450000,
            'transaction_date' => Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Target Anggaran Pengeluaran Bulanan')
            ->assertSee('73%')
            ->assertSee('cashflow-chart')
            ->assertSee('category-chart');

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Target Batas Pengeluaran Bulanan');

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Raka Pratama Putra',
                'email' => $user->email,
                'monthly_budget' => '2500000',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Raka Pratama Putra',
            'monthly_budget' => 2500000,
        ]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profile.edit'));
    }

    public function test_history_category_and_sort_filters_work(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->toDateString();

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_EXPENSE,
            'category' => 'Makan Siang',
            'amount' => 25000,
            'transaction_date' => $date,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_EXPENSE,
            'category' => 'Sewa Kos',
            'amount' => 1300000,
            'transaction_date' => $date,
        ]);

        $this->actingAs($user)
            ->get(route('transactions.index', ['category' => 'Sewa Kos', 'sort' => 'highest']))
            ->assertOk()
            ->assertSee('Sewa Kos')
            ->assertDontSee('Warteg');
    }
}
