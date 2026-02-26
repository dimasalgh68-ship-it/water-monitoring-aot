# Water Quality Monitoring - Logic Documentation

## 📋 Overview
Sistem monitoring kualitas air real-time menggunakan ESP32, Firebase, dan Laravel.

## 🔄 Data Flow

```
ESP32 Sensors → Firebase Realtime DB → Laravel Backend → Web Dashboard
```

## 🎯 Controller Logic (MonitoringController2.php)

### 1. **getData()** - Ambil Data Real-time
**Endpoint:** `GET /monitoring/data`

**Fungsi:**
- Mengambil data sensor terkini dari Firebase
- Memproses data untuk chart (20 data terakhir)
- Menghitung kualitas air secara keseluruhan
- Caching data selama 5 detik untuk efisiensi
- Fallback ke cached data jika Firebase error

**Response:**
```json
{
  "success": true,
  "current": {
    "ph": 7.2,
    "tds": 150.5,
    "turbidity": 0.8,
    "timestamp": 1234,
    "quality": {
      "level": "excellent",
      "score": 95,
      "label": "Excellent"
    }
  },
  "labels": ["10s", "20s", "30s", ...],
  "ph": [7.1, 7.2, 7.3, ...],
  "turbidity": [0.8, 0.9, 0.7, ...],
  "tds": [150, 155, 148, ...],
  "timestamp": "2024-02-25T10:30:00Z"
}
```

### 2. **getLogs()** - Ambil Data Historis
**Endpoint:** `GET /monitoring/logs?page=1`

**Fungsi:**
- Mengambil semua log dari Firebase
- Sorting berdasarkan timestamp (terbaru dulu)
- Pagination (10 data per halaman)
- Format timestamp yang readable

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": "-OmIjqcDQlKTTLwkbk_a",
      "ph": 7.2,
      "tds": 150.5,
      "turbidity": 0.8,
      "timestamp": 1234,
      "datetime": "00:20:34"
    }
  ],
  "total": 100,
  "page": 1,
  "perPage": 10,
  "totalPages": 10
}
```

### 3. **getStats()** - Statistik Data
**Endpoint:** `GET /monitoring/stats`

**Fungsi:**
- Menghitung statistik untuk setiap parameter:
  - Minimum
  - Maximum
  - Average (rata-rata)
  - Median
  - Standard Deviation
- Total pembacaan sensor
- Range waktu data

**Response:**
```json
{
  "success": true,
  "stats": {
    "ph": {
      "min": 6.5,
      "max": 8.2,
      "avg": 7.3,
      "median": 7.2,
      "stdDev": 0.4
    },
    "tds": { ... },
    "turbidity": { ... },
    "totalReadings": 500,
    "timeRange": {
      "start": 0,
      "end": 5000
    }
  }
}
```

### 4. **exportData()** - Export ke CSV
**Endpoint:** `GET /monitoring/export`

**Fungsi:**
- Export semua data ke file CSV
- Format: Timestamp, Time, pH, TDS, Turbidity
- Auto-download dengan nama file berisi tanggal

**Output File:**
```csv
Timestamp,Time,pH,TDS (PPM),Turbidity (NTU)
1234,00:20:34,7.2,150.5,0.8
1244,00:20:44,7.3,152.0,0.9
```

## 🧮 Helper Functions

### processCurrentData()
- Sanitasi nilai sensor (min/max bounds)
- Hitung kualitas air keseluruhan
- Return data terstruktur

### processChartData()
- Ambil 20 data terakhir
- Sort by timestamp
- Format label yang readable
- Sanitasi semua nilai

### processLogs()
- Convert Firebase object ke array
- Sort descending (terbaru dulu)
- Format datetime
- Sanitasi nilai

### calculateWaterQuality()
**Scoring System:**

**pH (33 points max):**
- 6.5-8.5: 33 points (Excellent)
- 6.0-9.0: 20 points (Good)
- Lainnya: 5 points (Poor)

**TDS (33 points max):**
- < 300 ppm: 33 points (Excellent)
- < 600 ppm: 20 points (Good)
- ≥ 600 ppm: 5 points (Poor)

**Turbidity (34 points max):**
- < 1 NTU: 34 points (Clear)
- < 5 NTU: 20 points (Good)
- ≥ 5 NTU: 5 points (Cloudy)

**Total Score:**
- 80-100: Excellent
- 60-79: Good
- 40-59: Fair
- 0-39: Poor

### sanitizeFloat()
- Validasi dan batasi nilai float
- Prevent invalid data
- Min/max bounds checking

### formatTimestamp()
- < 1 hour: tampilkan detik (e.g., "45s")
- < 1 day: tampilkan menit (e.g., "15m")
- ≥ 1 day: tampilkan jam (e.g., "3h")

### formatDateTime()
- Convert timestamp ke format HH:MM:SS
- Untuk display di tabel logs

## 🛡️ Error Handling

### Try-Catch Blocks
Semua method utama dilindungi try-catch untuk:
- Network errors
- Firebase timeout
- Invalid data structure
- Parsing errors

### Caching Strategy
- Cache data selama 5 detik
- Fallback ke cached data saat error
- Reduce Firebase requests
- Improve response time

### Timeout Protection
- HTTP timeout 10 detik
- Prevent hanging requests
- Graceful degradation

### Logging
- Log semua error ke Laravel log
- Memudahkan debugging
- Track system health

## 📊 Data Validation

### Input Validation
- pH: 0-14 range
- TDS: 0-9999 ppm
- Turbidity: 0-9999 NTU
- Timestamp: positive integer

### Output Sanitization
- Float rounding (2 decimal places)
- Array bounds checking
- Null coalescing
- Type casting

## 🚀 Performance Optimization

1. **Caching**: Reduce Firebase calls
2. **Pagination**: Limit data transfer
3. **Timeout**: Prevent hanging
4. **Lazy Loading**: Chart data only when needed
5. **Efficient Sorting**: Use native PHP functions

## 🔐 Security Considerations

1. **Input Sanitization**: All user inputs sanitized
2. **Type Casting**: Strict type checking
3. **Bounds Checking**: Min/max validation
4. **Error Messages**: No sensitive info exposed
5. **HTTP Timeout**: Prevent DoS

## 📱 Frontend Integration

Dashboard JavaScript akan memanggil:
- `/monitoring/data` setiap 3 detik (real-time)
- `/monitoring/logs` setiap 5 detik (page 1 only)
- `/monitoring/stats` on-demand
- `/monitoring/export` saat user klik export

## 🎨 Response Format

Semua response menggunakan format konsisten:
```json
{
  "success": true/false,
  "data": { ... },
  "message": "error message if any",
  "timestamp": "ISO 8601 format"
}
```

## 📝 Notes

- Firebase path: `/sensors/device_01`
- Chart menampilkan 20 data terakhir
- Logs pagination: 10 per halaman
- Cache duration: 5 detik
- HTTP timeout: 10 detik
- Auto-refresh: 3 detik (data), 5 detik (logs)
