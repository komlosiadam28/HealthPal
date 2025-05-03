import { initCalorieCalculator, initProgressRing, updateBMI, calculateBMI, getStartOfDay, getEndOfDay } from './calorieCalculator.js';

function getBSStatus(bloodSugar, readingTime) {
  const isFasting = ['éhgyomri', 'reggeli előtti'].includes(readingTime.toLowerCase());
  const isPostMeal = ['reggeli utáni', 'ebéd utáni', 'vacsora utáni'].includes(readingTime.toLowerCase());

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

async function fetchBloodSugarData() {
  try {
    const response = await fetch('/vercukor/getVercukorAdatok');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const result = await response.json();
    
    if (result.success && Array.isArray(result.data)) {
      return result.data.map(item => ({
        id: item.id,
        date: new Date(item.date),
        bloodSugar: parseFloat(item.value),
        readingTime: getReadingTimeFromTypeId(item.type_id),
        mealInfo: item.meal_info || '',
        notes: item.notes || ''
      })).sort((a, b) => a.date - b.date);
    } else {
      console.error('API returned unexpected format:', result);
      return [];
    }
  } catch (error) {
    console.error('Failed to fetch blood sugar data:', error);
    return [];
  }
}

async function calculateTodayBloodSugarAverage() {
  const bsData = await fetchBloodSugarData();
  const now = new Date();
  const startOfToday = getStartOfDay(now);
  const endOfToday = getEndOfDay(now);
  
  const todayData = bsData.filter(data => 
    data.date >= startOfToday && data.date <= endOfToday
  );
  
  if (todayData.length === 0) return { average: 0, status: null, values: [] };
  
  const sum = todayData.reduce((acc, data) => acc + data.bloodSugar, 0);
  const average = sum / todayData.length;
  
  const latestReading = todayData[todayData.length - 1];
  const status = getBSStatus(average, latestReading.readingTime);
  
  return { 
    average: average.toFixed(1), 
    status: status,
    values: todayData.map(d => d.bloodSugar),
    latestReading: latestReading
  };
}

const initGlucoseChart = async () => {
  const glucoseCtx = document.getElementById('glucoseChart');
  if (!glucoseCtx) return;

  const bsData = await fetchBloodSugarData();
  if (!bsData || bsData.length === 0) {
    console.warn('Nincs vércukor adat a grafikon megjelenítéséhez');
    return;
  }
  const recentData = bsData.slice(-8);
  
  const labels = recentData.map(data => {
    return data.date.toLocaleTimeString('hu-HU', { hour: '2-digit', minute: '2-digit' });
  });
  
  const bloodSugarValues = recentData.map(data => data.bloodSugar);
  
  const statusColors = recentData.map(data => 
    getBSStatus(data.bloodSugar, data.readingTime).color
  );

  const todayAverage = await calculateTodayBloodSugarAverage();
  const bsDisplay = document.getElementById('bloodSugarValue');
  if (bsDisplay && todayAverage.average > 0) {
    bsDisplay.textContent = `${todayAverage.average} mmol/L`;
  }
  const statusDisplay = document.getElementById('bloodSugarStatus');
  if (statusDisplay && todayAverage.status) {
    statusDisplay.textContent = `Napi átlag: ${todayAverage.status.status}`;
    statusDisplay.style.color = todayAverage.status.color;
  }

  const data = {
    labels: labels,
    datasets: [
      {
        label: 'Mért érték',
        data: bloodSugarValues,
        borderColor: '#047857',
        backgroundColor: 'rgba(4, 120, 87, 0.1)',
        tension: 0.3,
        pointBackgroundColor: statusColors,
        pointRadius: 4,
        borderWidth: 2,
        fill: true
      },
      {
        label: 'Célérték',
        data: Array(labels.length).fill(6.0),
        borderColor: '#f59e0b',
        backgroundColor: 'transparent',
        borderDash: [5, 5],
        pointRadius: 0,
        borderWidth: 2
      }
    ]
  };

  const options = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
        min: 4,
        max: 10,
        ticks: {
          stepSize: 2,
          font: {
            size: 10
          }
        },
        grid: {
          color: 'rgba(0, 0, 0, 0.05)'
        }
      },
      x: {
        grid: {
          display: false
        },
        ticks: {
          font: {
            size: 10
          }
        }
      }
    },
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        mode: 'index',
        intersect: false,
        backgroundColor: 'rgba(255, 255, 255, 0.9)',
        titleColor: '#333',
        bodyColor: '#333',
        borderColor: '#ddd',
        borderWidth: 1,
        caretSize: 6,
        cornerRadius: 4,
        padding: 8,
        callbacks: {
          afterLabel: function(context) {
            const index = context.dataIndex;
            const bloodSugar = bloodSugarValues[index];
            const readingTime = recentData[index].readingTime;
            const status = getBSStatus(bloodSugar, readingTime).status;
            const mealInfo = recentData[index].mealInfo;
            
            const tooltipInfo = [`Státusz: ${status}`, `Mérés típusa: ${readingTime}`];
            
            if (mealInfo) {
              tooltipInfo.push(`Étkezés: ${mealInfo}`);
            }
            
            return tooltipInfo;
          }
        }
      }
    },
    interaction: {
      mode: 'nearest',
      axis: 'x',
      intersect: false
    },
    elements: {
      line: {
        tension: 0.3
      }
    }
  };
  if (typeof Chart !== 'undefined') {
    new Chart(glucoseCtx, {
      type: 'line',
      data: data,
      options: options
    });
  } else {
    console.error('Chart library is not loaded');
    return;
  }

  if (todayAverage.values.length > 0) {
    const avgBloodSugar = todayAverage.average;
    const estimatedA1C = (2.59 + (parseFloat(avgBloodSugar) * 1.59)).toFixed(1);
    const avgBSElement = document.getElementById('avgBloodSugar');
    if (avgBSElement) {
      avgBSElement.textContent = `${avgBloodSugar} mmol/L`;
    }
    const a1cElement = document.getElementById('a1cValue');
    if (a1cElement) {
      a1cElement.textContent = `${estimatedA1C}%`;
    }
  }
};

