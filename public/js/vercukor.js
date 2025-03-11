const today = new Date();
const pastWeekData = [
    { date: new Date(today.getTime() - 6 * 24 * 60 * 60 * 1000), bloodSugar: 5.4, readingTime: 'fasting', mealInfo: '', insulinDose: 0, insulinType: 'none', activity: 'none', notes: '' },
    { date: new Date(today.getTime() - 5 * 24 * 60 * 60 * 1000), bloodSugar: 8.1, readingTime: 'afterBreakfast', mealInfo: 'Zabkása banánnal', insulinDose: 4, insulinType: 'rapid', activity: 'none', notes: '' },
    { date: new Date(today.getTime() - 4 * 24 * 60 * 60 * 1000), bloodSugar: 9.3, readingTime: 'afterLunch', mealInfo: 'Szendvics és chips', insulinDose: 6, insulinType: 'rapid', activity: 'none', notes: 'Munkahelyi stressz' },
    { date: new Date(today.getTime() - 3 * 24 * 60 * 60 * 1000), bloodSugar: 6.1, readingTime: 'beforeDinner', mealInfo: '', insulinDose: 0, insulinType: 'none', activity: 'moderate', notes: '30 perces séta' },
    { date: new Date(today.getTime() - 2 * 24 * 60 * 60 * 1000), bloodSugar: 7.1, readingTime: 'bedtime', mealInfo: 'Kis alma nassolás', insulinDose: 0, insulinType: 'none', activity: 'none', notes: '' },
    { date: new Date(today.getTime() - 1 * 24 * 60 * 60 * 1000), bloodSugar: 5.1, readingTime: 'fasting', mealInfo: '', insulinDose: 10, insulinType: 'long', activity: 'none', notes: '' },
    { date: today, bloodSugar: 7.3, readingTime: 'afterBreakfast', mealInfo: 'Pirítós tojással', insulinDose: 3, insulinType: 'rapid', activity: 'light', notes: 'Reggeli nyújtás' }
];

function getBSStatus(bloodSugar, readingTime) {
    const isFasting = ['fasting', 'beforeBreakfast'].includes(readingTime);
    const isPostMeal = ['afterBreakfast', 'afterLunch', 'afterDinner'].includes(readingTime);
    
    if (isFasting) {
        if (bloodSugar < 3.9) return { status: 'Alacsony', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 5.5) return { status: 'Normál', color: '#22c55e' };
        if (bloodSugar > 5.5 && bloodSugar <= 7.0) return { status: 'Prediabétesz', color: '#f97316' };
        return { status: 'Diabétesz', color: '#ef4444' };
    } else if (isPostMeal) {
        if (bloodSugar < 3.9) return { status: 'Alacsony', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 7.8) return { status: 'Normál', color: '#22c55e' };
        if (bloodSugar > 7.8 && bloodSugar <= 11.0) return { status: 'Emelkedett', color: '#f97316' };
        return { status: 'Magas', color: '#ef4444' };
    } else {
        if (bloodSugar < 3.9) return { status: 'Alacsony', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 7.8) return { status: 'Normál', color: '#22c55e' };
        if (bloodSugar > 7.8 && bloodSugar <= 10.0) return { status: 'Emelkedett', color: '#f97316' };
        return { status: 'Magas', color: '#ef4444' };
    }
}

function formatReadingTime(readingTime) {
    const formats = {
        'fasting': 'Éhgyomri',
        'beforeBreakfast': 'Reggeli Előtt',
        'afterBreakfast': 'Reggeli Után',
        'beforeLunch': 'Ebéd Előtt',
        'afterLunch': 'Ebéd Után',
        'beforeDinner': 'Vacsora Előtt',
        'afterDinner': 'Vacsora Után',
        'bedtime': 'Lefekvés Előtt',
        'night': 'Éjszaka',
        'other': 'Egyéb'
    };
    return formats[readingTime] || readingTime;
}

