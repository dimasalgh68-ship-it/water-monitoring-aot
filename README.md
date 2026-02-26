# 💧 Water Quality Monitoring System

Real-time IoT water quality monitoring system using ESP32, Firebase, and Laravel.

## 🌟 Features

### ✅ Real-time Monitoring
- Live sensor data from ESP32 (pH, TDS, Turbidity)
- Auto-refresh every 3 seconds
- Beautiful gradient dashboard with glass morphism design

### 📊 Data Visualization
- Interactive line charts with Chart.js
- 20 data points for trend analysis
- Color-coded metrics with status badges

### 🚨 Smart Alerts
- Automatic alert generation for abnormal values
- Warning and Critical severity levels
- Auto-resolve when values return to normal
- Alert history tracking

### 📈 Analytics & Statistics
- Min, Max, Average, Median, Standard Deviation
- Water quality scoring (0-100)
- Historical data analysis

### 💾 Data Management
- Firebase Realtime Database integration
- Local database backup (MySQL)
- CSV export functionality
- Automatic data cleanup (configurable retention)

### 🎨 Modern UI/UX
- Responsive design (mobile-friendly)
- Gradient backgrounds
- Smooth animations and transitions
- Status indicators with pulse effects

## 🛠️ Tech Stack

**Backend:**
- Laravel 11
- PHP 8.2+
- MySQL

**Frontend:**
- Tailwind CSS
- Chart.js
- Lucide Icons
- Vanilla JavaScript

**IoT:**
- ESP32
- Arduino IDE
- Firebase Realtime Database

**Sensors:**
- pH Sensor (Analog)
- TDS Sensor (Analog)
- Turbidity Sensor (Analog)

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- Node.js & NPM (for Vite)
- ESP32 Development Board
- Arduino IDE
- Firebase Account

## 🚀 Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd water-quality-monitoring
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iot_trpl
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configure Firebase
Edit `.env` file:
```env
FIREBASE_DATABASE_URL=https://your-project.firebaseio.com
FIREBASE_DEVICE_PATH=/sensors/device_01
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Start Development Server
```bash
php artisan serve
npm run dev
```

Visit: `http://localhost:8000`

## 🔧 ESP32 Setup

### 1. Install Arduino IDE
Download from: https://www.arduino.cc/en/software

### 2. Install ESP32 Board
- Open Arduino IDE
- Go to File > Preferences
- Add to "Additional Board Manager URLs":
  ```
  https://dl.espressif.com/dl/package_esp32_index.json
  ```
- Go to Tools > Board > Boards Manager
- Search "ESP32" and install

### 3. Install Libraries
Install these libraries via Library Manager:
- WiFi (built-in)
- HTTPClient (built-in)
- ArduinoJson
- EEPROM (built-in)

### 4. Configure WiFi & Firebase
Edit `kode_iot/monitor.ino`:
```cpp
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";
String firebaseHost = "https://your-project.firebaseio.com";
```

### 5. Upload to ESP32
- Connect ESP32 via USB
- Select Board: "ESP32 Dev Module"
- Select Port
- Click Upload

## 📊 Sensor Connections

### pH Sensor
- VCC → 3.3V
- GND → GND
- Signal → GPIO 34

### TDS Sensor
- VCC → 3.3V
- GND → GND
- Signal → GPIO 35

### Turbidity Sensor
- VCC → 3.3V
- GND → GND
- Signal → GPIO 32

## 🎯 Usage

### Dashboard
Access the main dashboard at `http://localhost:8000`

Features:
- Real-time sensor values with status badges
- Interactive charts showing trends
- Historical data table with pagination
- Live connection status indicator

### API Endpoints

**Get Current Data:**
```bash
GET /monitoring/data
```

**Get Historical Logs:**
```bash
GET /monitoring/logs?page=1
```

**Get Statistics:**
```bash
GET /monitoring/stats
```

**Export to CSV:**
```bash
GET /monitoring/export
```

**Get Alerts:**
```bash
GET /monitoring/alerts?status=unresolved
```

**Store Sensor Data (ESP32):**
```bash
POST /api/sensor/store
Content-Type: application/json

{
  "ph": 7.2,
  "tds": 150.5,
  "turbidity": 0.8,
  "timestamp": 1234
}
```

See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for complete API reference.

## ⚙️ Configuration

### Alert Thresholds
Edit `.env`:
```env
ALERT_PH_MIN=6.0
ALERT_PH_MAX=9.0
ALERT_TDS_WARNING=600
ALERT_TDS_CRITICAL=1000
ALERT_TURBIDITY_WARNING=5
ALERT_TURBIDITY_CRITICAL=10
```

### Display Settings
```env
MONITORING_CHART_POINTS=20
MONITORING_LOGS_PER_PAGE=10
MONITORING_REFRESH_INTERVAL=3000
MONITORING_LOGS_REFRESH_INTERVAL=5000
```

### Data Retention
```env
MONITORING_RETENTION_DAYS=30
```

## 🧹 Maintenance

### Cleanup Old Data
```bash
php artisan monitoring:cleanup --days=30
```

### Schedule Cleanup (Cron)
Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('monitoring:cleanup --days=30')
             ->daily();
}
```

## 📖 Documentation

- [API Documentation](API_DOCUMENTATION.md)
- [Logic Documentation](LOGIC_DOCUMENTATION.md)

## 🎨 Customization

### Change Theme Colors
Edit `resources/views/monitoring/index2.blade.php`:
```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Modify Alert Thresholds
Edit `app/Services/AlertService.php` or use `.env` configuration.

### Add New Sensors
1. Add migration for new column
2. Update `SensorReading` model
3. Modify controller to handle new data
4. Update frontend to display new sensor

## 🐛 Troubleshooting

### ESP32 Not Connecting to WiFi
- Check SSID and password
- Ensure 2.4GHz WiFi (ESP32 doesn't support 5GHz)
- Check signal strength

### Firebase Connection Error
- Verify Firebase URL in `.env`
- Check Firebase database rules
- Ensure internet connection

### Data Not Updating
- Check ESP32 serial monitor for errors
- Verify Firebase data structure
- Check browser console for JavaScript errors
- Clear cache and refresh

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `.env`
- Run `php artisan migrate`

## 🤝 Contributing

Contributions are welcome! Please:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

## 📝 License

This project is open-source and available under the MIT License.

## 🙏 Acknowledgments

- ESP32 Community
- Laravel Community
- Firebase Team
- Chart.js Team
- Tailwind CSS Team

## 🔮 Future Enhancements

- [ ] WebSocket for true real-time updates
- [ ] Email/SMS notifications for critical alerts
- [ ] Mobile app (React Native)
- [ ] Multi-device support
- [ ] Machine learning predictions
- [ ] Water quality recommendations
- [ ] Report generation (PDF)
- [ ] User authentication & roles
- [ ] API rate limiting
- [ ] Docker containerization

---

Made with ❤️ for clean water monitoring