async function fetchBloodPressureData() {
  try {
    const response = await fetch('/vernyomasnaplo/getVernyomasAdatok');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const result = await response.json();
    
    if (result.success && Array.isArray(result.data)) {
      return result.data.map(item => ({
        date: new Date(item.date),
        systolic: parseInt(item.systolic) || 0,
        diastolic: parseInt(item.diastolic) || 0,
        pulse: parseInt(item.pulse) || 0
      })).sort((a, b) => a.date - b.date);
    } else {
      console.error('API returned unexpected format:', result);
      return [];
    }
  } catch (error) {
    console.error('Failed to fetch blood pressure data:', error);
    return [];
  }
}

async function calculateTodayBloodPressureAverage() {
  const bpData = await fetchBloodPressureData();
  const now = new Date();
  const startOfToday = getStartOfDay(now);
  const endOfToday = getEndOfDay(now);
  
  const todayData = bpData.filter(data => 
    data.date >= startOfToday && data.date <= endOfToday
  );
  
  if (todayData.length === 0) return { systolicAvg: 0, diastolicAvg: 0, pulseAvg: 0, status: null };
  
  const systolicSum = todayData.reduce((acc, data) => acc + data.systolic, 0);
  const diastolicSum = todayData.reduce((acc, data) => acc + data.diastolic, 0);
  const pulseSum = todayData.reduce((acc, data) => acc + data.pulse, 0);
  
  const systolicAvg = Math.round(systolicSum / todayData.length);
  const diastolicAvg = Math.round(diastolicSum / todayData.length);
  const pulseAvg = Math.round(pulseSum / todayData.length);
  
  const status = getBPStatus(systolicAvg, diastolicAvg);
  
  return { 
    systolicAvg, 
    diastolicAvg, 
    pulseAvg,
    status
  };
}

function getBPStatus(systolic, diastolic) {
  if (systolic >= 180 || diastolic >= 120) return { status: 'Hipertóniás válság', color: '#e11d48' };
  if (systolic >= 140 || diastolic >= 90) return { status: 'Magas vérnyomás', color: '#ef4444' };
  if ((systolic >= 130 && systolic < 140) || (diastolic >= 80 && diastolic < 90)) return { status: 'Emelkedett vérnyomás', color: '#f97316' };
  if (systolic >= 90 && systolic < 130 && diastolic >= 60 && diastolic < 80) return { status: 'Normális vérnyomás', color: '#22c55e' };
  return { status: 'Alacsony vérnyomás', color: '#3b82f6' };
}

