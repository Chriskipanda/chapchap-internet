<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Customer;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Calculate Key Metrics
        $totalRevenue = Transaction::where('status', 'paid')->sum('amount');
        $totalTransactions = Transaction::count();
        $activeSessions = 0; // In a real app, query MikroTik or a 'sessions' table
        $todayRevenue = Transaction::where('status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        // 2. Fetch Data for Charts/Tables
        $recentTransactions = Transaction::latest()->take(10)->get();

        // 3. Prepare Chart Data (Last 7 Days Revenue)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartData['labels'][] = $date->format('D'); // Mon, Tue...
            $chartData['data'][] = Transaction::where('status', 'paid')
                ->whereDate('created_at', $date)
                ->sum('amount');
        }

        return view('dashboard', compact(
            'totalRevenue',
            'totalTransactions',
            'activeSessions',
            'todayRevenue',
            'recentTransactions',
            'chartData'
        ));
    }

    public function transactions()
    {
        $transactions = Transaction::latest()->paginate(20);
        return view('admin.transactions', compact('transactions'));
    }
}