function initChart() {
    const ctx = document.getElementById('bsChart').getContext('2d');
    
    const labels = pastWeekData.map(data => {
        const date = new Date(data.date);
        return date.toLocaleDateString('hu-HU', { weekday: 'short', month: 'short', day: 'numeric' });
    });
    
    const bloodSugarData = pastWeekData.map(data => data.bloodSugar);
    const statusColors = pastWeekData.map(data => getBSStatus(data.bloodSugar, data.readingTime).color);

    window.bsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Vércukorszint',
                    data: bloodSugarData,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    pointBackgroundColor: statusColors,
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
                            const bloodSugar = bloodSugarData[index];
                            const readingTime = pastWeekData[index].readingTime;
                            const status = getBSStatus(bloodSugar, readingTime).status;
                            const readingTimeFormatted = formatReadingTime(readingTime);
                            return [`Állapot: ${status}`, `Idő: ${readingTimeFormatted}`];
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 2,
                    max: 15,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        stepSize: 2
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

function populateTable() {
    const tableBody = document.getElementById('readingsTableBody');
    tableBody.innerHTML = '';

    const sortedData = [...pastWeekData].sort((a, b) => b.date - a.date);

    sortedData.forEach(reading => {
        const row = document.createElement('tr');
        const status = getBSStatus(reading.bloodSugar, reading.readingTime);
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${reading.date.toLocaleDateString('hu-HU')}</div>
                <div class="text-sm text-gray-500">${reading.date.toLocaleTimeString('hu-HU', {hour: '2-digit', minute:'2-digit'})}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${reading.bloodSugar.toFixed(1)}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: ${status.color}20; color: ${status.color}">
                    ${status.status}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${formatReadingTime(reading.readingTime)}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${reading.insulinDose > 0 ? reading.insulinDose + 'e ' + getInsulinTypeTranslation(reading.insulinType) : 'Nincs'}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${getActivityTranslation(reading.activity)}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-green-600 hover:text-green-900 mr-3">Szerkesztés</button>
                <button class="text-red-600 hover:text-red-900">Törlés</button>
            </td>
        `;
        
        tableBody.appendChild(row);
    });
}

function getInsulinTypeTranslation(insulinType) {
    const translations = {
        'none': 'Nincs',
        'rapid': 'Gyors Hatású',
        'short': 'Rövid Hatású',
        'intermediate': 'Közepes Hatású',
        'long': 'Hosszú Hatású',
        'mixed': 'Kevert'
    };
    return translations[insulinType] || insulinType;
}

function getActivityTranslation(activity) {
    const translations = {
        'none': 'Nincs',
        'light': 'Enyhe',
        'moderate': 'Közepes',
        'intense': 'Intenzív'
    };
    return translations[activity] || activity;
}

function displayStats() {
    const bloodSugarValues = pastWeekData.map(reading => reading.bloodSugar);
    
    const avgBloodSugar = (bloodSugarValues.reduce((a, b) => a + b, 0) / bloodSugarValues.length).toFixed(1);
    document.getElementById('avgBloodSugar').textContent = avgBloodSugar + ' mmol/L';
    
    const estimatedA1C = (2.59 + (avgBloodSugar * 1.59)).toFixed(1);
    document.getElementById('estimatedA1C').textContent = estimatedA1C + '%';
    
    let overallStatus;
    if (estimatedA1C < 5.7) {
        overallStatus = { status: 'Normál', color: '#22c55e' };
    } else if (estimatedA1C >= 5.7 && estimatedA1C <= 6.4) {
        overallStatus = { status: 'Prediabétesz', color: '#f97316' };
    } else {
        overallStatus = { status: 'Diabétesz', color: '#ef4444' };
    }
    
    document.getElementById('bsStatus').textContent = overallStatus.status;
    document.getElementById('bsStatus').style.color = overallStatus.color;
    
    const lastDate = new Date(Math.max(...pastWeekData.map(reading => reading.date.getTime())));
    document.getElementById('lastChecked').textContent = lastDate.toLocaleDateString('hu-HU') + ' ' + 
        lastDate.toLocaleTimeString('hu-HU', {hour: '2-digit', minute:'2-digit'});
}

document.getElementById('bsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const bloodSugar = parseFloat(document.getElementById('bloodSugar').value);
    const readingTime = document.getElementById('readingTime').value;
    const mealInfo = document.getElementById('mealInfo').value;
    const insulinDose = parseInt(document.getElementById('insulinDose').value) || 0;
    const insulinType = document.getElementById('insulinType').value;
    const activity = document.getElementById('activity').value;
    const notes = document.getElementById('notes').value;
    
    const newReading = {
        date: new Date(),
        bloodSugar,
        readingTime,
        mealInfo,
        insulinDose,
        insulinType,
        activity,
        notes
    };
    
    pastWeekData.push(newReading);
    
    if (pastWeekData.length > 7) {
        pastWeekData.shift();
    }
    
    if (window.bsChart) {
        window.bsChart.destroy();
    }
    initChart();
    populateTable();
    displayStats();
    
    this.reset();
    
    alert('Mérés sikeresen elmentve!');
});

window.onload = function() {
    initChart();
    populateTable();
    displayStats();
};