const initBloodPressureChart = async () => {
  const bpCtx = document.getElementById('bloodPressureChart');
  if (!bpCtx) return;

  const bpData = await fetchBloodPressureData();
  if (!bpData || bpData.length === 0) {
    console.warn('Nincs vérnyomás adat a grafikon megjelenítéséhez');
    return;
  }
  const recentData = bpData.slice(-5);
  
  const labels = recentData.map(data => {
    return data.date.toLocaleDateString('hu-HU', { month: '2-digit', day: '2-digit' });
  });
  
  const systolicData = recentData.map(data => data.systolic);
  const diastolicData = recentData.map(data => data.diastolic);
  
  const statusColors = recentData.map(data => getBPStatus(data.systolic, data.diastolic).color);

  const todayAverage = await calculateTodayBloodPressureAverage();
  const warningCard = document.getElementById('bpWarningCard');
  const warningText = warningCard?.querySelector('h3');
  const warningIcon = warningCard?.querySelector('i');
  
  if (warningText && warningIcon && todayAverage.systolicAvg > 0) {
    if (todayAverage.status.status.includes('Magas') || todayAverage.status.status.includes('Hipertóniás')) {
      warningText.textContent = 'Úgy tűnik, magas a vérnyomásod.';
      warningIcon.classList.remove('hidden');
      warningIcon.style.color = todayAverage.status.color;
    } else {
      warningText.textContent = 'A vérnyomásod normális tartományban van.';
      warningIcon.classList.add('hidden');
    }
  }
  const bpDisplay = document.getElementById('bloodPressureValue');
  if (bpDisplay && todayAverage.systolicAvg > 0) {
    bpDisplay.textContent = `${todayAverage.systolicAvg}/${todayAverage.diastolicAvg}`;
  }

  const data = {
    labels: labels,
    datasets: [
      {
        label: 'Szisztolés',
        data: systolicData,
        borderColor: '#047857',
        backgroundColor: 'rgba(4, 120, 87, 0.1)',
        tension: 0.3,
        pointBackgroundColor: statusColors,
        pointRadius: 4,
        borderWidth: 2,
        fill: true
      },
      {
        label: 'Diasztolés',
        data: diastolicData,
        borderColor: '#34d399',
        backgroundColor: 'rgba(52, 211, 153, 0.1)',
        tension: 0.3,
        pointBackgroundColor: '#34d399',
        pointRadius: 4,
        borderWidth: 2,
        fill: true
      }
    ]
  };

  const options = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
        min: 50,
        max: 160,
        ticks: {
          stepSize: 20,
          font: {
            size: 10
          }
        },
        grid: {
          color: 'rgba(0, 0, 0, 0.05)'
        }
      },
      x: {
        grid: {
          display: false
        },
        ticks: {
          font: {
            size: 10
          }
        }
      }
    },
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        mode: 'index',
        intersect: false,
        backgroundColor: 'rgba(255, 255, 255, 0.9)',
        titleColor: '#333',
        bodyColor: '#333',
        borderColor: '#ddd',
        borderWidth: 1,
        caretSize: 6,
        cornerRadius: 4,
        padding: 8,
        callbacks: {
          afterLabel: function(context) {
            const index = context.dataIndex;
            const systolic = systolicData[index];
            const diastolic = diastolicData[index];
            const status = getBPStatus(systolic, diastolic).status;
            const pulse = recentData[index].pulse;
            return [`Status: ${status}`, `Pulzus: ${pulse} bpm`];
          }
        }
      }
    },
    interaction: {
      mode: 'nearest',
      axis: 'x',
      intersect: false
    }
  };
  if (typeof Chart !== 'undefined') {
    new Chart(bpCtx, {
      type: 'line',
      data: data,
      options: options
    });
  } else {
    console.error('Chart library is not loaded');
    return;
  }
  const pulseDisplay = document.getElementById('pulseValue');
  if (pulseDisplay && todayAverage.pulseAvg > 0) {
    pulseDisplay.textContent = `${todayAverage.pulseAvg} bpm`;
  }
};

