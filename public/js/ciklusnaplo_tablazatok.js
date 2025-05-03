document.addEventListener('DOMContentLoaded', function() {
    const chartInstances = {
        symptomsChart: null,
        cycleChart: null,
        moodChart: null
    };

    const symptomData = {
        labels: ['Görcsök', 'Fejfájás', 'Puffadás', 'Mellérzékenység', 'Pattanások', 'Fáradtság'],
        values: [7, 5, 8, 6, 4, 9]
    };

    const cycleData = {
        labels: ['Szept', 'Okt', 'Nov', 'Dec', 'Jan', 'Feb'],
        values: [29, 28, 30, 27, 28, 27],
        entries: [] 
    };

    const moodData = {
        dates: generateLastThirtyDays(),
        mood: generateCyclicalData(3, 5, 30, 28),
        energy: generateCyclicalData(2, 5, 30, 28),
        sleep: generateCyclicalData(2, 5, 30, 28)
    };

    function destroyCharts() {
        Object.keys(chartInstances).forEach(chartId => {
            if (chartInstances[chartId]) {
                chartInstances[chartId].destroy();
                chartInstances[chartId] = null;
            }
        });
    }
    destroyCharts();
    initCharts();

    function initCharts() {
        initSymptomsChart(symptomData);
        initCycleChart(cycleData);
        initMoodChart(moodData);
    }

    function initSymptomsChart(data) {
        const canvas = document.getElementById('symptomsChart');
        
        if (chartInstances.symptomsChart) {
            chartInstances.symptomsChart.destroy();
            chartInstances.symptomsChart = null;
        }
        
        const parentElement = canvas.parentNode;
        const canvasId = canvas.id;
        parentElement.removeChild(canvas);
        const newCanvas = document.createElement('canvas');
        newCanvas.id = canvasId;
        parentElement.appendChild(newCanvas);
        
        const ctx = newCanvas.getContext('2d');
        
        chartInstances.symptomsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Előfordulás az elmúlt 3 ciklusban',
                    data: data.values,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(75, 192, 192, 0.5)',
                        'rgba(153, 102, 255, 0.5)',
                        'rgba(255, 159, 64, 0.5)',
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(201, 203, 207, 0.5)'
                    ],
                    borderColor: [
                        'rgb(54, 162, 235)',
                        'rgb(75, 192, 192)',
                        'rgb(153, 102, 255)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 99, 132)',
                        'rgb(201, 203, 207)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        title: {
                            display: true,
                            text: 'Napok száma'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    
    function initCycleChart(data) {
        const canvas = document.getElementById('cycleChart');
        
        if (chartInstances.cycleChart) {
            chartInstances.cycleChart.destroy();
            chartInstances.cycleChart = null;
        }
        
        const parentElement = canvas.parentNode;
        const canvasId = canvas.id;
        parentElement.removeChild(canvas);
        const newCanvas = document.createElement('canvas');
        newCanvas.id = canvasId;
        parentElement.appendChild(newCanvas);
        
        const ctx = newCanvas.getContext('2d');
        
        chartInstances.cycleChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Ciklushossz (nap)',
                    data: data.values,
                    fill: false,
                    backgroundColor: 'rgb(153, 102, 255)',
                    borderColor: 'rgb(153, 102, 255)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 20,
                        max: 35,
                        title: {
                            display: true,
                            text: 'Napok száma'
                        }
                    }
                }
            }
        });
    }

    function initMoodChart(data) {
        const canvas = document.getElementById('moodChart');
        
        if (chartInstances.moodChart) {
            chartInstances.moodChart.destroy();
            chartInstances.moodChart = null;
        }
        
        const parentElement = canvas.parentNode;
        const canvasId = canvas.id;
        parentElement.removeChild(canvas);
        const newCanvas = document.createElement('canvas');
        newCanvas.id = canvasId;
        parentElement.appendChild(newCanvas);
        
        const ctx = newCanvas.getContext('2d');
        
        chartInstances.moodChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.dates,
                datasets: [
                    {
                        label: 'Hangulat',
                        data: data.mood,
                        fill: false,
                        backgroundColor: 'rgb(255, 99, 132)',
                        borderColor: 'rgb(255, 99, 132)',
                        tension: 0.4
                    },
                    {
                        label: 'Energiaszint',
                        data: data.energy,
                        fill: false,
                        backgroundColor: 'rgb(54, 162, 235)',
                        borderColor: 'rgb(54, 162, 235)',
                        tension: 0.4
                    },
                    {
                        label: 'Alvásminőség',
                        data: data.sleep,
                        fill: false,
                        backgroundColor: 'rgb(75, 192, 192)',
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        min: 1,
                        max: 5,
                        title: {
                            display: true,
                            text: 'Értékelés (1-5)'
                        }
                    }
                }
            }
        });
    }

    function generateLastThirtyDays() {
        const dates = [];
        const today = new Date();
        
        for (let i = 29; i >= 0; i--) {
            const date = new Date(today);
            date.setDate(today.getDate() - i);
            dates.push(date.getDate() + '.' + (date.getMonth() + 1) + '.');
        }
        
        return dates;
    }

    function generateCyclicalData(min, max, count, cycleLength) {
        const data = [];
        let value = Math.floor((max + min) / 2);
        
        for (let i = 0; i < count; i++) {
            const phase = (i % cycleLength) / cycleLength;
            
            if (phase < 0.2 || phase > 0.8) {
                value = min + (max - min) * (0.2 + Math.random() * 0.3);
            } 
            else if (phase > 0.4 && phase < 0.6) {
                value = min + (max - min) * (0.7 + Math.random() * 0.3);
            }
            else {
                value = min + (max - min) * (0.4 + Math.random() * 0.3);
            }
            
            value += (Math.random() - 0.5) * (max - min) * 0.2;
            
            value = Math.max(min, Math.min(max, value));
            data.push(Math.round(value * 10) / 10);
        }
        
        return data;
    }

    document.getElementById('cycleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            date: document.getElementById('entryDate').value,
            isPeriod: document.getElementById('isPeriod').checked,
            flowIntensity: document.getElementById('flowIntensity').value,
            symptoms: {
                cramps: document.getElementById('cramps').checked,
                headache: document.getElementById('headache').checked,
                bloating: document.getElementById('bloating').checked,
                breastTenderness: document.getElementById('breastTenderness').checked,
                acne: document.getElementById('acne').checked,
                fatigue: document.getElementById('fatigue').checked
            },
            mood: parseInt(document.getElementById('mood').value),
            energy: parseInt(document.getElementById('energy').value),
            sleep: parseInt(document.getElementById('sleep').value),
            notes: document.getElementById('notes').value
        };
        
        cycleData.entries.push(formData);
        
        if (document.getElementById('periodStart').value) {
            if (!cycleData.lastPeriods) {
                cycleData.lastPeriods = [];
            }
            
            cycleData.lastPeriods.push({
                start: document.getElementById('periodStart').value,
                end: document.getElementById('periodEnd').value || document.getElementById('periodStart').value
            });
        }
        
        renderCycleVisual();
        
        alert('Adatok sikeresen elmentve!');
        
        document.getElementById('isPeriod').checked = false;
        document.getElementById('flowIntensity').value = '';
        document.getElementById('cramps').checked = false;
        document.getElementById('headache').checked = false;
        document.getElementById('bloating').checked = false;
        document.getElementById('breastTenderness').checked = false;
        document.getElementById('acne').checked = false;
        document.getElementById('fatigue').checked = false;
        document.getElementById('notes').value = '';
    });

    function renderCycleVisual() {
        console.log('Ciklus vizualizáció frissítve');
        destroyCharts();
        initCharts();
    }
});