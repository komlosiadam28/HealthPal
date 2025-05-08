let pastWeekData = [];


function getBSStatus(bloodSugar, readingTime) {
    const isFasting = ['éhgyomri', 'reggeli előtti'].includes(readingTime);
    const isPostMeal = ['reggeli utáni', 'ebéd utáni', 'vacsora utáni'].includes(readingTime);

    if (isFasting) {
        if (bloodSugar < 3.9) return { status: 'Alacsony vércukor', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 5.5) return { status: 'Normál vércukor', color: '#22c55e' };
        if (bloodSugar > 5.5 && bloodSugar <= 7.0) return { status: 'Prediabétesz', color: '#f97316' };
        return { status: 'Diabétesz', color: '#ef4444' };
    } else if (isPostMeal) {
        if (bloodSugar < 3.9) return { status: 'Alacsony vércukor', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 7.8) return { status: 'Normál vércukor', color: '#22c55e' };
        if (bloodSugar > 7.8 && bloodSugar <= 11.0) return { status: 'Emelkedett vércukor', color: '#f97316' };
        return { status: 'Magas vércukor', color: '#ef4444' };
    } else {
        if (bloodSugar < 3.9) return { status: 'Alacsony vércukor', color: '#3b82f6' };
        if (bloodSugar >= 3.9 && bloodSugar <= 7.8) return { status: 'Normál vércukor', color: '#22c55e' };
        if (bloodSugar > 7.8 && bloodSugar <= 10.0) return { status: 'Emelkedett vércukor', color: '#f97316' };
        return { status: 'Magas vércukor', color: '#ef4444' };
    }
}


async function fetchBloodSugarData() {
    try {
        const response = await fetch('/vercukor/getVercukorAdatok');
        const result = await response.json();

        if (result.success) {

            pastWeekData = result.data.map(item => ({
                id: item.id,
                date: new Date(item.date),
                bloodSugar: parseFloat(item.value),
                readingTime: getReadingTimeFromTypeId(item.type_id),
                mealInfo: item.meal_info || '',
                notes: item.notes || ''
            })).sort((a, b) => a.date - b.date);

            return pastWeekData;
        } else {
            console.error('Sikertelen adatlekérés');
            return [];
        }
    } catch (error) {
        console.error('Hiba az adatok lekérésekor:', error);
        return [];
    }
}


function getReadingTimeFromTypeId(typeId) {
    const typeMapping = {
        1: 'éhgyomri',
        2: 'reggeli előtti',
        3: 'reggeli utáni',
        4: 'ebéd előtti',
        5: 'ebéd utáni',
        6: 'vacsora előtti',
        7: 'vacsora utáni',
        8: 'lefekvés előtti',
        9: 'éjszakai'
    };
    return typeMapping[typeId] || 'egyéb';
}


function initChart(data) {
    const ctx = document.getElementById('bsChart').getContext('2d');

    if (!data || data.length === 0) {
        console.error('Nincs grafikon adat');
        if (window.bloodSugarChart) {
            window.bloodSugarChart.destroy();
        }
        
        window.bloodSugarChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Vércukorszint',
                    data: [],
                    borderColor: 'green',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    pointBackgroundColor: [],
                    pointRadius: 6,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 3,
                        max: 12
                    }
                }
            }
        });
        return;
    }

    if (window.bloodSugarChart) {
        window.bloodSugarChart.destroy();
    }

    const labels = data.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('hu-HU', {
            weekday: 'short',
            month: 'short',
            day: 'numeric'
        });
    });

    const bloodSugarValues = data.map(item => item.bloodSugar);
    const statusColors = data.map(item => getBSStatus(item.bloodSugar, item.readingTime).color);

    window.bloodSugarChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Vércukorszint',
                data: bloodSugarValues,
                borderColor: 'green',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                pointBackgroundColor: statusColors,
                pointRadius: 6,
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    min: Math.min(...bloodSugarValues) - 1,
                    max: Math.max(...bloodSugarValues) + 1
                }
            }
        }
    });
}


function updateStats(data) {
    if (!data || data.length === 0) {
        document.getElementById('avgBloodSugar').textContent = '-';
        document.getElementById('estimatedA1C').textContent = '-';
        document.getElementById('bsStatus').textContent = 'Nincs adat';
        document.getElementById('bsStatus').style.color = '#6b7280';
        document.getElementById('lastChecked').textContent = 'Nem volt';
        return;
    }
    
    const bloodSugarValues = data.map(item => item.bloodSugar);
    const avgBloodSugar = (bloodSugarValues.reduce((a, b) => a + b, 0) / bloodSugarValues.length).toFixed(1);
    
    document.getElementById('avgBloodSugar').textContent = `${avgBloodSugar} mmol/L`;
    
    const estimatedA1C = (2.59 + (avgBloodSugar * 1.59)).toFixed(1);
    document.getElementById('estimatedA1C').textContent = `${estimatedA1C}%`;
    
    const lastReading = data[data.length - 1];
    const status = getBSStatus(lastReading.bloodSugar, lastReading.readingTime);
    
    document.getElementById('bsStatus').textContent = status.status;
    document.getElementById('bsStatus').style.color = status.color;
    
    document.getElementById('lastChecked').textContent = lastReading.date.toLocaleString('hu-HU');
}


