# Water Quality Monitoring - API Documentation

## Base URL
```
http://localhost:8000
```

## Endpoints

### 1. Get Dashboard View
```
GET /
```
Returns the main dashboard HTML page.

---

### 2. Get Current Sensor Data
```
GET /monitoring/data
```

**Description:** Get current sensor readings and chart data.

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
  "labels": ["10s", "20s", "30s"],
  "ph": [7.1, 7.2, 7.3],
  "turbidity": [0.8, 0.9, 0.7],
  "tds": [150, 155, 148],
  "timestamp": "2024-02-25T10:30:00Z"
}
```

---

### 3. Get Historical Logs
```
GET /monitoring/logs?page=1
```

**Query Parameters:**
- `page` (optional): Page number, default: 1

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

---

### 4. Get Statistics
```
GET /monitoring/stats
```

**Description:** Get statistical analysis of sensor data.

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
    "tds": {
      "min": 100,
      "max": 300,
      "avg": 180,
      "median": 175,
      "stdDev": 45
    },
    "turbidity": {
      "min": 0.5,
      "max": 2.5,
      "avg": 1.2,
      "median": 1.1,
      "stdDev": 0.3
    },
    "totalReadings": 500,
    "timeRange": {
      "start": 0,
      "end": 5000
    }
  },
  "timestamp": "2024-02-25T10:30:00Z"
}
```

---

### 5. Export Data to CSV
```
GET /monitoring/export
```

**Description:** Download all sensor data as CSV file.

**Response:** CSV file download
```csv
Timestamp,Time,pH,TDS (PPM),Turbidity (NTU)
1234,00:20:34,7.2,150.5,0.8
1244,00:20:44,7.3,152.0,0.9
```

---

### 6. Get Alerts
```
GET /monitoring/alerts?status=unresolved&severity=critical&limit=10
```

**Query Parameters:**
- `status` (optional): Filter by status - `unresolved`, `resolved`, `all`. Default: `unresolved`
- `severity` (optional): Filter by severity - `warning`, `critical`
- `limit` (optional): Maximum number of alerts to return (max: 50). Default: 10

**Response:**
```json
{
  "success": true,
  "alerts": [
    {
      "id": 1,
      "device_id": "device_01",
      "alert_type": "ph_critical",
      "severity": "critical",
      "value": 10.5,
      "threshold": 9.0,
      "message": "CRITICAL: pH Level is 10.5 (threshold: 9.0)",
      "is_resolved": false,
      "resolved_at": null,
      "created_at": "2024-02-25T10:30:00Z",
      "updated_at": "2024-02-25T10:30:00Z"
    }
  ],
  "count": 1,
  "unresolved_count": 3
}
```

---

### 7. Resolve Alert
```
POST /monitoring/alerts/{id}/resolve
```

**Path Parameters:**
- `id`: Alert ID

**Response:**
```json
{
  "success": true,
  "message": "Alert resolved successfully",
  "alert": {
    "id": 1,
    "device_id": "device_01",
    "alert_type": "ph_critical",
    "severity": "critical",
    "value": 10.5,
    "threshold": 9.0,
    "message": "CRITICAL: pH Level is 10.5 (threshold: 9.0)",
    "is_resolved": true,
    "resolved_at": "2024-02-25T10:35:00Z",
    "created_at": "2024-02-25T10:30:00Z",
    "updated_at": "2024-02-25T10:35:00Z"
  }
}
```

---

### 8. Store Sensor Data (ESP32 Endpoint)
```
POST /api/sensor/store
```

**Description:** Store sensor data from ESP32 to database (optional backup).

**Request Body:**
```json
{
  "ph": 7.2,
  "tds": 150.5,
  "turbidity": 0.8,
  "timestamp": 1234
}
```

**Validation Rules:**
- `ph`: required, numeric, min: 0, max: 14
- `tds`: required, numeric, min: 0
- `turbidity`: required, numeric, min: 0
- `timestamp`: required, integer

