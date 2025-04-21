let userHeight = 0;
let userWeight = 0;

function calculateBMI(weight, height) {
  const heightInMeters = height / 100;
  return (weight / (heightInMeters * heightInMeters)).toFixed(2);
}

function updateBMI() {
  if (userHeight > 0 && userWeight > 0) {
    const bmi = calculateBMI(userWeight, userHeight);
    const bmiElement = document.querySelector('.card .text-center:nth-child(3) p:nth-child(2)');
    if (bmiElement) {
      bmiElement.textContent = bmi;
    }
  }
}

const initProgressRing = () => {
  const circle = document.querySelector('.progress-ring__circle');
  if (!circle) return;

  const radius = circle.r.baseVal.value;
  const circumference = radius * 2 * Math.PI;

  circle.style.strokeDasharray = `${circumference} ${circumference}`;
  circle.style.strokeDashoffset = `${circumference}`;

  function setProgress(percent) {
    const offset = circumference - percent / 100 * circumference;
    circle.style.strokeDashoffset = offset;
  }

  const targetProgress = 70;
  let currentProgress = 0;
  const progressAnimation = setInterval(() => {
    if (currentProgress >= targetProgress) {
      clearInterval(progressAnimation);
    } else {
      currentProgress += 2;
      setProgress(currentProgress);
    }
  }, 30);
};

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

function getStartOfDay(date) {
  const startOfDay = new Date(date);
  startOfDay.setHours(0, 0, 0, 0);
  return startOfDay;
}

