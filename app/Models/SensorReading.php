<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'ph',
        'tds',
        'turbidity',
        'timestamp',
        'quality_level',
        'quality_score'
    ];

    protected $casts = [
        'ph' => 'decimal:2',
        'tds' => 'decimal:2',
        'turbidity' => 'decimal:2',
        'timestamp' => 'integer',
        'quality_score' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Scope untuk filter by device
     */
    public function scopeForDevice($query, $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }

    /**
     * Scope untuk data terbaru
     */
    public function scopeLatest($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope untuk filter by date range
     */
    public function scopeDateRange($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    /**
     * Check if reading is abnormal
     */
    public function isAbnormal()
    {
        return $this->ph < 6.0 || $this->ph > 9.0 
            || $this->tds > 600 
            || $this->turbidity > 5;
    }

    /**
     * Get quality status
     */
    public function getQualityStatusAttribute()
    {
        if ($this->quality_score >= 80) return 'excellent';
        if ($this->quality_score >= 60) return 'good';
        if ($this->quality_score >= 40) return 'fair';
        return 'poor';
    }
}
