let userHeight = 0;
let userWeight = 0;
let userAge = 30;
let userGender = 'male';
let userActivityLevel = 'moderate';
const ACTIVITY_LEVELS = {
  sedentary: { value: 1.2, label: 'Ülő életmód', percent: 20 },
  light: { value: 1.375, label: 'Enyhén aktív (heti 1-3 edzés)', percent: 40 },
  moderate: { value: 1.55, label: 'Közepesen aktív (heti 3-5 edzés)', percent: 60 },
  active: { value: 1.725, label: 'Nagyon aktív (napi edzés)', percent: 80 },
  extreme: { value: 1.9, label: 'Extrém aktív (napi intenzív edzés)', percent: 100 }
};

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

function calculateBMI(weight, height) {
  if (!weight || !height) return 0;
  const heightInMeters = height / 100;
  return (weight / (heightInMeters * heightInMeters)).toFixed(2);
}

function updateBMI() {
  if (userHeight > 0 && userWeight > 0) {
    const bmi = calculateBMI(userWeight, userHeight);
    const bmiElement = document.getElementById('userBMI');
    if (bmiElement) {
      bmiElement.textContent = bmi;
    }
  }
}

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
    const percent = ACTIVITY_LEVELS[userActivityLevel]?.percent || 60;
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
      userAge = 30;
      userGender = 'male';
      console.error('Hálózati hiba történt, alapértelmezett adatok használata');
      updateCaloriePanel();
      return;
    }
    
    const data = await response.json();
    if (!data.data) {
      console.error('Hiányzó adat a válaszban, alapértelmezett adatok használata');
      userAge = 30;
      userGender = 'male';
      updateCaloriePanel();
      return;
    }
    
    const userData = data.data;
    if (userData.user_age) {
      userAge = parseInt(userData.user_age);
    } else {
      userAge = 30;
    }
    
    if (userData.user_gender) {
      userGender = userData.user_gender.toLowerCase() === 'férfi' ? 'male' : 'female';
    } else {
      userGender = 'male';
    }
    
    updateCaloriePanel();
    
  } catch (error) {
    console.error('Hiba történt a felhasználói adatok lekérdezésekor:', error);
    userAge = 30;
    userGender = 'male';
    updateCaloriePanel();
  }
}

async function getUserData() {
  try {
    const response = await fetch('/profil/getProfilAdatok');
    if (!response.ok) {
      userHeight = 175;
      const heightElement = document.getElementById('userHeight');
      if (heightElement) {
        heightElement.textContent = `${userHeight} cm`;
      }
      updateBMI();
      return;
    }
    
    const data = await response.json();
    if (!data.data) {
      console.error('Hiányzó adat a válaszban');
      return;
    }
    
    const userData = data.data;
    const heightElement = document.getElementById('userHeight');
    if (heightElement && userData.user_height) {
      heightElement.textContent = `${userData.user_height} cm`;
      userHeight = parseFloat(userData.user_height);
      updateBMI();
    } else if (heightElement) {
      userHeight = 175;
      heightElement.textContent = `${userHeight} cm`;
      updateBMI();
    }
  } catch (error) {
    console.error('Hiba történt:', error);
    userHeight = 175;
    const heightElement = document.getElementById('userHeight');
    if (heightElement) {
      heightElement.textContent = `${userHeight} cm`;
    }
    updateBMI();
  }
}

async function getWeightData() {
  try {
    const response = await fetch('/suly');
    if (!response.ok) {
      userWeight = 70;
      const weightElement = document.getElementById('userWeight');
      if (weightElement) {
        weightElement.textContent = `${userWeight} kg`;
      }
      updateBMI();
      updateCaloriePanel();
      return;
    }
    
    const data = await response.json();
    
    if (!data.data || data.data.length === 0) {
      console.error('Nincs súly adat a válaszban');
      userWeight = 70;
      const weightElement = document.getElementById('userWeight');
      if (weightElement) {
        weightElement.textContent = `${userWeight} kg`;
      }
      updateBMI();
      updateCaloriePanel();
      return;
    }
    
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
      const weightElement = document.getElementById('userWeight');
      if (weightElement) {
        weightElement.textContent = `${avgWeight} kg`;
        userWeight = parseFloat(avgWeight);
        updateBMI();
        updateCaloriePanel();
      }
    } else if (data.data.length > 0) {
      const latestWeight = data.data[0].user_weight_weight;
      const weightElement = document.getElementById('userWeight');
      if (weightElement) {
        weightElement.textContent = `${latestWeight} kg`;
        userWeight = parseFloat(latestWeight);
        updateBMI();
        updateCaloriePanel();
      }
    }
  } catch (error) {
    console.error('Hiba történt a súly adatok lekérdezésekor:', error);
    userWeight = 70;
    const weightElement = document.getElementById('userWeight');
    if (weightElement) {
      weightElement.textContent = `${userWeight} kg`;
    }
    updateBMI();
    updateCaloriePanel();
  }
}

function handleActivityLevelChange(event) {
  userActivityLevel = event.target.value;
  updateCaloriePanel();
}

function initActivityLevelSelector() {
  const calorieCard = document.querySelector('.card.bg-gradient-to-br');
  if (!calorieCard) return;
  if (calorieCard.querySelector('#activity-level-selector')) return;
  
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
  const title = calorieCard.querySelector('h3');
  if (title) {
    calorieCard.insertBefore(selectContainer, title.nextSibling);
  } else {
    calorieCard.prepend(selectContainer);
  }
}

function initProgressRing() {
  const circle = document.querySelector('.progress-ring__circle');
  if (!circle) return;

  const radius = circle.r.baseVal.value;
  const circumference = radius * 2 * Math.PI;

  circle.style.strokeDasharray = `${circumference} ${circumference}`;
  circle.style.strokeDashoffset = `${circumference}`;
}

function initCalorieCalculator() {
  initActivityLevelSelector();
  getUserData();
  getWeightData();
  getUserCalorieData();
}

export {
  initCalorieCalculator,
  initProgressRing,
  updateBMI,
  calculateBMI,
  getStartOfDay,
  getEndOfDay
};