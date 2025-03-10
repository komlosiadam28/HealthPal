<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthPal - Blood Pressure Tracker</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #22c55e;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #16a34a;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        
        <header class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                        <img src="public/images/gombfulop.webp" class=" h-10 mr-2" alt="HealthPal logo">
                        HealthPal
                    </h1>
                    <p class="text-gray-600">Blood Pressure Monitoring Dashboard</p>
                </div>
                <div class="flex items-center">
                    <div class="mr-4 bg-green-100 px-4 py-2 rounded-lg">
                        <p class="text-sm text-green-800">Last checked: <span id="lastChecked">N/A</span></p>
                    </div>
                    <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Export Data
                    </button>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Chart Section -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Weekly Blood Pressure</h2>
                    <div class="flex space-x-2">
                        <button class="text-green-600 hover:text-green-800 bg-green-100 hover:bg-green-200 px-3 py-1 rounded-md text-sm transition duration-300">
                            Week
                        </button>
                        <button class="text-gray-600 hover:text-green-800 hover:bg-green-100 px-3 py-1 rounded-md text-sm transition duration-300">
                            Month
                        </button>
                        <button class="text-gray-600 hover:text-green-800 hover:bg-green-100 px-3 py-1 rounded-md text-sm transition duration-300">
                            Year
                        </button>
                    </div>
                </div>
                <div class="relative h-64 md:h-80">
                    <canvas id="bpChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Average Systolic</p>
                        <p class="text-xl font-semibold text-gray-800" id="avgSystolic">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Average Diastolic</p>
                        <p class="text-xl font-semibold text-gray-800" id="avgDiastolic">-</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">BP Status</p>
                        <p class="text-xl font-semibold text-green-600" id="bpStatus">Normal</p>
                    </div>
                </div>
            </div>

            <!-- Input Form Section -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Record New Reading</h2>
                <form id="bpForm" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="systolic" class="block text-sm font-medium text-gray-700 mb-1">Systolic (mmHg)</label>
                            <input type="number" id="systolic" name="systolic" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="120" required>
                        </div>
                        <div>
                            <label for="diastolic" class="block text-sm font-medium text-gray-700 mb-1">Diastolic (mmHg)</label>
                            <input type="number" id="diastolic" name="diastolic" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="80" required>
                        </div>
                    </div>

                    <div>
                        <label for="pulse" class="block text-sm font-medium text-gray-700 mb-1">Pulse (bpm)</label>
                        <input type="number" id="pulse" name="pulse" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="72">
                    </div>

                    <div>
                        <label for="mentalState" class="block text-sm font-medium text-gray-700 mb-1">Mental State</label>
                        <select id="mentalState" name="mentalState" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="calm">Calm</option>
                            <option value="relaxed">Relaxed</option>
                            <option value="stressed">Stressed</option>
                            <option value="anxious">Anxious</option>
                            <option value="depressed">Depressed</option>
                            <option value="excited">Excited</option>
                        </select>
                    </div>

                    <div>
                        <label for="symptoms" class="block text-sm font-medium text-gray-700 mb-1">Symptoms</label>
                        <textarea id="symptoms" name="symptoms" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="Headache, dizziness, etc."></textarea>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent custom-scrollbar" placeholder="After exercise, medication, etc."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 rounded-lg transition duration-300">
                        Save Reading
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Readings Section -->
        <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Recent Readings</h2>
                <button class="text-green-600 hover:text-green-800 text-sm font-medium">View All</button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Systolic</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diastolic</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pulse</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mental State</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="readingsTableBody">
                        <!-- Table rows will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Sample data for the past week
        const today = new Date();
        const pastWeekData = [
            { date: new Date(today.getTime() - 6 * 24 * 60 * 60 * 1000), systolic: 118, diastolic: 75, pulse: 68, mentalState: 'calm', symptoms: '', notes: '' },
            { date: new Date(today.getTime() - 5 * 24 * 60 * 60 * 1000), systolic: 122, diastolic: 78, pulse: 70, mentalState: 'relaxed', symptoms: '', notes: '' },
            { date: new Date(today.getTime() - 4 * 24 * 60 * 60 * 1000), systolic: 145, diastolic: 92, pulse: 75, mentalState: 'stressed', symptoms: 'Slight headache', notes: 'After work meeting' },
            { date: new Date(today.getTime() - 3 * 24 * 60 * 60 * 1000), systolic: 130, diastolic: 85, pulse: 72, mentalState: 'anxious', symptoms: '', notes: '' },
            { date: new Date(today.getTime() - 2 * 24 * 60 * 60 * 1000), systolic: 125, diastolic: 82, pulse: 69, mentalState: 'calm', symptoms: '', notes: 'After medication' },
            { date: new Date(today.getTime() - 1 * 24 * 60 * 60 * 1000), systolic: 135, diastolic: 88, pulse: 73, mentalState: 'relaxed', symptoms: '', notes: '' },
            { date: today, systolic: 128, diastolic: 84, pulse: 71, mentalState: 'calm', symptoms: '', notes: 'Morning reading' }
        ];

        // Function to determine blood pressure status
        function getBPStatus(systolic, diastolic) {
            if (systolic >= 180 || diastolic >= 120) return { status: 'Hypertensive Crisis', color: '#e11d48' };
            if (systolic >= 140 || diastolic >= 90) return { status: 'Hypertension', color: '#ef4444' };
            if ((systolic >= 130 && systolic < 140) || (diastolic >= 80 && diastolic < 90)) return { status: 'Elevated', color: '#f97316' };
            if (systolic >= 90 && systolic < 130 && diastolic >= 60 && diastolic < 80) return { status: 'Normal', color: '#22c55e' };
            return { status: 'Low', color: '#3b82f6' };
        }

        // Initialize the chart
        function initChart() {
            const ctx = document.getElementById('bpChart').getContext('2d');
            
            const labels = pastWeekData.map(data => {
                const date = new Date(data.date);
                return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
            });
            
            const systolicData = pastWeekData.map(data => data.systolic);
            const diastolicData = pastWeekData.map(data => data.diastolic);
            const statusColors = pastWeekData.map(data => getBPStatus(data.systolic, data.diastolic).color);

            window.bpChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Systolic',
                            data: systolicData,
                            borderColor: '#22c55e',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            pointBackgroundColor: statusColors,
                            pointBorderColor: '#ffffff',
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            fill: false,
                            tension: 0.4
                        },
                        {
                            label: 'Diastolic',
                            data: diastolicData,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            pointBackgroundColor: '#10b981',
                            pointBorderColor: '#ffffff',
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            fill: false,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                afterLabel: function(context) {
                                    const index = context.dataIndex;
                                    const systolic = systolicData[index];
                                    const diastolic = diastolicData[index];
                                    const status = getBPStatus(systolic, diastolic).status;
                                    const pulse = pastWeekData[index].pulse;
                                    return [`Status: ${status}`, `Pulse: ${pulse} bpm`];
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 40,
                            max: 200,
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 20
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    elements: {
                        line: {
                            borderWidth: 3
                        }
                    }
                }
            });
        }

        // Populate the table with readings
        function populateTable() {
            const tableBody = document.getElementById('readingsTableBody');
            tableBody.innerHTML = '';

            // Sort data by date (newest first)
            const sortedData = [...pastWeekData].sort((a, b) => b.date - a.date);

            sortedData.forEach(reading => {
                const row = document.createElement('tr');
                const status = getBPStatus(reading.systolic, reading.diastolic);
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${reading.date.toLocaleDateString()}</div>
                        <div class="text-sm text-gray-500">${reading.date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${reading.systolic}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${reading.diastolic}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${reading.pulse}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: ${status.color}20; color: ${status.color}">
                            ${status.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${reading.mentalState.charAt(0).toUpperCase() + reading.mentalState.slice(1)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-green-600 hover:text-green-900 mr-3">Edit</button>
                        <button class="text-red-600 hover:text-red-900">Delete</button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }

        // Calculate and display statistics
        function displayStats() {
            const systolicValues = pastWeekData.map(reading => reading.systolic);
            const diastolicValues = pastWeekData.map(reading => reading.diastolic);
            
            const avgSystolic = Math.round(systolicValues.reduce((a, b) => a + b, 0) / systolicValues.length);
            const avgDiastolic = Math.round(diastolicValues.reduce((a, b) => a + b, 0) / diastolicValues.length);
            
            document.getElementById('avgSystolic').textContent = avgSystolic;
            document.getElementById('avgDiastolic').textContent = avgDiastolic;
            
            const overallStatus = getBPStatus(avgSystolic, avgDiastolic);
            document.getElementById('bpStatus').textContent = overallStatus.status;
            document.getElementById('bpStatus').style.color = overallStatus.color;
            
            // Last checked date
            const lastDate = new Date(Math.max(...pastWeekData.map(reading => reading.date.getTime())));
            document.getElementById('lastChecked').textContent = lastDate.toLocaleDateString() + ' ' + 
                lastDate.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        }

        // Handle form submission
        document.getElementById('bpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const systolic = parseInt(document.getElementById('systolic').value);
            const diastolic = parseInt(document.getElementById('diastolic').value);
            const pulse = parseInt(document.getElementById('pulse').value) || 0;
            const mentalState = document.getElementById('mentalState').value;
            const symptoms = document.getElementById('symptoms').value;
            const notes = document.getElementById('notes').value;
            
            // Add new reading
            const newReading = {
                date: new Date(),
                systolic,
                diastolic,
                pulse,
                mentalState,
                symptoms,
                notes
            };
            
            pastWeekData.push(newReading);
            
            // If we have more than 7 days of data, remove the oldest
            if (pastWeekData.length > 7) {
                pastWeekData.shift();
            }
            
            // Update UI
            if (window.bpChart) {
                window.bpChart.destroy();
            }
            initChart();
            populateTable();
            displayStats();
            
            // Reset form
            this.reset();
            
            // Show success message
            alert('Reading saved successfully!');
        });

        // Initialize the app
        window.onload = function() {
            initChart();
            populateTable();
            displayStats();
        };
    </script>
</body>
</html>