const initCalendar = () => {
  const calendarDays = document.querySelectorAll('.calendar-day:not(.calendar-day-disabled)');
  calendarDays.forEach(day => {
    day.addEventListener('click', () => {
      document.querySelectorAll('.calendar-day-selected').forEach(selected => {
        selected.classList.remove('calendar-day-selected');
      });
      if (!day.classList.contains('calendar-day-disabled')) {
        day.classList.add('calendar-day-selected');
      }
    });
  });
};

const initMenu = () => {
  const menuItems = document.querySelectorAll('.menu-item');
  menuItems.forEach(item => {
    item.addEventListener('click', function(e) {
      if (!this.getAttribute('href') || this.getAttribute('href') === '#') {
        e.preventDefault();
        menuItems.forEach(i => i.classList.remove('active', 'bg-white', 'bg-opacity-20'));
        this.classList.add('active', 'bg-white', 'bg-opacity-20');
      }
    });
  });
};

const initCardAnimations = () => {
  const cards = document.querySelectorAll('.card');
  cards.forEach((card, index) => {
    card.classList.add('fade-in');
    card.classList.add(`delay-${(index % 4) * 100 + 100}`);
  });
};

const initBubbles = () => {
  const bubblesContainer = document.getElementById('bubbles');
  if (bubblesContainer) {
    const numBubbles = 15;

    for (let i = 0; i < numBubbles; i++) {
      const bubble = document.createElement('div');
      bubble.className = 'bubble';

      const size = Math.floor(Math.random() * 100) + 20;
      const left = Math.floor(Math.random() * 100);
      const top = Math.floor(Math.random() * 100);

      bubble.style.width = `${size}px`;
      bubble.style.height = `${size}px`;
      bubble.style.left = `${left}%`;
      bubble.style.top = `${top}%`;

      const delay = Math.random() * 5;
      bubble.style.animationDelay = `${delay}s`;

      const duration = Math.random() * 5 + 5;
      bubble.style.animationDuration = `${duration}s`;

      bubblesContainer.appendChild(bubble);
    }
  }
};
const updateBloodPressureTable = async () => {
  const bpData = await fetchBloodPressureData();
  if (!bpData || bpData.length === 0) return;
  
  const bpTable = document.getElementById('bloodPressureTable');
  if (!bpTable) return;
  
  const tbody = bpTable.querySelector('tbody');
  if (!tbody) return;
  tbody.innerHTML = '';
  const recentData = bpData.slice(-5);
  
  recentData.forEach(data => {
    const row = document.createElement('tr');
    row.className = 'hover:bg-gray-50';
    
    const dateCell = document.createElement('td');
    dateCell.className = 'py-2 px-4 border-b';
    dateCell.textContent = data.date.toLocaleDateString('hu-HU', { 
      year: 'numeric', 
      month: '2-digit', 
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit'
    });
    
    const bpCell = document.createElement('td');
    bpCell.className = 'py-2 px-4 border-b font-semibold';
    bpCell.textContent = `${data.systolic}/${data.diastolic}`;
    
    const pulseCell = document.createElement('td');
    pulseCell.className = 'py-2 px-4 border-b';
    pulseCell.textContent = `${data.pulse} bpm`;
    
    const statusCell = document.createElement('td');
    statusCell.className = 'py-2 px-4 border-b';
    const status = getBPStatus(data.systolic, data.diastolic);
    statusCell.textContent = status.status;
    statusCell.style.color = status.color;
    
    row.appendChild(dateCell);
    row.appendChild(bpCell);
    row.appendChild(pulseCell);
    row.appendChild(statusCell);
    
    tbody.appendChild(row);
  });
};
const updateBloodSugarTable = async () => {
  const bsData = await fetchBloodSugarData();
  if (!bsData || bsData.length === 0) return;
  
  const bsTable = document.getElementById('bloodSugarTable');
  if (!bsTable) return;
  
  const tbody = bsTable.querySelector('tbody');
  if (!tbody) return;
  tbody.innerHTML = '';
  const recentData = bsData.slice(-5);
  
  recentData.forEach(data => {
    const row = document.createElement('tr');
    row.className = 'hover:bg-gray-50';
    
    const dateCell = document.createElement('td');
    dateCell.className = 'py-2 px-4 border-b';
    dateCell.textContent = data.date.toLocaleDateString('hu-HU', { 
      year: 'numeric', 
      month: '2-digit', 
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit'
    });
    
    const valueCell = document.createElement('td');
    valueCell.className = 'py-2 px-4 border-b font-semibold';
    valueCell.textContent = `${data.bloodSugar} mmol/L`;
    
    const timeCell = document.createElement('td');
    timeCell.className = 'py-2 px-4 border-b';
    timeCell.textContent = data.readingTime;
    
    const statusCell = document.createElement('td');
    statusCell.className = 'py-2 px-4 border-b';
    const status = getBSStatus(data.bloodSugar, data.readingTime);
    statusCell.textContent = status.status;
    statusCell.style.color = status.color;
    
    const notesCell = document.createElement('td');
    notesCell.className = 'py-2 px-4 border-b text-gray-600';
    notesCell.textContent = data.notes || (data.mealInfo ? `Étkezés: ${data.mealInfo}` : '-');
    
    row.appendChild(dateCell);
    row.appendChild(valueCell);
    row.appendChild(timeCell);
    row.appendChild(statusCell);
    row.appendChild(notesCell);
    
    tbody.appendChild(row);
  });
};

