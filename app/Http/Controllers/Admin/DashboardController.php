<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ActivityLog;
use App\Models\AuditTrail;
use App\Models\BusinessStatistic;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get dashboard overview statistics
     */
    public function overview(): JsonResponse
    {
        $totalCustomers = Customer::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::where('status', 'paid')->sum('amount');
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $failedTransactions = Transaction::where('status', 'failed')->count();

        $todayStats = BusinessStatistic::where('date', today())->first();

        return response()->json([
            'overview' => [
                'total_customers' => $totalCustomers,
                'active_customers' => $todayStats?->active_customers ?? 0,
                'new_customers_today' => $todayStats?->new_customers ?? 0,
                'total_transactions' => $totalTransactions,
                'successful_transactions' => Transaction::where('status', 'paid')->count(),
                'pending_transactions' => $pendingTransactions,
                'failed_transactions' => $failedTransactions,
                'total_revenue' => $totalRevenue,
                'daily_revenue' => $todayStats?->daily_revenue ?? 0,
                'success_rate' => $totalTransactions > 0 
                    ? round((Transaction::where('status', 'paid')->count() / $totalTransactions) * 100, 2)
                    : 0,
            ],
        ], 200);
    }

    /**
     * Get revenue statistics for charts
     */
    public function revenueStats(Request $request): JsonResponse
    {
        $days = $request->query('days', 30);
        $stats = BusinessStatistic::latest('date', $days)
            ->orderBy('date')
            ->get(['date', 'daily_revenue', 'total_transactions', 'successful_transactions']);

        return response()->json([
            'revenue_stats' => $stats,
        ], 200);
    }

    /**
     * Get transaction statistics
     */
    public function transactionStats(Request $request): JsonResponse
    {
        $days = $request->query('days', 30);
        $startDate = now()->subDays($days)->startOfDay();

        $stats = Transaction::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as successful')
            ->selectRaw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed')
            ->selectRaw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            ->selectRaw('SUM(amount) as total_amount')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'transaction_stats' => $stats,
        ], 200);
    }

    /**
     * Get customer growth statistics
     */
    public function customerGrowth(Request $request): JsonResponse
    {
        $days = $request->query('days', 30);
        $stats = BusinessStatistic::latest('date', $days)
            ->orderBy('date')
            ->get(['date', 'total_customers', 'active_customers', 'new_customers']);

        return response()->json([
            'customer_growth' => $stats,
        ], 200);
    }

    /**
     * Get top performing customers
     */
    public function topCustomers(Request $request): JsonResponse
    {
        $limit = $request->query('limit', 10);

        $topCustomers = Customer::withCount([
            'transactions' => fn($q) => $q->where('status', 'paid')
        ])
            ->with([
                'transactions' => fn($q) => $q->where('status', 'paid')->orderByDesc('created_at')->limit(5)
            ])
            ->orderByDesc('transactions_count')
            ->limit($limit)
            ->get(['id', 'phone_number', 'mac_address', 'created_at']);

        return response()->json([
            'top_customers' => $topCustomers,
        ], 200);
    }
}
