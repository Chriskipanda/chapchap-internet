<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotspotConnection extends Model
{
    use SoftDeletes;

    protected $table = 'hotspot_connections';

    protected $fillable = [
        'user_id',
        'package_id',
        'ip_address',
        'mac_address',
        'device_name',
        'connection_type',
        'bandwidth_limit',
        'data_used',
        'connected_at',
        'disconnected_at',
        'is_active',
        'session_token',
        'location',
    ];

    protected $casts = [
        'connected_at' => 'datetime',
        'disconnected_at' => 'datetime',
        'is_active' => 'boolean',
        'data_used' => 'decimal:2',
        'bandwidth_limit' => 'integer',
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Scope for active connections
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('disconnected_at');
    }

    /**
     * Scope for user connections
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get connection duration in minutes
     */
    public function getConnectionDurationAttribute()
    {
        $end = $this->disconnected_at ?? now();
        return $this->connected_at->diffInMinutes($end);
    }

    /**
     * Get connection duration formatted
     */
    public function getFormattedDurationAttribute()
    {
        $minutes = $this->connectionDuration;
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return "{$hours}h {$mins}m";
        }
        return "{$mins}m";
    }

    /**
     * Calculate data remaining
     */
    public function getDataRemainingAttribute()
    {
        if (!$this->package) {
            return 0;
        }
        $dataAmount = $this->package->data_amount * 1024; // Convert GB to MB
        return max(0, $dataAmount - $this->data_used);
    }

    /**
     * Get data usage percentage
     */
    public function getDataUsagePercentageAttribute()
    {
        if (!$this->package) {
            return 0;
        }
        $dataAmount = $this->package->data_amount * 1024;
        return round(($this->data_used / $dataAmount) * 100, 2);
    }
}
