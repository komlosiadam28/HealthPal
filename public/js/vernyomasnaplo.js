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
    if (systolic >= 180 || diastolic >= 120) return { status: 'Hypertensive Crisis', color: '#e11d48' };
    if (systolic >= 140 || diastolic >= 90) return { status: 'Hypertension', color: '#ef4444' };
    if ((systolic >= 130 && systolic < 140) || (diastolic >= 80 && diastolic < 90)) return { status: 'Emelkedett', color: '#f97316' };
    if (systolic >= 90 && systolic < 130 && diastolic >= 60 && diastolic < 80) return { status: 'Normal', color: '#22c55e' };
    return { status: 'Low', color: '#3b82f6' };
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
                <button class="text-green-600 hover:text-green-900 mr-3" data-id="${reading.blood_pressure_measurement_id}">Modosítás</button>
                <form action='/vernyomasnaplo/deleteVernyomasAdat' method='POST'>
                    <input type="hidden" name="id" value="${reading.blood_pressure_measurement_id}">
                    <button type="submit" class="text-red-600 hover:text-red-900" data-id="${reading.blood_pressure_measurement_id}">Törlés</button>
                </form>
            </td>
        `;
        
        tableBody.appendChild(row);
    });
}

function displayStats(bpData) {
    if (bpData.length === 0) {
        document.getElementById('avgSystolic').textContent = '-';
        document.getElementById('avgDiastolic').textContent = '-';
        document.getElementById('bpStatus').textContent = 'No data';
        document.getElementById('lastChecked').textContent = 'Never';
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

async function initializeApp() {
    try {
        const bpData = await fetchBPData();
        
        if (bpData.length > 0) {
            initChart(bpData);
            populateTable(bpData);
            displayStats(bpData);
        } else {
            document.getElementById('readingsTableBody').innerHTML = 
                '<tr><td colspan="6" class="px-6 py-4 text-center">No blood pressure readings found</td></tr>';
        
            initChart([]);
            displayStats([]);
        }
    } catch (error) {
        console.error('Error initializing app:', error);
        document.getElementById('readingsTableBody').innerHTML = 
            '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Failed to load blood pressure data</td></tr>';
    }
}

window.onload = function() {
    initializeApp();
};