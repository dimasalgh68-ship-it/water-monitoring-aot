<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\SensorReading;
use App\Models\Alert;
use App\Services\AlertService;

class MonitoringController2 extends Controller
{
    private $baseUrl = "https://monitoring-help-trpl-c-default-rtdb.asia-southeast1.firebasedatabase.app";
    private $devicePath = "/sensors/device_01";
    private $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    public function index()
    {
        return view('monitoring.index2');
    }

    /**
     * Get current sensor data and chart data
     */
    public function getData()
    {
        try {
            // Ambil data dari Firebase dengan timeout
            $response = Http::timeout(10)->get("{$this->baseUrl}{$this->devicePath}.json");
            
            if (!$response->successful()) {
                return $this->errorResponse('Failed to fetch data from Firebase');
            }

            $data = $response->json();

            // Validasi data
            if (!$data || !isset($data['current']) || !isset($data['logs'])) {
                return $this->errorResponse('Invalid data structure from Firebase');
            }

            // Process current data
            $current = $this->processCurrentData($data['current']);

            // Process logs untuk chart
            $chartData = $this->processChartData($data['logs']);

            // Cache data untuk mengurangi request ke Firebase
            Cache::put('latest_sensor_data', [
                'current' => $current,
                'chart' => $chartData,
                'timestamp' => now()->toIso8601String()
            ], now()->addSeconds(5));

            return response()->json([
                'success' => true,
                'current' => $current,
                'labels' => $chartData['labels'],
                'ph' => $chartData['ph'],
                'turbidity' => $chartData['turbidity'],
                'tds' => $chartData['tds'],
                'timestamp' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching sensor data: ' . $e->getMessage());
            
            // Return cached data jika ada error
            $cached = Cache::get('latest_sensor_data');
            if ($cached) {
                return response()->json([
                    'success' => true,
                    'current' => $cached['current'],
                    'labels' => $cached['chart']['labels'],
                    'ph' => $cached['chart']['ph'],
                    'turbidity' => $cached['chart']['turbidity'],
                    'tds' => $cached['chart']['tds'],
                    'cached' => true,
                    'timestamp' => $cached['timestamp']
                ]);
            }

            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Get paginated historical logs
     */
    public function getLogs(Request $request)
    {
        try {
            $page = max(1, (int)$request->get('page', 1));
            $perPage = 10;

            // Ambil logs dari Firebase
            $response = Http::timeout(10)->get("{$this->baseUrl}{$this->devicePath}/logs.json");
            
            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'total' => 0,
                    'message' => 'Failed to fetch logs'
                ]);
            }

            $logsRaw = $response->json();

            if (!$logsRaw || !is_array($logsRaw)) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'total' => 0,
                    'page' => $page,
                    'perPage' => $perPage
                ]);
            }

            // Konversi dan sort logs
            $logs = $this->processLogs($logsRaw);

            // Pagination
            $total = count($logs);
            $offset = ($page - 1) * $perPage;
            $paginated = array_slice($logs, $offset, $perPage);