function getEndOfDay(date) {
  const endOfDay = new Date(date);
  endOfDay.setHours(23, 59, 59, 999);
  return endOfDay;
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
  
  const recentData = bsData.slice(-8);
  
  const labels = recentData.map(data => {
    return data.date.toLocaleTimeString('hu-HU', { hour: '2-digit', minute: '2-digit' });
  });
  
  const bloodSugarValues = recentData.map(data => data.bloodSugar);
  
  const statusColors = recentData.map(data => 
    getBSStatus(data.bloodSugar, data.readingTime).color
  );

  const todayAverage = await calculateTodayBloodSugarAverage();

  const bsDisplay = document.querySelector('.card .text-emerald-800.font-bold');
  if (bsDisplay && todayAverage.average > 0) {
    bsDisplay.textContent = `${todayAverage.average} mmol/L`;
  }
    
  const statusDisplay = document.querySelector('.card .text-sm.text-gray-600');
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

  new Chart(glucoseCtx, {
    type: 'line',
    data: data,
    options: options
  });

  if (todayAverage.values.length > 0) {
    const avgBloodSugar = todayAverage.average;
    const estimatedA1C = (2.59 + (parseFloat(avgBloodSugar) * 1.59)).toFixed(1);
    
    const avgBSElement = document.querySelector('.card .text-center:nth-child(1) p:nth-child(2)');
    if (avgBSElement) {
      avgBSElement.textContent = `${avgBloodSugar} mmol/L`;
    }
    
    const a1cElement = document.querySelector('.card .text-center:nth-child(2) p:nth-child(2)');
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
        systolic: item.systolic,
        diastolic: item.diastolic,
        pulse: item.pulse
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
  
  const recentData = bpData.slice(-5);
  
  const labels = recentData.map(data => {
    return data.date.toLocaleDateString('hu-HU', { month: '2-digit', day: '2-digit' });
  });
  
  const systolicData = recentData.map(data => data.systolic);
  const diastolicData = recentData.map(data => data.diastolic);
  
  const statusColors = recentData.map(data => getBPStatus(data.systolic, data.diastolic).color);

  const todayAverage = await calculateTodayBloodPressureAverage();

  const warningCard = document.querySelector('.card:nth-child(3)');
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
  
  const bpDisplay = document.querySelector('.card:nth-child(4) .text-emerald-800.font-bold.text-2xl');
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

  new Chart(bpCtx, {
    type: 'line',
    data: data,
    options: options
  });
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

async function getUserData() {
  try {
    const response = await fetch('/profil/getProfilAdatok');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const data = await response.json();
    const userData = data.data;
    
    const heightElement = document.querySelector('.magassag');
    if (heightElement && userData.user_height) {
      heightElement.textContent = `${userData.user_height} cm`;
      userHeight = parseFloat(userData.user_height);
      updateBMI();
    }
  } catch (error) {
    console.error('Hiba történt:', error);
  }
}

async function getWeightData() {
  try {
    const response = await fetch('/suly');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const data = await response.json();
    
    if (data.data && data.data.length > 0) {
      const now = new Date();
      const startOfToday = getStartOfDay(now);
      const endOfToday = getEndOfDay(now);
      
      const todayWeightData = data.data.filter(entry => {
        const entryDate = new Date(entry.created_at);
        return entryDate >= startOfToday && entryDate <= endOfToday;
      });
      
      if (todayWeightData.length > 0) {
        const weightSum = todayWeightData.reduce((sum, entry) => sum + parseFloat(entry.user_weight_weight), 0);
        const avgWeight = (weightSum / todayWeightData.length).toFixed(1);
        
        const weightElement = document.querySelector('.suly');
        if (weightElement) {
          weightElement.textContent = `${avgWeight} kg`;
          userWeight = parseFloat(avgWeight);
          updateBMI();
        }
      } else if (data.data.length > 0) {
        const latestWeight = data.data[0].user_weight_weight;
        
        const weightElement = document.querySelector('.suly');
        if (weightElement) {
          weightElement.textContent = `${latestWeight} kg`;
          userWeight = parseFloat(latestWeight);
          updateBMI();
        }
      }
    }
  } catch (error) {
    console.error('Hiba történt:', error);
  }
}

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

const ACTIVITY_LEVELS = {
  sedentary: { value: 1.2, label: 'Ülő életmód', percent: 20 },
  light: { value: 1.375, label: 'Enyhén aktív (heti 1-3 edzés)', percent: 40 },
  moderate: { value: 1.55, label: 'Közepesen aktív (heti 3-5 edzés)', percent: 60 },
  active: { value: 1.725, label: 'Nagyon aktív (napi edzés)', percent: 80 },
  extreme: { value: 1.9, label: 'Extrém aktív (napi intenzív edzés)', percent: 100 }
};

let userAge = 30;
let userGender = 'male';
let userActivityLevel = 'moderate';
function calculateBMR(weight, height, age, gender) {
  if (!weight || !height || !age || !gender) return 0;
  
  if (gender === 'male') {
    return 66.5 + (13.75 * weight) + (5.003 * height) - (6.75 * age);
  } else {
    return 655.1 + (9.563 * weight) + (1.850 * height) - (4.676 * age);
  }
}
function calculateDailyCalories(bmr, activityLevel) {
  const multiplier = ACTIVITY_LEVELS[activityLevel]?.value || ACTIVITY_LEVELS.moderate.value;
  return bmr * multiplier;
}
function updateCalorieProgressRing(percent) {
  const circle = document.querySelector('.progress-ring__circle');
  if (!circle) return;

  const radius = circle.r.baseVal.value;
  const circumference = radius * 2 * Math.PI;
  
  circle.style.strokeDasharray = `${circumference} ${circumference}`;
  const offset = circumference - percent / 100 * circumference;
  circle.style.strokeDashoffset = offset;
  const percentDisplay = document.querySelector('.progress-ring + div span');
  if (percentDisplay) {
    percentDisplay.textContent = `${percent}%`;
  }
}

function updateCaloriePanel() {
  if (userHeight > 0 && userWeight > 0 && userAge > 0) {
    const bmr = calculateBMR(userWeight, userHeight, userAge, userGender);
    const dailyCalories = calculateDailyCalories(bmr, userActivityLevel);
    const calorieText = document.querySelector('.card .text-emerald-200.text-xs');
    if (calorieText) {
      calorieText.textContent = `${Math.round(dailyCalories)} kalóriaszükséglet`;
    }
    const percent = ACTIVITY_LEVELS[userActivityLevel]?.percent || 70;
    updateCalorieProgressRing(percent);
    updateMacronutrients(dailyCalories);
  }
}
function updateMacronutrients(dailyCalories) {
  const protein = Math.round((dailyCalories * 0.25) / 4);
  const carbs = Math.round((dailyCalories * 0.45) / 4);
  const fat = Math.round((dailyCalories * 0.30) / 9);
  const macroElements = document.querySelectorAll('.card .flex.justify-between.items-center span:first-child');
  if (macroElements && macroElements.length >= 3) {
    macroElements[0].textContent = `${fat}g zsír`;
    macroElements[1].textContent = `${carbs}g szénhidrát`;
    macroElements[2].textContent = `${protein}g fehérje`;
  }
}
async function getUserCalorieData() {
  try {
    const response = await fetch('/profil/getProfilAdatok');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const data = await response.json();
    const userData = data.data;
    if (userData.user_age) {
      userAge = parseInt(userData.user_age);
    }
    if (userData.user_gender) {
      userGender = userData.user_gender.toLowerCase() === 'férfi' ? 'male' : 'female';
    }
    updateCaloriePanel();
    
  } catch (error) {
    console.error('Hiba történt a felhasználói adatok lekérdezésekor:', error);
  }
}
function handleActivityLevelChange(event) {
  userActivityLevel = event.target.value;
  updateCaloriePanel();
}
function initActivityLevelSelector() {
  const selectorContainer = document.querySelector('.card.bg-gradient-to-br');
  if (!selectorContainer) return;
  
  const selectContainer = document.createElement('div');
  selectContainer.className = 'flex justify-center mb-4';
  
  const select = document.createElement('select');
  select.id = 'activity-level-selector';
  select.className = 'bg-white bg-opacity-20 text-white border border-emerald-600 rounded px-2 py-1 text-xs';
  select.setAttribute('aria-label', 'Aktivitási szint');
  Object.entries(ACTIVITY_LEVELS).forEach(([key, data]) => {
    const option = document.createElement('option');
    option.value = key;
    option.textContent = data.label;
    option.selected = key === userActivityLevel;
    select.appendChild(option);
  });
  select.addEventListener('change', handleActivityLevelChange);
  
  selectContainer.appendChild(select);
  const title = selectorContainer.querySelector('h3');
  if (title) {
    selectorContainer.insertBefore(selectContainer, title.nextSibling);
  } else {
    selectorContainer.prepend(selectContainer);
  }
}
function initCalorieCalculator() {
  getUserCalorieData();
  initActivityLevelSelector();
}
window.initProgressRing = function() {
  const circle = document.querySelector('.progress-ring__circle');
  if (!circle) return;

  const radius = circle.r.baseVal.value;
  const circumference = radius * 2 * Math.PI;

  circle.style.strokeDasharray = `${circumference} ${circumference}`;
  circle.style.strokeDashoffset = `${circumference}`;
};

document.addEventListener('DOMContentLoaded', () => {
  const existingInit = window.initProgressRing;
  
  window.initProgressRing = function() {
    if (existingInit) {
      existingInit();
    }
    initCalorieCalculator();
  };

  initProgressRing();
  initGlucoseChart();
  initBloodPressureChart();
  initCalendar();
  initMenu();
  initCardAnimations();
  initBubbles();
  
  getUserData();
  getWeightData();
  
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