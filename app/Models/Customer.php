<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'mac_address',
    ];

    /**
     * Get all devices for this customer
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    /**
     * Get transactions for this customer
     */
    public function transactions()
    {
        return Transaction::where('phone', $this->phone_number);
    }

    /**
     * Polymorphic activity logs
     */
    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'actor');
    }
}