async function updateDashboardValues() {
  const todayBSAverage = await calculateTodayBloodSugarAverage();
  const bsDisplayDashboard = document.querySelector('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 .rounded-lg.shadow-md:nth-child(2) .text-emerald-800.font-bold.text-2xl');
  if (bsDisplayDashboard && todayBSAverage.average > 0) {
    bsDisplayDashboard.textContent = `${todayBSAverage.average}`;
  }
  const bsStatusCard = document.querySelector('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 .rounded-lg.shadow-md:nth-child(1) h3');
  if (bsStatusCard && todayBSAverage.status) {
    bsStatusCard.textContent = todayBSAverage.average > 0 ? 
      `A vércukorszinted ${todayBSAverage.status.status.toLowerCase()}!` : 
      'A vércukorszinted megfelelő!';
  }
  const todayBPAverage = await calculateTodayBloodPressureAverage();
  const bpDisplayDashboard = document.querySelector('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 .rounded-lg.shadow-md:nth-child(4) .text-emerald-800.font-bold.text-2xl');
  if (bpDisplayDashboard && todayBPAverage.systolicAvg > 0) {
    bpDisplayDashboard.textContent = `${todayBPAverage.systolicAvg}/${todayBPAverage.diastolicAvg}`;
  }
  const bpWarningCard = document.querySelector('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 .rounded-lg.shadow-md:nth-child(3) h3');
  if (bpWarningCard && todayBPAverage.status) {
    bpWarningCard.textContent = todayBPAverage.status.status.includes('Magas') || todayBPAverage.status.status.includes('Hipertóniás') ?
      'Úgy tűnik, magas a vérnyomásod.' : 
      'A vérnyomásod normális tartományban van.';
  }
}
document.addEventListener('DOMContentLoaded', () => {
  initProgressRing();
  initCalorieCalculator();
  initGlucoseChart();
  initBloodPressureChart();
  updateBloodPressureTable();
  updateBloodSugarTable();
  updateDashboardValues();
  initCalendar();
  initMenu();
  initCardAnimations();
  initBubbles();
  const toggleMobileNav = document.getElementById('toggleMobileNav');
  if (toggleMobileNav) {
    toggleMobileNav.addEventListener('click', () => {
      const sidebar = document.getElementById('sidebar');
      if (sidebar) {
        sidebar.classList.toggle('hidden');
      }
    });
  }
});

fetch('/profil/getProfilAdatok')
  .then(response => response.json())
  .then(data => {
    if (data.data.gender_id === 2) {
      document.querySelector('.ciklusnaploShow').style.display = 'flex';
    } else {
      document.querySelector('.ciklusnaploShow').style.display = 'none';
    }
  })
  .catch(error => {
    console.error('Hiba történt:', error);
  });