            return response()->json([
                'success' => true,
                'data' => $paginated,
                'total' => $total,
                'page' => $page,
                'perPage' => $perPage,
                'totalPages' => ceil($total / $perPage),
                'timestamp' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching logs: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'data' => [],
                'total' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Process current sensor data
     */
    private function processCurrentData($current)
    {
        return [
            'ph' => $this->sanitizeFloat($current['ph'] ?? 0, 0, 14),
            'tds' => $this->sanitizeFloat($current['tds'] ?? 0, 0, 9999),
            'turbidity' => $this->sanitizeFloat($current['turbidity'] ?? 0, 0, 9999),
            'timestamp' => $current['timestamp'] ?? 0,
            'quality' => $this->calculateWaterQuality($current)
        ];
    }

    /**
     * Process logs for chart display
     */
    private function processChartData($logs)
    {
        if (!is_array($logs)) {
            return [
                'labels' => [],
                'ph' => [],
                'turbidity' => [],
                'tds' => []
            ];
        }

        // Convert to array dan sort by timestamp
        $logsArray = array_values($logs);
        usort($logsArray, function($a, $b) {
            return ($a['timestamp'] ?? 0) <=> ($b['timestamp'] ?? 0);
        });

        // Ambil 20 data terakhir untuk chart yang lebih informatif
        $latestLogs = array_slice($logsArray, -20);

        $labels = [];
        $phData = [];
        $turbidityData = [];
        $tdsData = [];

        foreach ($latestLogs as $log) {
            $timestamp = $log['timestamp'] ?? 0;
            
            // Format timestamp lebih readable
            if ($timestamp > 0) {
                $labels[] = $this->formatTimestamp($timestamp);
            } else {
                $labels[] = '-';
            }

            $phData[] = $this->sanitizeFloat($log['ph'] ?? 0, 0, 14);
            $turbidityData[] = $this->sanitizeFloat($log['turbidity'] ?? 0, 0, 9999);
            $tdsData[] = $this->sanitizeFloat($log['tds'] ?? 0, 0, 9999);
        }

        return [
            'labels' => $labels,
            'ph' => $phData,
            'turbidity' => $turbidityData,
            'tds' => $tdsData
        ];
    }

    /**
     * Process and sort logs
     */
    private function processLogs($logsRaw)
    {
        $logs = [];

        foreach ($logsRaw as $key => $log) {
            if (is_array($log)) {
                $logs[] = [
                    'id' => $key,
                    'ph' => $this->sanitizeFloat($log['ph'] ?? 0, 0, 14),
                    'tds' => $this->sanitizeFloat($log['tds'] ?? 0, 0, 9999),
                    'turbidity' => $this->sanitizeFloat($log['turbidity'] ?? 0, 0, 9999),
                    'timestamp' => $log['timestamp'] ?? 0,
                    'datetime' => $this->formatDateTime($log['timestamp'] ?? 0)
                ];
            }
        }

        // Sort by timestamp descending (terbaru dulu)
        usort($logs, function($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        return $logs;
    }

    /**
     * Calculate overall water quality
     */
    private function calculateWaterQuality($data)
    {
        $ph = $data['ph'] ?? 0;
        $tds = $data['tds'] ?? 0;
        $turbidity = $data['turbidity'] ?? 0;

        $score = 0;

        // pH scoring (ideal: 6.5-8.5)
        if ($ph >= 6.5 && $ph <= 8.5) {
            $score += 33;
        } elseif ($ph >= 6 && $ph <= 9) {
            $score += 20;
        } else {
            $score += 5;
        }

        // TDS scoring (ideal: < 300 ppm)
        if ($tds < 300) {
            $score += 33;
        } elseif ($tds < 600) {
            $score += 20;
        } else {
            $score += 5;
        }

        // Turbidity scoring (ideal: < 1 NTU)
        if ($turbidity < 1) {
            $score += 34;
        } elseif ($turbidity < 5) {
            $score += 20;
        } else {
            $score += 5;
        }

        // Determine quality level
        if ($score >= 80) {
            return ['level' => 'excellent', 'score' => $score, 'label' => 'Excellent'];
        } elseif ($score >= 60) {
            return ['level' => 'good', 'score' => $score, 'label' => 'Good'];
        } elseif ($score >= 40) {
            return ['level' => 'fair', 'score' => $score, 'label' => 'Fair'];
        } else {
            return ['level' => 'poor', 'score' => $score, 'label' => 'Poor'];
        }
    }

    /**
     * Sanitize float value with min/max bounds
     */
    private function sanitizeFloat($value, $min = 0, $max = 9999)
    {
        $float = (float)$value;
        return max($min, min($max, $float));
    }

    /**
     * Format timestamp for chart labels
     */
    private function formatTimestamp($timestamp)
    {
        if ($timestamp < 3600) {
            // Less than 1 hour, show seconds
            return $timestamp . 's';
        } elseif ($timestamp < 86400) {
            // Less than 1 day, show minutes
            return floor($timestamp / 60) . 'm';
        } else {
            // Show hours
            return floor($timestamp / 3600) . 'h';
        }
    }

    /**
     * Format timestamp to datetime string
     */
    private function formatDateTime($timestamp)
    {
        if ($timestamp > 0) {
            // Jika timestamp dalam detik sejak device start
            $duration = $timestamp;
            $hours = floor($duration / 3600);
            $minutes = floor(($duration % 3600) / 60);
            $seconds = $duration % 60;
            
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }
        return '-';
    }

    /**
     * Return error response
     */
    private function errorResponse($message)
    {
        return response()->json([
            'success' => false,
            'current' => [
                'ph' => 0,
                'tds' => 0,
                'turbidity' => 0,
                'timestamp' => 0
            ],
            'labels' => [],
            'ph' => [],
            'turbidity' => [],
            'tds' => [],
            'message' => $message
        ], 200); // Tetap 200 agar frontend tidak error
    }

    /**
     * Get statistical data
     */
    public function getStats()
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}{$this->devicePath}/logs.json");
            
            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch data'
                ]);
            }

            $logsRaw = $response->json();

            if (!$logsRaw || !is_array($logsRaw)) {
                return response()->json([
                    'success' => true,
                    'stats' => $this->getEmptyStats()
                ]);
            }

            $logs = array_values($logsRaw);
            
            // Calculate statistics
            $phValues = array_column($logs, 'ph');
            $tdsValues = array_column($logs, 'tds');
            $turbidityValues = array_column($logs, 'turbidity');

