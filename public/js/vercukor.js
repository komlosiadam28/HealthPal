
let pastWeekData = [];


function getBSStatus(bloodSugar, readingTime) {
    const isFasting = ['éhgyomri', 'reggeli előtti'].includes(readingTime);
    const isPostMeal = ['reggeli utáni', 'ebéd utáni', 'vacsora utáni'].includes(readingTime);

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
    if (data.length === 0) return;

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
        if (data.length > 0) {
            initChart(data);
            populateTable(data);
            updateStats(data);
        }
    } catch (error) {
        console.error('Inicializálási hiba:', error);
    }
});

document.getElementById('editBsForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const formData = new FormData(this);

    try {
        const response = await fetch('/vercukor/vercukorModositas', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            const updatedData = await fetchBloodSugarData();
            
            if (updatedData.length > 0) {
                initChart(updatedData);
                populateTable(updatedData);
                updateStats(updatedData);
            }
            const editModal = document.getElementById('editModal');
            editModal.classList.remove('flex');
            editModal.classList.add('hidden');
        } else {
            console.error('Sikertelen módosítás');
            alert('A módosítás nem sikerült. Kérem, próbálja újra.');
        }
    } catch (error) {
        console.error('Hiba a módosítás során:', error);
        alert('Hiba történt a módosítás közben.');
    }
});
function populateTable(data) {
    const tableBody = document.getElementById('readingsTableBody');
    tableBody.innerHTML = '';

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
                    <button type="submit" class="text-red-600 hover:text-red-900">Törlés</button>
                </form>

                <form action='/vercukor/vercukorModositas' method='POST' class="inline-block edit-form">
                    <input type="hidden" name="id" value="${item.id}">
                    <button type="button" class="text-green-600 hover:text-green-900 edit-btn">Szerkesztés</button>
                </form>
            </td>
        `;

        tableBody.appendChild(row);
    });
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.edit-form');
            const recordId = form.querySelector('input[name="id"]').value;
            const record = pastWeekData.find(item => item.id == recordId);

            if (record) {
                document.getElementById('editRecordId').value = recordId;
                document.getElementById('editBloodSugar').value = record.bloodSugar.toFixed(1);
                document.getElementById('editReadingTime').value = record.readingTime;
                document.getElementById('editMealInfo').value = record.mealInfo || '';
                document.getElementById('editNotes').value = record.notes || '';
                const editModal = document.getElementById('editModal');
                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
            }
        });
    });
}