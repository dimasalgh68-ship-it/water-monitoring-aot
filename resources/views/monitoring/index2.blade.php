<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Water Quality Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * { font-family: 'Inter', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .pulse-dot {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .status-badge {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .metric-value {
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
        }
    </style>
</head>
<body>

<div class="max-w-7xl mx-auto px-4 py-8">
    
    <!-- Header Section -->
    <div class="glass rounded-3xl p-8 mb-8 card-hover">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-4xl font-bold gradient-text mb-2">Water Quality Monitoring</h1>
                <p class="text-slate-600 flex items-center gap-2">
                    <i data-lucide="droplets" class="w-4 h-4"></i>
                    Real-time IoT Sensor Dashboard
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="status-badge glass px-4 py-2 rounded-full flex items-center gap-2">
                    <span class="pulse-dot w-2 h-2 bg-green-500 rounded-full"></span>
                    <span id="sync-status" class="text-sm font-medium text-green-600">Live</span>
                </div>
                <div class="glass px-4 py-2 rounded-full">
                    <span id="last-update" class="text-xs text-slate-600">--</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- pH Card -->
        <div class="glass p-6 rounded-3xl shadow-lg card-hover relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 rounded-2xl shadow-lg">
                        <i data-lucide="droplet" class="w-6 h-6 text-white"></i>
                    </div>
                    <span id="ph-status" class="text-xs font-semibold px-3 py-1 rounded-full bg-purple-100 text-purple-700">Normal</span>
                </div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">pH Level</p>
                <h3 class="text-5xl font-bold text-purple-600 metric-value mb-2" id="ph-val">--</h3>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <i data-lucide="info" class="w-3 h-3"></i>
                    <span>Range: 0-14</span>
                </div>
            </div>
        </div>

        <!-- TDS Card -->
        <div class="glass p-6 rounded-3xl shadow-lg card-hover relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-2xl shadow-lg">
                        <i data-lucide="waves" class="w-6 h-6 text-white"></i>
                    </div>
                    <span id="tds-status" class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-100 text-blue-700">Normal</span>
                </div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">TDS Level</p>
                <h3 class="text-5xl font-bold text-blue-600 metric-value mb-2" id="tds-val">--</h3>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <i data-lucide="info" class="w-3 h-3"></i>
                    <span>Unit: PPM</span>
                </div>
            </div>
        </div>

        <!-- Turbidity Card -->
        <div class="glass p-6 rounded-3xl shadow-lg card-hover relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-400/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-3 rounded-2xl shadow-lg">
                        <i data-lucide="eye" class="w-6 h-6 text-white"></i>
                    </div>
                    <span id="turb-status" class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-100 text-amber-700">Normal</span>
                </div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Turbidity</p>
                <h3 class="text-5xl font-bold text-amber-600 metric-value mb-2" id="turb-val">--</h3>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <i data-lucide="info" class="w-3 h-3"></i>
                    <span>Unit: NTU</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="glass p-8 rounded-3xl shadow-xl mb-8 card-hover">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-slate-800 flex items-center gap-3">
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-2 rounded-xl">
                    <i data-lucide="activity" class="w-5 h-5 text-white"></i>
                </div>
                Real-time Sensor Data
            </h2>
            <div class="flex gap-2">
                <button class="glass px-4 py-2 rounded-xl text-xs font-medium hover:bg-white/50 transition">
                    <i data-lucide="download" class="w-4 h-4 inline"></i>
                </button>
                <button class="glass px-4 py-2 rounded-xl text-xs font-medium hover:bg-white/50 transition">
                    <i data-lucide="refresh-cw" class="w-4 h-4 inline"></i>
                </button>
            </div>
        </div>
        <div class="h-[400px]">
            <canvas id="waterChart"></canvas>
        </div>
    </div>

    <!-- Historical Logs -->
    <div class="glass rounded-3xl shadow-xl overflow-hidden card-hover">
        <div class="p-6 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-3">
                    <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-2 rounded-xl">
                        <i data-lucide="database" class="w-5 h-5 text-white"></i>
                    </div>
                    Historical Data Logs
                </h2>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Auto-refresh every 5s</span>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gradient-to-r from-slate-100 to-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                Timestamp
                            </div>
                        </th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i data-lucide="droplet" class="w-4 h-4 text-purple-500"></i>
                                pH
                            </div>
                        </th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i data-lucide="waves" class="w-4 h-4 text-blue-500"></i>
                                TDS
                            </div>
                        </th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i data-lucide="eye" class="w-4 h-4 text-amber-500"></i>
                                Turbidity
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="logsTable" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div id="pagination" class="p-6 bg-gradient-to-r from-slate-50 to-white flex justify-center gap-2"></div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center">
        <p class="text-white/80 text-sm">
            <i data-lucide="shield-check" class="w-4 h-4 inline"></i>
            Powered by ESP32 & Firebase • Real-time IoT Monitoring System
        </p>
    </div>
</div>

<script>
let chart;
let currentPage = 1;
lucide.createIcons();

function getStatusBadge(type, value) {
    if (type === 'ph') {
        if (value >= 6.5 && value <= 8.5) return { text: 'Excellent', class: 'bg-green-100 text-green-700' };
        if (value >= 6 && value <= 9) return { text: 'Good', class: 'bg-blue-100 text-blue-700' };
        return { text: 'Warning', class: 'bg-red-100 text-red-700' };
    }
    if (type === 'tds') {
        if (value < 300) return { text: 'Excellent', class: 'bg-green-100 text-green-700' };
        if (value < 600) return { text: 'Good', class: 'bg-blue-100 text-blue-700' };
        return { text: 'Warning', class: 'bg-red-100 text-red-700' };
    }
    if (type === 'turb') {
        if (value < 1) return { text: 'Clear', class: 'bg-green-100 text-green-700' };
        if (value < 5) return { text: 'Good', class: 'bg-blue-100 text-blue-700' };
        return { text: 'Cloudy', class: 'bg-amber-100 text-amber-700' };
    }
}

function updateLastUpdate() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('id-ID');
    document.getElementById('last-update').innerText = `Updated: ${timeStr}`;
}

function initChart(labels, ph, turb, tds) {
    const ctx = document.getElementById('waterChart').getContext('2d');
    
    const gradient1 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient1.addColorStop(0, 'rgba(168, 85, 247, 0.2)');
    gradient1.addColorStop(1, 'rgba(168, 85, 247, 0)');
    
    const gradient2 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient2.addColorStop(0, 'rgba(245, 158, 11, 0.2)');
    gradient2.addColorStop(1, 'rgba(245, 158, 11, 0)');
    
    const gradient3 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient3.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
    gradient3.addColorStop(1, 'rgba(59, 130, 246, 0)');
    
    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'pH Level',
                    data: ph,
                    borderColor: '#a855f7',
                    backgroundColor: gradient1,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#a855f7',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                {
                    label: 'Turbidity (NTU)',
                    data: turb,
                    borderColor: '#f59e0b',
                    backgroundColor: gradient2,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                {
                    label: 'TDS (PPM)',
                    data: tds,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient3,
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
}

async function refreshData() {
    try {
        const res = await fetch('/monitoring/data');
        const data = await res.json();

        if (data.current) {
            // Update pH
            const phVal = parseFloat(data.current.ph);
            document.getElementById('ph-val').innerText = phVal.toFixed(2);
            const phStatus = getStatusBadge('ph', phVal);
            const phBadge = document.getElementById('ph-status');
            phBadge.innerText = phStatus.text;
            phBadge.className = `text-xs font-semibold px-3 py-1 rounded-full ${phStatus.class}`;

            // Update TDS
            const tdsVal = parseFloat(data.current.tds);
            document.getElementById('tds-val').innerText = tdsVal.toFixed(1);
            const tdsStatus = getStatusBadge('tds', tdsVal);
            const tdsBadge = document.getElementById('tds-status');
            tdsBadge.innerText = tdsStatus.text;
            tdsBadge.className = `text-xs font-semibold px-3 py-1 rounded-full ${tdsStatus.class}`;

            // Update Turbidity
            const turbVal = parseFloat(data.current.turbidity);
            document.getElementById('turb-val').innerText = turbVal.toFixed(2);
            const turbStatus = getStatusBadge('turb', turbVal);
            const turbBadge = document.getElementById('turb-status');
            turbBadge.innerText = turbStatus.text;
            turbBadge.className = `text-xs font-semibold px-3 py-1 rounded-full ${turbStatus.class}`;

            updateLastUpdate();
        }

        // Update Chart
        if (!chart) {
            initChart(data.labels, data.ph, data.turbidity, data.tds);
        } else {
            chart.data.labels = data.labels;
            chart.data.datasets[0].data = data.ph;
            chart.data.datasets[1].data = data.turbidity;
            chart.data.datasets[2].data = data.tds;
            chart.update('none');
        }
    } catch (e) {
        console.error('Error fetching data:', e);
        document.getElementById('sync-status').innerText = 'Offline';
        document.getElementById('sync-status').className = 'text-sm font-medium text-red-600';
    }
}

async function loadLogs(page = currentPage) {
    currentPage = page;
    const res = await fetch(`/monitoring/logs?page=${page}`);
    const result = await res.json();

    let html = '';
    result.data.forEach((log, index) => {
        const phStatus = getStatusBadge('ph', log.ph);
        const tdsStatus = getStatusBadge('tds', log.tds);
        const turbStatus = getStatusBadge('turb', log.turbidity);
        
        html += `
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <span class="text-sm text-slate-600 font-medium">${log.timestamp}s</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-purple-600">${log.ph.toFixed(2)}</span>
                        <span class="text-xs px-2 py-1 rounded-full ${phStatus.class}">${phStatus.text}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-blue-600">${log.tds.toFixed(1)}</span>
                        <span class="text-xs px-2 py-1 rounded-full ${tdsStatus.class}">${tdsStatus.text}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-amber-600">${log.turbidity.toFixed(2)}</span>
                        <span class="text-xs px-2 py-1 rounded-full ${turbStatus.class}">${turbStatus.text}</span>
                    </div>
                </td>
            </tr>`;
    });
    
    document.getElementById('logsTable').innerHTML = html || '<tr><td colspan="4" class="text-center py-8 text-slate-400">No data available</td></tr>';

    // Pagination
    const totalPages = Math.ceil(result.total / 5);
    let pgHtml = '';
    
    if (currentPage > 1) {
        pgHtml += `<button onclick="loadLogs(${currentPage - 1})" class="px-4 py-2 rounded-xl glass hover:bg-white/50 transition font-medium text-sm">
            <i data-lucide="chevron-left" class="w-4 h-4"></i>
        </button>`;
    }
    
    for (let i = 1; i <= Math.min(totalPages, 5); i++) {
        const active = i === currentPage ? 'bg-gradient-to-r from-purple-500 to-indigo-600 text-white shadow-lg' : 'glass hover:bg-white/50';
        pgHtml += `<button onclick="loadLogs(${i})" class="px-4 py-2 rounded-xl ${active} transition font-medium text-sm">${i}</button>`;
    }
    
    if (currentPage < totalPages) {
        pgHtml += `<button onclick="loadLogs(${currentPage + 1})" class="px-4 py-2 rounded-xl glass hover:bg-white/50 transition font-medium text-sm">
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
        </button>`;
    }
    
    document.getElementById('pagination').innerHTML = pgHtml;
    lucide.createIcons();
}

// Initialize
refreshData();
loadLogs();
setInterval(refreshData, 3000);
setInterval(() => { if(currentPage === 1) loadLogs(1); }, 5000);
</script>
</body>
</html>