**Response:**
```json
{
  "success": true,
  "message": "Data stored successfully",
  "reading_id": 123,
  "alerts_created": 0
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Validation error message"
}
```

---

## Alert Thresholds

### pH Levels
- **Normal Range:** 6.0 - 9.0
- **Warning:** < 6.0 or > 9.0
- **Critical:** < 5.0 or > 10.0

### TDS (Total Dissolved Solids)
- **Excellent:** < 300 ppm
- **Good:** 300 - 600 ppm
- **Warning:** > 600 ppm
- **Critical:** > 1000 ppm

### Turbidity
- **Clear:** < 1 NTU
- **Good:** 1 - 5 NTU
- **Warning:** > 5 NTU
- **Critical:** > 10 NTU

---

## Water Quality Scoring

Total score is calculated from three parameters (0-100):

### pH Score (33 points max)
- 6.5 - 8.5: 33 points (Excellent)
- 6.0 - 9.0: 20 points (Good)
- Others: 5 points (Poor)

### TDS Score (33 points max)
- < 300 ppm: 33 points (Excellent)
- < 600 ppm: 20 points (Good)
- ≥ 600 ppm: 5 points (Poor)

### Turbidity Score (34 points max)
- < 1 NTU: 34 points (Clear)
- < 5 NTU: 20 points (Good)
- ≥ 5 NTU: 5 points (Cloudy)

### Overall Quality
- **80-100:** Excellent
- **60-79:** Good
- **40-59:** Fair
- **0-39:** Poor

---

## Error Responses

All endpoints return consistent error format:

```json
{
  "success": false,
  "message": "Error description"
}
```

**Common HTTP Status Codes:**
- `200`: Success
- `400`: Bad Request (validation error)
- `404`: Not Found
- `500`: Internal Server Error

---

## Rate Limiting

No rate limiting currently implemented. Consider adding for production:
- Recommended: 60 requests per minute per IP
- ESP32 endpoint: 1 request per 10 seconds

---

## Caching

- Current sensor data cached for 5 seconds
- Reduces Firebase API calls
- Automatic fallback to cached data on Firebase errors

---

## Auto-Refresh Intervals

**Frontend (Dashboard):**
- Current data: Every 3 seconds
- Historical logs: Every 5 seconds (page 1 only)
- Alerts: Every 10 seconds (recommended)

---

## Database Cleanup

Run cleanup command to remove old data:

```bash
php artisan monitoring:cleanup --days=30
```

This removes:
- Sensor readings older than specified days
- Resolved alerts older than specified days

**Recommended:** Schedule this command to run daily via cron.

---

## Configuration

All settings can be configured in `.env` file:

```env
# Firebase
FIREBASE_DATABASE_URL=https://your-project.firebaseio.com
FIREBASE_DEVICE_PATH=/sensors/device_01

# Alert Thresholds
ALERT_PH_MIN=6.0
ALERT_PH_MAX=9.0
ALERT_TDS_WARNING=600
ALERT_TDS_CRITICAL=1000
ALERT_TURBIDITY_WARNING=5
ALERT_TURBIDITY_CRITICAL=10

# Display Settings
MONITORING_CHART_POINTS=20
MONITORING_LOGS_PER_PAGE=10
MONITORING_REFRESH_INTERVAL=3000
MONITORING_LOGS_REFRESH_INTERVAL=5000

# Database
MONITORING_DB_ENABLED=true
MONITORING_RETENTION_DAYS=30
```

---

## Testing

Use tools like Postman or curl to test endpoints:

```bash
# Get current data
curl http://localhost:8000/monitoring/data

# Get logs
curl http://localhost:8000/monitoring/logs?page=1

# Get alerts
curl http://localhost:8000/monitoring/alerts?status=unresolved

# Store sensor data
curl -X POST http://localhost:8000/api/sensor/store \
  -H "Content-Type: application/json" \
  -d '{"ph":7.2,"tds":150.5,"turbidity":0.8,"timestamp":1234}'
```
