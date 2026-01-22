<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessStatistic extends Model
{
    use HasFactory;

    protected $table = 'business_statistics';

    protected $fillable = [
        'date',
        'total_customers',
        'active_customers',
        'total_transactions',
        'successful_transactions',
        'total_revenue',
        'average_transaction_value',
        'daily_revenue',
        'new_customers',
    ];

    protected $casts = [
        'date' => 'date',
        'total_revenue' => 'decimal:2',
        'average_transaction_value' => 'decimal:2',
        'daily_revenue' => 'decimal:2',
    ];

    /**
     * Get success rate percentage
     */
    public function getSuccessRatePercentage(): float
    {
        if ($this->total_transactions === 0) {
            return 0;
        }

        return round(($this->successful_transactions / $this->total_transactions) * 100, 2);
    }

    /**
     * Scope for date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for latest stats
     */
    public function scopeLatest($query, $days = 30)
    {
        return $query->where('date', '>=', now()->subDays($days))
            ->orderByDesc('date');
    }
}
