<?php

namespace Tests\Feature;

use App\Models\FinancialNotification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class NotificationSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_summary_uses_expense_categories_and_transaction_date_without_duplicates(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 6)->setTime(19, 59));
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $transport = $firstUser->categories()->create(['name' => 'Transport Expense', 'type' => 'expense']);
        $meal = $firstUser->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $salary = $firstUser->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $transportAccount = $firstUser->accounts()->create(['code' => '601', 'name' => 'Bensin', 'category_id' => $transport->id]);
        $mealAccount = $firstUser->accounts()->create(['code' => '602', 'name' => 'Makan siang', 'category_id' => $meal->id]);
        $salaryAccount = $firstUser->accounts()->create(['code' => '401', 'name' => 'Gaji', 'category_id' => $salary->id]);
        $firstUser->transactions()->create(['transaction_date' => '2026-12-06', 'account_id' => $transportAccount->id, 'description' => 'Isi bensin', 'debit' => 50000, 'credit' => 0]);
        $firstUser->transactions()->create(['transaction_date' => '2026-12-06', 'account_id' => $mealAccount->id, 'description' => 'Makan siang', 'debit' => 25000, 'credit' => 0]);
        $firstUser->transactions()->create(['transaction_date' => '2026-12-06', 'account_id' => $salaryAccount->id, 'description' => 'Gaji masuk', 'debit' => 0, 'credit' => 5000000]);
        $firstUser->transactions()->create(['transaction_date' => '2026-12-05', 'account_id' => $transportAccount->id, 'description' => 'Transaksi kemarin', 'debit' => 90000, 'credit' => 0]);
        $otherCategory = $secondUser->categories()->create(['name' => 'Private expense', 'type' => 'expense']);
        $otherAccount = $secondUser->accounts()->create(['code' => '601', 'name' => 'Private account', 'category_id' => $otherCategory->id]);
        $secondUser->transactions()->create([
            'transaction_date' => '2026-12-06',
            'account_id' => $otherAccount->id,
            'description' => 'Private expense',
            'debit' => 9000,
            'credit' => 0,
        ]);

        $this->assertSame('2026-12-06', now('Asia/Jakarta')->toDateString());
        $this->assertSame(4, Transaction::whereDate('transaction_date', '2026-12-06')->count());
        Artisan::call('notifications:daily-expense-summary');
        $firstNotification = FinancialNotification::where('user_id', $firstUser->id)->firstOrFail();
        $secondNotification = FinancialNotification::where('user_id', $secondUser->id)->firstOrFail();
        $firstNotification->update(['is_read' => true]);
        Artisan::call('notifications:daily-expense-summary');

        $this->assertDatabaseCount('notifications', 2);
        $this->assertSame(75000.0, (float) $firstNotification->fresh()->total_expense);
        $this->assertSame(2, $firstNotification->fresh()->transaction_count);
        $this->assertSame('Transport Expense', $firstNotification->fresh()->category_details[0]['name']);
        $this->assertTrue($firstNotification->fresh()->is_read);
        $this->assertSame(9000.0, (float) $secondNotification->fresh()->total_expense);
        $this->assertSame(1, $secondNotification->fresh()->transaction_count);
    }

    public function test_daily_summary_is_stored_when_the_day_has_no_expenses(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 6)->setTime(20, 0));
        $user = User::factory()->create();

        Artisan::call('notifications:daily-expense-summary');

        $notification = FinancialNotification::whereBelongsTo($user)->firstOrFail();
        $this->assertSame(0.0, (float) $notification->total_expense);
        $this->assertSame(0, $notification->transaction_count);
        $this->assertSame([], $notification->category_details);
        $this->assertStringContainsString('belum ada pengeluaran', $notification->message);
    }

    public function test_users_cannot_read_or_delete_another_users_notifications(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownerNotification = FinancialNotification::create(['user_id' => $owner->id, 'title' => 'Milik saya', 'message' => 'Pesan pribadi']);
        $readNotification = FinancialNotification::create(['user_id' => $owner->id, 'title' => 'Sudah dibaca', 'message' => 'Pesan lain']);
        $otherNotification = FinancialNotification::create(['user_id' => $otherUser->id, 'title' => 'Pribadi', 'message' => 'Jangan tampilkan']);

        $this->actingAs($owner)
            ->get(route('notifikasi.show', $otherNotification))
            ->assertNotFound();

        $this->actingAs($owner)
            ->post(route('notifikasi.read', $otherNotification))
            ->assertNotFound();

        $this->actingAs($owner)
            ->post(route('notifikasi.read', $readNotification))
            ->assertRedirect(route('notifikasi.index'));

        $this->actingAs($owner)
            ->post(route('notifikasi.read-all'))
            ->assertRedirect(route('notifikasi.index'));

        $this->actingAs($owner)
            ->delete(route('notifikasi.destroy', $otherNotification))
            ->assertNotFound();

        $this->assertTrue($ownerNotification->fresh()->is_read);
        $this->assertTrue($readNotification->fresh()->is_read);

        $this->actingAs($owner)
            ->delete(route('notifikasi.destroy', $ownerNotification))
            ->assertRedirect(route('notifikasi.index'));

        $this->assertModelExists($otherNotification->fresh());
        $this->assertDatabaseMissing('notifications', ['id' => $ownerNotification->id]);
    }

    public function test_notification_page_displays_today_expenses_and_only_the_users_filtered_history(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $expenseCategory = $user->categories()->create(['name' => 'Transport Expense', 'type' => 'expense']);
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $expenseAccount = $user->accounts()->create(['code' => '601', 'name' => 'Bensin', 'category_id' => $expenseCategory->id]);
        $incomeAccount = $user->accounts()->create(['code' => '401', 'name' => 'Gaji', 'category_id' => $incomeCategory->id]);
        $today = now('Asia/Jakarta')->toDateString();
        $user->transactions()->create(['transaction_date' => $today, 'account_id' => $expenseAccount->id, 'description' => 'Isi bensin', 'debit' => 50000, 'credit' => 0]);
        $user->transactions()->create(['transaction_date' => $today, 'account_id' => $incomeAccount->id, 'description' => 'Gaji masuk', 'debit' => 0, 'credit' => 5000000]);
        $otherCategory = $otherUser->categories()->create(['name' => 'Private expense', 'type' => 'expense']);
        $otherAccount = $otherUser->accounts()->create(['code' => '601', 'name' => 'Private account', 'category_id' => $otherCategory->id]);
        $otherUser->transactions()->create([
            'transaction_date' => $today,
            'account_id' => $otherAccount->id,
            'description' => 'Private expense',
            'debit' => 900000,
            'credit' => 0,
        ]);
        FinancialNotification::create(['user_id' => $user->id, 'title' => 'Notifikasi saya', 'message' => 'Ringkasan milik pengguna.']);
        FinancialNotification::create(['user_id' => $otherUser->id, 'title' => 'Notifikasi privat', 'message' => 'Jangan ditampilkan.']);

        $this->actingAs($user)
            ->get(route('notifikasi.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('Rp50.000')
            ->assertDontSee('Rp900.000')
            ->assertSee('Ringkasan milik pengguna.')
            ->assertDontSee('Jangan ditampilkan.')
            ->assertSee('1 belum dibaca');
    }

    public function test_opening_a_daily_notification_marks_it_read_and_displays_its_category_details(): void
    {
        $user = User::factory()->create();
        $notification = FinancialNotification::create([
            'user_id' => $user->id,
            'title' => 'Ringkasan pengeluaran harian',
            'message' => 'Pengeluaran hari ini Rp50.000 dari 1 transaksi.',
            'type' => 'daily_expense',
            'total_expense' => 50000,
            'transaction_count' => 1,
            'category_details' => [['category_id' => 1, 'name' => 'Transport Expense', 'amount' => 50000, 'transaction_count' => 1]],
            'summary_date' => '2026-12-06',
        ]);

        $this->actingAs($user)
            ->get(route('notifikasi.show', $notification))
            ->assertOk()
            ->assertSee('Transport Expense')
            ->assertSee('Rp50.000');

        $this->assertTrue($notification->fresh()->is_read);
    }

    public function test_sidebar_shows_the_authenticated_users_unread_notification_badge(): void
    {
        $user = User::factory()->create();
        FinancialNotification::create(['user_id' => $user->id, 'title' => 'Pesan baru', 'message' => 'Belum dibaca']);

        $this->actingAs($user)
            ->get(route('kategori.index'))
            ->assertOk()
            ->assertSee('notification-sidebar-badge')
            ->assertSee('1</span>', false);
    }
}
