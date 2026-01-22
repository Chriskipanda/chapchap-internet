<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Device extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'mac_address',
        'device_name',
        'device_type',
        'os_type',
        'os_version',
        'brand',
        'model',
        'user_agent',
        'ip_address',
        'status',
        'block_reason',
        'last_connected_at',
        'blocked_at',
        'blocked_by',
        'connection_count',
        'metadata',
    ];

    protected $casts = [
        'last_connected_at' => 'datetime',
        'blocked_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'metadata' => 'json',
    ];

    /**
     * Get the customer that owns this device
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the admin who blocked this device
     */
    public function blockedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'blocked_by');
    }

    /**
     * Get all transactions for this device
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Check if device is currently active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Block this device
     */
    public function block($reason = null, $blockedBy = null)
    {
        $this->update([
            'status' => 'blocked',
            'block_reason' => $reason,
            'blocked_by' => $blockedBy,
            'blocked_at' => now(),
        ]);
    }

    /**
     * Revoke access for this device
     */
    public function revoke($reason = null, $revokedBy = null)
    {
        $this->update([
            'status' => 'revoked',
            'block_reason' => $reason,
            'blocked_by' => $revokedBy,
            'blocked_at' => now(),
        ]);
    }

    /**
     * Unblock this device
     */
    public function unblock()
    {
        $this->update([
            'status' => 'active',
            'block_reason' => null,
            'blocked_by' => null,
            'blocked_at' => null,
        ]);
    }
}
