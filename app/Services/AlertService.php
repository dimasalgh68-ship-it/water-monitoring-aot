<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\SensorReading;

class AlertService
{
    // Threshold values
    const PH_MIN = 6.0;
    const PH_MAX = 9.0;
    const PH_CRITICAL_MIN = 5.0;
    const PH_CRITICAL_MAX = 10.0;
    
    const TDS_WARNING = 600;
    const TDS_CRITICAL = 1000;
    
    const TURBIDITY_WARNING = 5;
    const TURBIDITY_CRITICAL = 10;

    /**
     * Check sensor reading and create alerts if needed
     */
    public function checkReading(SensorReading $reading)
    {
        $alerts = [];

        // Check pH
        if ($reading->ph < self::PH_CRITICAL_MIN || $reading->ph > self::PH_CRITICAL_MAX) {
            $alerts[] = $this->createAlert($reading, 'ph', 'critical', $reading->ph);
        } elseif ($reading->ph < self::PH_MIN || $reading->ph > self::PH_MAX) {
            $alerts[] = $this->createAlert($reading, 'ph', 'warning', $reading->ph);
        }

        // Check TDS
        if ($reading->tds > self::TDS_CRITICAL) {
            $alerts[] = $this->createAlert($reading, 'tds', 'critical', $reading->tds);
        } elseif ($reading->tds > self::TDS_WARNING) {
            $alerts[] = $this->createAlert($reading, 'tds', 'warning', $reading->tds);
        }

        // Check Turbidity
        if ($reading->turbidity > self::TURBIDITY_CRITICAL) {
            $alerts[] = $this->createAlert($reading, 'turbidity', 'critical', $reading->turbidity);
        } elseif ($reading->turbidity > self::TURBIDITY_WARNING) {
            $alerts[] = $this->createAlert($reading, 'turbidity', 'warning', $reading->turbidity);
        }

        return $alerts;
    }

    /**
     * Create alert
     */
    private function createAlert(SensorReading $reading, $type, $severity, $value)
    {
        $threshold = $this->getThreshold($type, $severity);
        $message = $this->generateMessage($type, $severity, $value, $threshold);

        return Alert::create([
            'device_id' => $reading->device_id,
            'alert_type' => "{$type}_{$severity}",
            'severity' => $severity,
            'value' => $value,
            'threshold' => $threshold,
            'message' => $message
        ]);
    }

    /**
     * Get threshold value
     */
    private function getThreshold($type, $severity)
    {
        return match([$type, $severity]) {
            ['ph', 'critical'] => self::PH_CRITICAL_MIN,
            ['ph', 'warning'] => self::PH_MIN,
            ['tds', 'critical'] => self::TDS_CRITICAL,
            ['tds', 'warning'] => self::TDS_WARNING,
            ['turbidity', 'critical'] => self::TURBIDITY_CRITICAL,
            ['turbidity', 'warning'] => self::TURBIDITY_WARNING,
            default => 0
        };
    }

    /**
     * Generate alert message
     */
    private function generateMessage($type, $severity, $value, $threshold)
    {
        $typeLabel = match($type) {
            'ph' => 'pH Level',
            'tds' => 'TDS Level',
            'turbidity' => 'Turbidity Level',
            default => 'Sensor'
        };

        $severityLabel = $severity === 'critical' ? 'CRITICAL' : 'WARNING';

        return "{$severityLabel}: {$typeLabel} is {$value} (threshold: {$threshold})";
    }

    /**
     * Get unresolved alerts
     */
    public function getUnresolvedAlerts($deviceId = 'device_01')
    {
        return Alert::forDevice($deviceId)
            ->unresolved()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Auto-resolve alerts if values return to normal
     */
    public function autoResolveAlerts(SensorReading $reading)
    {
        $unresolvedAlerts = $this->getUnresolvedAlerts($reading->device_id);

        foreach ($unresolvedAlerts as $alert) {
            if ($this->shouldResolve($alert, $reading)) {
                $alert->resolve();
            }
        }
    }

    /**
     * Check if alert should be resolved
     */
    private function shouldResolve(Alert $alert, SensorReading $reading)
    {
        return match($alert->alert_type) {
            'ph_critical', 'ph_warning' => 
                $reading->ph >= self::PH_MIN && $reading->ph <= self::PH_MAX,
            'tds_critical', 'tds_warning' => 
                $reading->tds < self::TDS_WARNING,
            'turbidity_critical', 'turbidity_warning' => 
                $reading->turbidity < self::TURBIDITY_WARNING,
            default => false
        };
    }
}
