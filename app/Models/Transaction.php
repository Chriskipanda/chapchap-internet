<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'amount',
        'status',
        'voucher_code',
        'external_reference',
        'device_id',
        'mac_address',
    ];

    /**
     * Get the device used for this transaction
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id');
    }

    /**
     * Get the package associated with the transaction
     */
    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    /**
     * Get the user associated with the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