            $stats = [
                'ph' => $this->calculateStats($phValues),
                'tds' => $this->calculateStats($tdsValues),
                'turbidity' => $this->calculateStats($turbidityValues),
                'totalReadings' => count($logs),
                'timeRange' => [
                    'start' => min(array_column($logs, 'timestamp')),
                    'end' => max(array_column($logs, 'timestamp'))
                ]
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'timestamp' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            Log::error('Error calculating stats: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Export data to CSV
     */
    public function exportData(Request $request)
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}{$this->devicePath}/logs.json");
            
            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch data'
                ]);
            }

            $logsRaw = $response->json();

            if (!$logsRaw || !is_array($logsRaw)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data available'
                ]);
            }

            $logs = $this->processLogs($logsRaw);

            // Create CSV
            $filename = 'water_quality_data_' . date('Y-m-d_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($logs) {
                $file = fopen('php://output', 'w');
                
                // Header
                fputcsv($file, ['Timestamp', 'Time', 'pH', 'TDS (PPM)', 'Turbidity (NTU)']);
                
                // Data
                foreach ($logs as $log) {
                    fputcsv($file, [
                        $log['timestamp'],
                        $log['datetime'],
                        $log['ph'],
                        $log['tds'],
                        $log['turbidity']
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Error exporting data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Calculate statistics for a dataset
     */
    private function calculateStats($values)
    {
        if (empty($values)) {
            return [
                'min' => 0,
                'max' => 0,
                'avg' => 0,
                'median' => 0,
                'stdDev' => 0
            ];
        }

        $count = count($values);
        $sum = array_sum($values);
        $avg = $sum / $count;

        // Sort for median
        sort($values);
        $middle = floor($count / 2);
        $median = $count % 2 == 0 
            ? ($values[$middle - 1] + $values[$middle]) / 2 
            : $values[$middle];

        // Standard deviation
        $variance = 0;
        foreach ($values as $value) {
            $variance += pow($value - $avg, 2);
        }
        $stdDev = sqrt($variance / $count);

        return [
            'min' => round(min($values), 2),
            'max' => round(max($values), 2),
            'avg' => round($avg, 2),
            'median' => round($median, 2),
            'stdDev' => round($stdDev, 2)
        ];
    }

    /**
     * Get empty stats structure
     */
    private function getEmptyStats()
    {
        return [
            'ph' => ['min' => 0, 'max' => 0, 'avg' => 0, 'median' => 0, 'stdDev' => 0],
            'tds' => ['min' => 0, 'max' => 0, 'avg' => 0, 'median' => 0, 'stdDev' => 0],
            'turbidity' => ['min' => 0, 'max' => 0, 'avg' => 0, 'median' => 0, 'stdDev' => 0],
            'totalReadings' => 0,
            'timeRange' => ['start' => 0, 'end' => 0]
        ];
    }

    /**
     * Store sensor data from ESP32 (optional backup to database)
     */
    public function storeSensorData(Request $request)
    {
        try {
            $validated = $request->validate([
                'ph' => 'required|numeric|min:0|max:14',
                'tds' => 'required|numeric|min:0',
                'turbidity' => 'required|numeric|min:0',
                'timestamp' => 'required|integer'
            ]);

            // Calculate quality
            $quality = $this->calculateWaterQuality($validated);

            // Store to database
            $reading = SensorReading::create([
                'device_id' => 'device_01',
                'ph' => $validated['ph'],
                'tds' => $validated['tds'],
                'turbidity' => $validated['turbidity'],
                'timestamp' => $validated['timestamp'],
                'quality_level' => $quality['level'],
                'quality_score' => $quality['score']
            ]);

            // Check for alerts
            $alerts = $this->alertService->checkReading($reading);
            
            // Auto-resolve old alerts if values normalized
            $this->alertService->autoResolveAlerts($reading);

            return response()->json([
                'success' => true,
                'message' => 'Data stored successfully',
                'reading_id' => $reading->id,
                'alerts_created' => count($alerts)
            ]);

        } catch (\Exception $e) {
            Log::error('Error storing sensor data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get alerts
     */
    public function getAlerts(Request $request)
    {
        try {
            $status = $request->get('status', 'unresolved'); // unresolved, resolved, all
            $severity = $request->get('severity'); // warning, critical
            $limit = min((int)$request->get('limit', 10), 50);

            $query = Alert::forDevice('device_01')
                ->orderBy('created_at', 'desc');

            if ($status === 'unresolved') {
                $query->unresolved();
            } elseif ($status === 'resolved') {
                $query->where('is_resolved', true);
            }

            if ($severity) {
                $query->severity($severity);
            }

            $alerts = $query->limit($limit)->get();

            return response()->json([
                'success' => true,
                'alerts' => $alerts,
                'count' => $alerts->count(),
                'unresolved_count' => Alert::forDevice('device_01')->unresolved()->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching alerts: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Resolve alert
     */
    public function resolveAlert($id)
    {
        try {
            $alert = Alert::findOrFail($id);
            $alert->resolve();

            return response()->json([
                'success' => true,
                'message' => 'Alert resolved successfully',
                'alert' => $alert
            ]);

        } catch (\Exception $e) {
            Log::error('Error resolving alert: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }
}
