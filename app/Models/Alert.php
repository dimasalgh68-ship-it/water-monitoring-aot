<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'alert_type',
        'severity',
        'value',
        'threshold',
        'message',
        'is_resolved',
        'resolved_at'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'threshold' => 'decimal:2',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Scope untuk alert yang belum resolved
     */
    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    /**
     * Scope untuk filter by device
     */
    public function scopeForDevice($query, $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }

    /**
     * Scope untuk filter by severity
     */
    public function scopeSeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    /**
     * Mark alert as resolved
     */
    public function resolve()
    {
        $this->update([
            'is_resolved' => true,
            'resolved_at' => now()
        ]);
    }

    /**
     * Get severity color
     */
    public function getSeverityColorAttribute()
    {
        return match($this->severity) {
            'critical' => 'red',
            'warning' => 'yellow',
            default => 'gray'
        };
    }
}
