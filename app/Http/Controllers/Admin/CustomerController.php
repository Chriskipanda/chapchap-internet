<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Get all customers with filtering
     */
    public function index(Request $request): JsonResponse
    {
        $query = Customer::query();

        // Search by phone number
        if ($request->has('search')) {
            $query->where('phone_number', 'like', '%' . $request->query('search') . '%');
        }

        // Sort
        $sortBy = $request->query('sort_by', 'created_at');
        $sortOrder = $request->query('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->query('per_page', 20);
        $customers = $query->paginate($perPage);

        return response()->json([
            'customers' => $customers,
        ], 200);
    }

    /**
     * Get customer details with transaction history
     */
    public function show($id): JsonResponse
    {
        $customer = Customer::findOrFail($id);
        
        $transactions = Transaction::where('phone', $customer->phone_number)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $stats = [
            'total_transactions' => Transaction::where('phone', $customer->phone_number)->count(),
            'successful_transactions' => Transaction::where('phone', $customer->phone_number)
                ->where('status', 'paid')
                ->count(),
            'total_spent' => Transaction::where('phone', $customer->phone_number)
                ->where('status', 'paid')
                ->sum('amount'),
            'pending_transactions' => Transaction::where('phone', $customer->phone_number)
                ->where('status', 'pending')
                ->count(),
            'failed_transactions' => Transaction::where('phone', $customer->phone_number)
                ->where('status', 'failed')
                ->count(),
        ];

        return response()->json([
            'customer' => $customer,
            'statistics' => $stats,
            'recent_transactions' => $transactions,
        ], 200);
    }

    /**
     * Search customers by phone or mac address
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->query('q');

        if (!$query || strlen($query) < 2) {
            return response()->json([
                'message' => 'Search query must be at least 2 characters',
            ], 400);
        }

        $customers = Customer::where('phone_number', 'like', '%' . $query . '%')
            ->orWhere('mac_address', 'like', '%' . $query . '%')
            ->limit(20)
            ->get();

        return response()->json([
            'customers' => $customers,
        ], 200);
    }

    /**
     * Get customers analytics
     */
    public function analytics(Request $request): JsonResponse
    {
        $days = $request->query('days', 30);
        $startDate = now()->subDays($days)->startOfDay();

        $analytics = [
            'total_customers' => Customer::count(),
            'new_customers_this_period' => Customer::where('created_at', '>=', $startDate)->count(),
            'customers_with_transactions' => Customer::whereIn(
                'phone_number',
                Transaction::select('phone')->distinct()->get()->pluck('phone')
            )->count(),
            'average_transactions_per_customer' => round(
                Transaction::count() / (Customer::count() ?: 1),
                2
            ),
            'customers_by_activity' => [
                'active_last_7_days' => $this->getActiveCustomersCount(7),
                'active_last_30_days' => $this->getActiveCustomersCount(30),
                'inactive_30_days' => Customer::whereNotIn(
                    'phone_number',
                    Transaction::where('created_at', '>=', now()->subDays(30))
                        ->select('phone')
                        ->distinct()
                )->count(),
            ],
        ];

        return response()->json([
            'analytics' => $analytics,
        ], 200);
    }

    /**
     * Export customers list
     */
    public function export(Request $request)
    {
        $customers = Customer::orderByDesc('created_at')->get();

        $filename = 'customers_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://memory', 'w');

        fputcsv($handle, ['ID', 'Phone Number', 'MAC Address', 'Joined At']);

        foreach ($customers as $customer) {
            fputcsv($handle, [
                $customer->id,
                $customer->phone_number,
                $customer->mac_address,
                $customer->created_at,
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
     * Helper function to get active customers count
     */
    private function getActiveCustomersCount($days): int
    {
        $startDate = now()->subDays($days)->startOfDay();
        return Transaction::where('created_at', '>=', $startDate)
            ->select('phone')
            ->distinct()
            ->count();
    }
}
