const ACTIVITY_LEVELS = {
    sedentary: { value: 1.2, label: 'Ülő életmód', percent: 20 },
    light: { value: 1.375, label: 'Enyhén aktív (heti 1-3 edzés)', percent: 40 },
    moderate: { value: 1.55, label: 'Közepesen aktív (heti 3-5 edzés)', percent: 60 },
    active: { value: 1.725, label: 'Nagyon aktív (napi edzés)', percent: 80 },
    extreme: { value: 1.9, label: 'Extrém aktív (napi intenzív edzés)', percent: 100 }
  };
  
  let userAge;
  let userGender;
  let userActivityLevel;
  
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