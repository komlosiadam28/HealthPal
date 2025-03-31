const SYSTOLIC_MIN = 60;
const SYSTOLIC_MAX = 250;
const DIASTOLIC_MIN = 40;
const DIASTOLIC_MAX = 150;

async function fetchBPData() {
    try {
        const response = await fetch('/vernyomasnaplo/getVernyomasAdatok');
        const result = await response.json();
        
        if (result.success && Array.isArray(result.data)) {
            return result.data.map(item => ({
                blood_pressure_measurement_id: item.blood_pressure_measurement_id,
                date: new Date(item.date),
                systolic: item.systolic,
                diastolic: item.diastolic,
                pulse: item.pulse,
                symptoms: item.symptoms || '',
                notes: item.notes || ''
            }));
        } else {
            console.error('API returned unexpected format:', result);
            return [];
        }
    } catch (error) {
        console.error('Failed to fetch blood pressure data:', error);
        return [];
    }
}

function getBPStatus(systolic, diastolic) {
    if (systolic >= 180 || diastolic >= 120) return { status: 'Hipertóniás válság', color: '#e11d48' };
    if (systolic >= 140 || diastolic >= 90) return { status: 'Magas vérnyomás', color: '#ef4444' };
    if ((systolic >= 130 && systolic < 140) || (diastolic >= 80 && diastolic < 90)) return { status: 'Emelkedett vérnyomás', color: '#f97316' };
    if (systolic >= 90 && systolic < 130 && diastolic >= 60 && diastolic < 80) return { status: 'Normális vérnyomális', color: '#22c55e' };
    return { status: 'Alacsony vérnyomás', color: '#3b82f6' };
}

function initChart(bpData) {
    const ctx = document.getElementById('bpChart').getContext('2d');
    
    const labels = bpData.map(data => {
        const date = new Date(data.date);
        return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    });
    
    const systolicData = bpData.map(data => data.systolic);
    const diastolicData = bpData.map(data => data.diastolic);
    const statusColors = bpData.map(data => getBPStatus(data.systolic, data.diastolic).color);

    window.bpChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Szisztolés',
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
                    label: 'Diasztolés',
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
                            const pulse = bpData[index].pulse;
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

function populateTable(bpData) {
    const tableBody = document.getElementById('readingsTableBody');
    tableBody.innerHTML = '';

    const sortedData = [...bpData].sort((a, b) => b.date - a.date);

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
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-green-600 hover:text-green-900 mr-3 edit-bp-btn" data-id="${reading.blood_pressure_measurement_id}">Módosítás</button>
                <form action='/vernyomasnaplo/deleteVernyomasAdat' method='POST' class="inline">
                    <input type="hidden" name="id" value="${reading.blood_pressure_measurement_id}">
                    <button type="submit" class="text-red-600 hover:text-red-900">Törlés</button>
                </form>
            </td>
        `;
        
        tableBody.appendChild(row);
    });
    document.querySelectorAll('.edit-bp-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.getAttribute('data-id'));
            const reading = bpData.find(item => item.blood_pressure_measurement_id === id);
            if (reading) {
                showEditModal(reading);
            }
        });
    });
}

function displayStats(bpData) {
    if (bpData.length === 0) {
        document.getElementById('avgSystolic').textContent = '-';
        document.getElementById('avgDiastolic').textContent = '-';
        document.getElementById('bpStatus').textContent = 'Nincs adat';
        document.getElementById('bpStatus').style.color = '#6b7280';
        document.getElementById('lastChecked').textContent = 'Nem volt';
        return;
    }
    
    const systolicValues = bpData.map(reading => reading.systolic);
    const diastolicValues = bpData.map(reading => reading.diastolic);
    
    const avgSystolic = Math.round(systolicValues.reduce((a, b) => a + b, 0) / systolicValues.length);
    const avgDiastolic = Math.round(diastolicValues.reduce((a, b) => a + b, 0) / diastolicValues.length);
    
    document.getElementById('avgSystolic').textContent = avgSystolic;
    document.getElementById('avgDiastolic').textContent = avgDiastolic;
    
    const overallStatus = getBPStatus(avgSystolic, avgDiastolic);
    document.getElementById('bpStatus').textContent = overallStatus.status;
    document.getElementById('bpStatus').style.color = overallStatus.color;
    
    const lastDate = new Date(Math.max(...bpData.map(reading => reading.date.getTime())));
    document.getElementById('lastChecked').textContent = lastDate.toLocaleDateString() + ' ' + 
        lastDate.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
}

function showEditModal(reading) {
    const modalHtml = `
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl w-96 max-w-full">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Vérnyomásmérés Szerkesztése</h2>
            <form id="editBPForm" action="/vernyomasnaplo/vernyomasModositas" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="${reading.blood_pressure_measurement_id}">
                
                <div>
                    <label for="editSystolic" class="block text-sm font-medium text-gray-700 mb-1">Szisztolés (mmHg)</label>
                    <input type="number" name="systolic" id="editSystolic" min="${SYSTOLIC_MIN}" max="${SYSTOLIC_MAX}" value="${reading.systolic}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                
                <div>
                    <label for="editDiastolic" class="block text-sm font-medium text-gray-700 mb-1">Diasztolés (mmHg)</label>
                    <input type="number" name="diastolic" id="editDiastolic" min="${DIASTOLIC_MIN}" max="${DIASTOLIC_MAX}" value="${reading.diastolic}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                
                <div>
                    <label for="editPulse" class="block text-sm font-medium text-gray-700 mb-1">Pulzus (bpm)</label>
                    <input type="number" name="pulse" id="editPulse" min="40" max="220" value="${reading.pulse}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                
                <div>
                    <label for="editSymptoms" class="block text-sm font-medium text-gray-700 mb-1">Tünetek</label>
                    <textarea name="symptoms" id="editSymptoms" rows="2" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">${reading.symptoms || ''}</textarea>
                </div>
                
                <div>
                    <label for="editNotes" class="block text-sm font-medium text-gray-700 mb-1">Megjegyzések</label>
                    <textarea name="notes" id="editNotes" rows="2" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">${reading.notes || ''}</textarea>
                </div>
                
                <div class="flex justify-between space-x-4">
                    <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg transition duration-300">
                        Mentés
                    </button>
                    <button type="button" id="cancelEditModal" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded-lg transition duration-300">
                        Mégse
                    </button>
                </div>
            </form>
        </div>
    </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    document.getElementById('cancelEditModal').addEventListener('click', () => {
        document.getElementById('editModal').remove();
    });
}

async function initializeApp() {
    try {
        const bpData = await fetchBPData();
        
        if (bpData.length > 0) {
            initChart(bpData);
            populateTable(bpData);
            displayStats(bpData);
        } else {
            document.getElementById('readingsTableBody').innerHTML = 
                '<tr><td colspan="6" class="px-6 py-4 text-center">Nem találhatók vérnyomásmérési adatok</td></tr>';
        
            initChart([]);
            displayStats([]);
        }
    } catch (error) {
        console.error('Hiba az alkalmazás inicializálásakor:', error);
        document.getElementById('readingsTableBody').innerHTML = 
            '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Nem sikerült betölteni a vérnyomásmérési adatokat</td></tr>';
    }
}

window.onload = function() {
    initializeApp();
};