function populateTable(data) {
    const tableBody = document.getElementById('readingsTableBody');
    tableBody.innerHTML = '';
    
    if (!data || data.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center">Nem találhatók vércukormérési adatok</td></tr>';
        return;
    }

    data.reverse().forEach(item => {
        const row = document.createElement('tr');
        const status = getBSStatus(item.bloodSugar, item.readingTime);

        row.innerHTML = `
            <td class="px-6 py-4">${item.date.toLocaleString('hu-HU')}</td>
            <td class="px-6 py-4">${item.bloodSugar.toFixed(1)} mmol/L</td>
            <td class="px-6 py-4">
                <span style="background-color: ${status.color}20; color: ${status.color}" class="px-2 py-1 rounded">
                    ${status.status}
                </span>
            </td>
            <td class="px-6 py-4">${item.readingTime}</td>
            <td class="px-6 py-4">
                <form action='/vercukor/torles' method='POST'>
                    <input type="hidden" name="id" value="${item.id}"> 
                    <button class="text-red-600 hover:text-red-900">Törlés</button>
                </form>

                <button class="text-green-600 hover:text-green-900 edit-btn" data-id="${item.id}">Szerkesztés</button>
            </td>
        `;

        tableBody.appendChild(row);
    });
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const itemId = btn.getAttribute('data-id');
            const item = pastWeekData.find(data => data.id == itemId);
            if (item) {
                showEditModal(item);
            }
        });
    });
}


document.getElementById('bsForm').onsubmit = function() {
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
    
    return true;
};

function getTypeIdFromReadingTime(readingTime) {
    const typeMapping = {
        'éhgyomri': 1,
        'reggeli előtti': 2,
        'reggeli utáni': 3,
        'ebéd előtti': 4,
        'ebéd utáni': 5,
        'vacsora előtti': 6,
        'vacsora utáni': 7,
        'lefekvés előtti': 8,
        'éjszakai': 9
    };
    return typeMapping[readingTime] || 10;
}


window.addEventListener('load', async () => {
    try {
        const data = await fetchBloodSugarData();
        initChart(data);
        populateTable(data);
        updateStats(data);
    } catch (error) {
        console.error('Inicializálási hiba:', error);
        initChart([]);
        populateTable([]);
        updateStats([]);
    }
});

function showEditModal(item) {
    const modalHtml = `
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl w-96 max-w-full">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Mérés Szerkesztése</h2>
            <form id="editBloodSugarForm" action="/vercukor/vercukorModositas" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="${item.id}">
                
                <div>
                    <label for="editBloodSugar" class="block text-sm font-medium text-gray-700 mb-1">Vércukorszint (mmol/L)</label>
                    <input type="number" name="bloodSugar" id="editBloodSugar" step="0.1" value="${item.bloodSugar}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                </div>
                
                <div>
                    <label for="editReadingTime" class="block text-sm font-medium text-gray-700 mb-1">Mérés Ideje</label>
                    <select name="readingTime" id="editReadingTime" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="Éhgyomri" ${item.readingTime === 'Éhgyomri' ? 'selected' : ''}>Éhgyomri</option>
                        <option value="Reggeli Előtt" ${item.readingTime === 'Reggeli Előtt' ? 'selected' : ''}>Reggeli Előtt</option>
                        <option value="Reggeli Után (2ó)" ${item.readingTime === 'Reggeli Után (2ó)' ? 'selected' : ''}>Reggeli Után (2ó)</option>
                        <option value="Ebéd Előtt" ${item.readingTime === 'Ebéd Előtt' ? 'selected' : ''}>Ebéd Előtt</option>
                        <option value="Ebéd Után (2ó)" ${item.readingTime === 'Ebéd Után (2ó)' ? 'selected' : ''}>Ebéd Után (2ó)</option>
                        <option value="Vacsora Előtt" ${item.readingTime === 'Vacsora Előtt' ? 'selected' : ''}>Vacsora Előtt</option>
                        <option value="Vacsora Után (2ó)" ${item.readingTime === 'Vacsora Után (2ó)' ? 'selected' : ''}>Vacsora Után (2ó)</option>
                        <option value="Lefekvés Előtt" ${item.readingTime === 'Lefekvés Előtt' ? 'selected' : ''}>Lefekvés Előtt</option>
                        <option value="Éjszaka" ${item.readingTime === 'Éjszaka' ? 'selected' : ''}>Éjszaka</option>
                        <option value="Egyéb" ${item.readingTime === 'Egyéb' ? 'selected' : ''}>Egyéb</option>
                    </select>
                </div>
                
                <div>
                    <label for="editMealInfo" class="block text-sm font-medium text-gray-700 mb-1">Étkezési Információ</label>
                    <textarea name="mealInfo" id="editMealInfo" rows="2" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">${item.mealInfo || ''}</textarea>
                </div>
                
                <div>
                    <label for="editNotes" class="block text-sm font-medium text-gray-700 mb-1">Megjegyzések</label>
                    <textarea name="notes" id="editNotes" rows="2" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">${item.notes || ''}</textarea>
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
