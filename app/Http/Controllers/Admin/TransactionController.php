<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Get all transactions with filtering
     */
    public function index(Request $request): JsonResponse
    {
        $query = Transaction::query();

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        // Filter by phone
        if ($request->has('phone')) {
            $query->where('phone', $request->query('phone'));
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->query('start_date'),
                $request->query('end_date'),
            ]);
        }

        // Filter by amount range
        if ($request->has('min_amount') && $request->has('max_amount')) {
            $query->whereBetween('amount', [
                $request->query('min_amount'),
                $request->query('max_amount'),
            ]);
        }

        // Sort
        $sortBy = $request->query('sort_by', 'created_at');
        $sortOrder = $request->query('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->query('per_page', 20);
        $transactions = $query->paginate($perPage);

        return response()->json([
            'transactions' => $transactions,
        ], 200);
    }

    /**
     * Get transaction details
     */
    public function show($id): JsonResponse
    {
        $transaction = Transaction::findOrFail($id);

        return response()->json([
            'transaction' => $transaction,
        ], 200);
    }

    /**
     * Get transaction statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $days = $request->query('days', 30);
        $startDate = now()->subDays($days)->startOfDay();

        $stats = [
            'total_transactions' => Transaction::where('created_at', '>=', $startDate)->count(),
            'successful_transactions' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'paid')
                ->count(),
            'pending_transactions' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'pending')
                ->count(),
            'failed_transactions' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'failed')
                ->count(),
            'total_amount' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'paid')
                ->sum('amount'),
            'average_transaction_amount' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'paid')
                ->avg('amount'),
            'success_rate' => $this->calculateSuccessRate($startDate),
            'daily_breakdown' => $this->getDailyBreakdown($startDate),
        ];

        return response()->json([
            'statistics' => $stats,
        ], 200);
    }

    /**
     * Get transaction by phone
     */
    public function byPhone(Request $request): JsonResponse
    {
        $phone = $request->query('phone');

        if (!$phone) {
            return response()->json(['message' => 'Phone parameter is required'], 400);
        }

        $transactions = Transaction::where('phone', $phone)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'transactions' => $transactions,
        ], 200);
    }

    /**
     * Approve/Update transaction status (for admin actions)
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $transaction = Transaction::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,paid,failed',
            'reason' => 'nullable|string|max:500',
        ]);

        $oldStatus = $transaction->status;
        $transaction->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Transaction status updated',
            'transaction' => $transaction,
            'changed_from' => $oldStatus,
            'changed_to' => $validated['status'],
        ], 200);
    }

    /**
     * Export transactions
     */
    public function export(Request $request)
    {
        $query = Transaction::query();

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->query('start_date'),
                $request->query('end_date'),
            ]);
        }

        $transactions = $query->orderByDesc('created_at')->get();

        $filename = 'transactions_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://memory', 'w');

        fputcsv($handle, [
            'ID', 'Phone', 'Amount', 'Status', 'Voucher Code',
            'External Reference', 'Created At', 'Updated At'
        ]);

        foreach ($transactions as $transaction) {
            fputcsv($handle, [
                $transaction->id,
                $transaction->phone,
                $transaction->amount,
                $transaction->status,
                $transaction->voucher_code,
                $transaction->external_reference,
                $transaction->created_at,
                $transaction->updated_at,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    /**
     * Helper function to calculate success rate
     */
    private function calculateSuccessRate($startDate): string
    {
        $total = Transaction::where('created_at', '>=', $startDate)->count();
        if ($total === 0) {
            return '0%';
        }

        $successful = Transaction::where('created_at', '>=', $startDate)
            ->where('status', 'paid')
            ->count();

        return round(($successful / $total) * 100, 2) . '%';
    }

    /**
     * Helper function to get daily breakdown
     */
    private function getDailyBreakdown($startDate): array
    {
        return Transaction::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as successful')
            ->selectRaw('SUM(amount) as total_amount')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }
}
