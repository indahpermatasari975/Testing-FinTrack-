<?php

namespace App\Http\Controllers;

use App\Models\FinancialNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinancialNotificationController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate(['filter' => ['nullable', Rule::in(['all', 'unread', 'read'])]])['filter'] ?? 'all';
        $notificationsQuery = $request->user()->financialNotifications()->latest('created_at');

        if ($filter === 'unread') {
            $notificationsQuery->where('is_read', false);
        } elseif ($filter === 'read') {
            $notificationsQuery->where('is_read', true);
        }

        $notifications = $notificationsQuery->paginate(8)->withQueryString();
        $today = now('Asia/Jakarta')->toDateString();
        $summary = FinancialNotification::dailyExpenseSummary($today, $request->user());
        $todayCategories = $summary['categories'];
        $totalExpense = $summary['total_expense'];
        $transactionCount = $summary['transaction_count'];
        $largestCategory = $summary['largest_category'];
        $unreadNotificationsCount = $request->user()->financialNotifications()->where('is_read', false)->count();

        return view('notifications.index', compact(
            'filter',
            'notifications',
            'today',
            'todayCategories',
            'totalExpense',
            'transactionCount',
            'largestCategory',
            'unreadNotificationsCount',
        ));
    }

    public function show(Request $request, FinancialNotification $financialNotification): View
    {
        $notification = $request->user()->financialNotifications()->findOrFail($financialNotification->id);
        $notification->update(['is_read' => true]);

        return view('notifications.show', compact('notification'));
    }

    public function markAsRead(Request $request, FinancialNotification $financialNotification): RedirectResponse
    {
        $notification = $request->user()->financialNotifications()->findOrFail($financialNotification->id);
        $notification->update(['is_read' => true]);

        return redirect()->route('notifikasi.index')->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->financialNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->route('notifikasi.index')->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request, FinancialNotification $financialNotification): RedirectResponse
    {
        $notification = $request->user()->financialNotifications()->findOrFail($financialNotification->id);
        $notification->delete();

        return redirect()->route('notifikasi.index')->with('success', 'Notifikasi berhasil dihapus.');
    }
}
