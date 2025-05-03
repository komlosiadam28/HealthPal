document.addEventListener('DOMContentLoaded', () => {
    const state = {
      cycleData: [],
      currentDate: luxon.DateTime.local(),
      displayDate: luxon.DateTime.local(),
      settings: {
        averageCycleLength: 28,
        averagePeriodLength: 5,
        lutealPhaseLength: 14
      }
    };
  
    const cycleVisualEl = document.querySelector('.cycle-visual');
    const currentMonthEl = document.getElementById('currentMonth');
    const prevMonthBtn = document.getElementById('prevMonth');
    const nextMonthBtn = document.getElementById('nextMonth');
    const periodStartInput = document.getElementById('periodStart');
    const periodEndInput = document.getElementById('periodEnd');
    const entryDateInput = document.getElementById('entryDate');
    const backButton = document.getElementById('backButton');
  
    prevMonthBtn.addEventListener('click', () => navigateMonth(-1));
    nextMonthBtn.addEventListener('click', () => navigateMonth(1));
    periodStartInput.addEventListener('change', handlePeriodStartChange);
    periodEndInput.addEventListener('change', handlePeriodEndChange);
    entryDateInput.addEventListener('change', handleEntryDateChange);
    backButton.addEventListener('click', () => console.log('Back button clicked'));
  
    entryDateInput.value = state.currentDate.toFormat('yyyy-MM-dd');
  
    loadFromLocalStorage();
  
    renderCalendar();
    updateStats();
  
    function navigateMonth(direction) {
      state.displayDate = state.displayDate.plus({ months: direction });
      renderCalendar();
    }
  
    function handlePeriodStartChange(e) {
      const startDate = luxon.DateTime.fromISO(e.target.value);
      
      const existingPeriodIndex = state.cycleData.findIndex(entry => 
        entry.type === 'period' && entry.startDate && 
        luxon.DateTime.fromISO(entry.startDate).hasSame(startDate, 'day')
      );
  
      if (existingPeriodIndex >= 0) {
        state.cycleData[existingPeriodIndex].startDate = startDate.toISO();
      } else {
        state.cycleData.push({
          type: 'period',
          startDate: startDate.toISO(),
          endDate: periodEndInput.value ? periodEndInput.value : startDate.plus({ days: state.settings.averagePeriodLength - 1 }).toISO()
        });
      }
  
      if (!periodEndInput.value) {
        const suggestedEndDate = startDate.plus({ days: state.settings.averagePeriodLength - 1 });
        periodEndInput.value = suggestedEndDate.toFormat('yyyy-MM-dd');
      }
  
      saveToLocalStorage();
      renderCalendar();
      updateStats();
    }
  
    function handlePeriodEndChange(e) {
      const endDate = luxon.DateTime.fromISO(e.target.value);
      const startDate = periodStartInput.value ? luxon.DateTime.fromISO(periodStartInput.value) : null;
      
      if (!startDate) {
        alert('Kérlek add meg a vérzés kezdetét először!');
        e.target.value = '';
        return;
      }
  
      if (endDate < startDate) {
        alert('A vérzés vége nem lehet korábbi, mint a kezdete!');
        e.target.value = startDate.toFormat('yyyy-MM-dd');
        return;
      }
  
      const existingPeriodIndex = state.cycleData.findIndex(entry => 
        entry.type === 'period' && entry.startDate && 
        luxon.DateTime.fromISO(entry.startDate).hasSame(startDate, 'day')
      );
  
      if (existingPeriodIndex >= 0) {
        state.cycleData[existingPeriodIndex].endDate = endDate.toISO();
      } else {
        state.cycleData.push({
          type: 'period',
          startDate: startDate.toISO(),
          endDate: endDate.toISO()
        });
      }
  
      saveToLocalStorage();
      renderCalendar();
      updateStats();
    }
  
    function handleEntryDateChange(e) {
      const selectedDate = luxon.DateTime.fromISO(e.target.value);
      state.currentDate = selectedDate;
      
      if (!selectedDate.hasSame(state.displayDate, 'month')) {
        state.displayDate = selectedDate;
        renderCalendar();
      }
    }
  
    function renderCalendar() {
      currentMonthEl.textContent = state.displayDate.toFormat('yyyy LLLL');
      
      cycleVisualEl.innerHTML = '';
  
      const firstDayOfMonth = state.displayDate.startOf('month');
      const lastDayOfMonth = state.displayDate.endOf('month');
      const daysInMonth = lastDayOfMonth.day;
      
      const firstWeekday = firstDayOfMonth.weekday;
      
      for (let i = 1; i < firstWeekday; i++) {
        addEmptyDayToCalendar();
      }
      
      for (let day = 1; day <= daysInMonth; day++) {
        const currentDate = firstDayOfMonth.set({ day });
        addDayToCalendar(currentDate);
      }
    }
  
    function addEmptyDayToCalendar() {
      const dayEl = document.createElement('div');
      dayEl.className = 'w-10 h-10 rounded-full flex items-center justify-center text-gray-300';
      cycleVisualEl.appendChild(dayEl);
    }
  
    function addDayToCalendar(date) {
      const dayEl = document.createElement('div');
      dayEl.className = 'cycle-day w-10 h-10 rounded-full flex items-center justify-center cursor-pointer custom-shadow';
      
      if (date.hasSame(luxon.DateTime.local(), 'day')) {
        dayEl.classList.add('ring-2', 'ring-emerald-500');
      }
      
      const periodData = findDataForDate(date, 'period');
      const isFertile = isInFertileWindow(date);
      const isOvulation = isOvulationDay(date);
      
      if (periodData) {
        dayEl.classList.add('bg-rose-500', 'text-white');
      } else if (isOvulation) {
        dayEl.classList.add('bg-purple-500', 'text-white');
      } else if (isFertile) {
        dayEl.classList.add('bg-amber-400', 'text-white');
      } else {
        dayEl.classList.add('bg-white', 'hover:bg-gray-100');
      }
      
      dayEl.textContent = date.day;
      
      dayEl.addEventListener('click', () => {
        entryDateInput.value = date.toFormat('yyyy-MM-dd');
        state.currentDate = date;
      });
      
      cycleVisualEl.appendChild(dayEl);
    }
  
    function findDataForDate(date, type) {
      return state.cycleData.find(entry => {
        if (entry.type !== type) return false;
        
        const startDate = luxon.DateTime.fromISO(entry.startDate);
        const endDate = entry.endDate ? luxon.DateTime.fromISO(entry.endDate) : startDate;
        
        return date >= startDate && date <= endDate;
      });
    }
  
    function isInFertileWindow(date) {
      const periods = state.cycleData
        .filter(entry => entry.type === 'period')
        .sort((a, b) => luxon.DateTime.fromISO(b.startDate) - luxon.DateTime.fromISO(a.startDate));
        
      if (periods.length === 0) return false;
      
      for (const period of periods) {
        const periodStartDate = luxon.DateTime.fromISO(period.startDate);
        
        if (periodStartDate > date) continue;
        
        const ovulationDate = periodStartDate.plus({ days: calculateOvulationDay(periodStartDate) });
        
        const fertileStart = ovulationDate.minus({ days: 5 });
        const fertileEnd = ovulationDate.plus({ days: 1 });
        
        if (date >= fertileStart && date <= fertileEnd) {
          return true;
        }
        
        break;
      }
      
      return false;
    }
  
    function isOvulationDay(date) {
      const periods = state.cycleData
        .filter(entry => entry.type === 'period')
        .sort((a, b) => luxon.DateTime.fromISO(b.startDate) - luxon.DateTime.fromISO(a.startDate));
        
      if (periods.length === 0) return false;
      
      for (const period of periods) {
        const periodStartDate = luxon.DateTime.fromISO(period.startDate);
        
        if (periodStartDate > date) continue;
        
        const ovulationDate = periodStartDate.plus({ days: calculateOvulationDay(periodStartDate) });
        
        if (date.hasSame(ovulationDate, 'day')) {
          return true;
        }
        
        break;
      }
      
      return false;
    }
  
    function calculateOvulationDay(periodStartDate) {
      const avgCycleLength = calculateAverageCycleLength();
      
      return avgCycleLength - state.settings.lutealPhaseLength;
    }
  
    function calculateAverageCycleLength() {
      const periods = state.cycleData
        .filter(entry => entry.type === 'period')
        .map(entry => luxon.DateTime.fromISO(entry.startDate))
        .sort((a, b) => a - b);
      
      if (periods.length < 2) {
        return state.settings.averageCycleLength;
      }
      
      let totalDays = 0;
      let cycleCount = 0;
      
      for (let i = 1; i < periods.length; i++) {
        const cycleDays = periods[i].diff(periods[i-1], 'days').days;
        
        if (cycleDays >= 21 && cycleDays <= 35) {
          totalDays += cycleDays;
          cycleCount++;
        }
      }
      
      return cycleCount > 0 ? Math.round(totalDays / cycleCount) : state.settings.averageCycleLength;
    }
  
    function calculateAveragePeriodLength() {
      const periods = state.cycleData.filter(entry => entry.type === 'period' && entry.endDate);
      
      if (periods.length === 0) {
        return state.settings.averagePeriodLength;
      }
      
      let totalDays = 0;
      
      for (const period of periods) {
        const startDate = luxon.DateTime.fromISO(period.startDate);
        const endDate = luxon.DateTime.fromISO(period.endDate);
        const periodDays = endDate.diff(startDate, 'days').days + 1; 
        
        totalDays += periodDays;
      }
      
      return Math.round(totalDays / periods.length);
    }
  
    function updateStats() {
      const averageCycleLength = calculateAverageCycleLength();
      const averagePeriodLength = calculateAveragePeriodLength();
      
      state.settings.averageCycleLength = averageCycleLength;
      state.settings.averagePeriodLength = averagePeriodLength;
      
      updateNextPeriodDisplay();
      updateCycleLengthDisplay(averageCycleLength);
      updateFertileWindowDisplay();
    }
  
    function updateNextPeriodDisplay() {
      const nextPeriodDate = calculateNextPeriodDate();
      const daysUntil = nextPeriodDate.diff(luxon.DateTime.local(), 'days').days;
      
      const nextPeriodElements = document.querySelectorAll('.bg-emerald-50 p');
      if (nextPeriodElements.length >= 2) {
        nextPeriodElements[0].textContent = nextPeriodDate.toFormat('LLLL d');
        nextPeriodElements[1].textContent = `${Math.ceil(daysUntil)} nap múlva`;
      }
    }
  
    function updateCycleLengthDisplay(averageCycleLength) {
      const cycleLengthElements = document.querySelectorAll('.bg-purple-50 p');
      if (cycleLengthElements.length >= 2) {
        cycleLengthElements[0].textContent = `${averageCycleLength} nap`;
        cycleLengthElements[1].textContent = 'Az elmúlt 6 hónap alapján';
      }
    }
  
    function updateFertileWindowDisplay() {
      const fertileWindowDates = calculateNextFertileWindow();
      const daysUntil = fertileWindowDates.start.diff(luxon.DateTime.local(), 'days').days;
      
      const fertileWindowElements = document.querySelectorAll('.bg-amber-50 p');
      if (fertileWindowElements.length >= 2) {
        fertileWindowElements[0].textContent = `${fertileWindowDates.start.toFormat('LLL. d')}-${fertileWindowDates.end.toFormat('d')}`;
        
        if (daysUntil < 0) {
          fertileWindowElements[1].textContent = 'Jelenleg aktív';
        } else {
          fertileWindowElements[1].textContent = `${Math.ceil(daysUntil)} nap múlva kezdődik`;
        }
      }
    }
  
    function calculateNextPeriodDate() {
      const periods = state.cycleData
        .filter(entry => entry.type === 'period')
        .map(entry => ({ date: luxon.DateTime.fromISO(entry.startDate), data: entry }))
        .sort((a, b) => b.date - a.date);
      
      if (periods.length === 0) {
        return luxon.DateTime.local().plus({ days: state.settings.averageCycleLength });
      }
      
      const lastPeriod = periods[0].date;
      const today = luxon.DateTime.local();
      
      if (lastPeriod > today) {
        return lastPeriod;
      }
      
      const daysSinceLastPeriod = today.diff(lastPeriod, 'days').days;
      const cyclesPassed = Math.floor(daysSinceLastPeriod / state.settings.averageCycleLength);
      
      return lastPeriod.plus({ days: (cyclesPassed + 1) * state.settings.averageCycleLength });
    }
  
    function calculateNextFertileWindow() {
      const nextPeriodDate = calculateNextPeriodDate();
      const ovulationDate = nextPeriodDate.minus({ days: state.settings.lutealPhaseLength });
      
      return {
        start: ovulationDate.minus({ days: 5 }),
        end: ovulationDate.plus({ days: 1 })
      };
    }
  
    function saveToLocalStorage() {
      localStorage.setItem('cycleTrackerData', JSON.stringify({
        cycleData: state.cycleData,
        settings: state.settings
      }));
    }
  
    function loadFromLocalStorage() {
      const savedData = localStorage.getItem('cycleTrackerData');
      
      if (savedData) {
        const parsedData = JSON.parse(savedData);
        state.cycleData = parsedData.cycleData || [];
        state.settings = { ...state.settings, ...parsedData.settings };
      }
    }
  });
  const state = {
    cycleData: [],
    settings: {
      startDate: null,
      cycleLength: 28,
      periodLength: 5
    },
    selectedDate: new Date()
  };
  
  function loadFromLocalStorage() {
    const savedData = localStorage.getItem('cycleTrackerData');
    if (savedData) {
      const parsedData = JSON.parse(savedData);
      state.cycleData = parsedData.cycleData || [];
      state.settings = parsedData.settings || state.settings;
    }
  }
  
  function saveToLocalStorage() {
    localStorage.setItem('cycleTrackerData', JSON.stringify({
      cycleData: state.cycleData,
      settings: state.settings
    }));
  }
  
  function initCharts() {
    const symptomsCtx = document.getElementById('symptomsChart').getContext('2d');
    const symptomsChart = new Chart(symptomsCtx, {
      type: 'bar',
      data: {
        labels: ['Görcsök', 'Fejfájás', 'Puffadás', 'Mellérzékenység', 'Pattanások', 'Fáradtság'],
        datasets: [{
          label: 'Előfordulás (napok)',
          data: getSymptomStats(),
          backgroundColor: [
            'rgba(255, 99, 132, 0.5)',
            'rgba(54, 162, 235, 0.5)',
            'rgba(255, 206, 86, 0.5)',
            'rgba(75, 192, 192, 0.5)',
            'rgba(153, 102, 255, 0.5)',
            'rgba(255, 159, 64, 0.5)'
          ],
          borderColor: [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        },
        responsive: true,
        maintainAspectRatio: false
      }
    });
  
    const cycleCtx = document.getElementById('cycleChart').getContext('2d');
    const cycleChart = new Chart(cycleCtx, {
      type: 'line',
      data: {
        labels: getCycleLabels(),
        datasets: [{
          label: 'Ciklushossz (napok)',
          data: getCycleLengths(),
          backgroundColor: 'rgba(75, 192, 192, 0.2)',
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 2,
          tension: 0.1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: false,
            min: 20,
            max: 35,
            ticks: {
              stepSize: 1
            }
          }
        },
        responsive: true,
        maintainAspectRatio: false
      }
    });
  
    const moodCtx = document.getElementById('moodChart').getContext('2d');
    const moodChart = new Chart(moodCtx, {
      type: 'line',
      data: {
        labels: getMoodLabels(),
        datasets: [
          {
            label: 'Hangulat',
            data: getMoodData(),
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            tension: 0.4,
            yAxisID: 'y'
          },
          {
            label: 'Energiaszint',
            data: getEnergyData(),
            backgroundColor: 'rgba(255, 159, 64, 0.2)',
            borderColor: 'rgba(255, 159, 64, 1)',
            borderWidth: 2,
            tension: 0.4,
            yAxisID: 'y'
          },
          {
            label: 'Menstruáció',
            data: getPeriodData(),
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 0,
            fill: true,
            pointRadius: 0,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            max: 5,
            position: 'left',
            title: {
              display: true,
              text: 'Értékelés (1-5)'
            }
          },
          y1: {
            beginAtZero: true,
            max: 1,
            display: false,
            grid: {
              drawOnChartArea: false
            }
          }
        },
        responsive: true,
        maintainAspectRatio: false
      }
    });
  
    return { symptomsChart, cycleChart, moodChart };
  }
  
  function getSymptomStats() {
    const symptoms = ['cramps', 'headache', 'bloating', 'breastTenderness', 'acne', 'fatigue'];
    const stats = symptoms.map(symptom => {
      return state.cycleData.filter(entry => entry[symptom]).length;
    });
    return stats;
  }
  
  function getCycleLabels() {
    const periods = findPeriodCycles();
    return periods.map(period => {
      const date = new Date(period.startDate);
      return `${date.getFullYear()}-${date.getMonth() + 1}`;
    });
  }
  
  function getCycleLengths() {
    const periods = findPeriodCycles();
    const lengths = [];
    
    for (let i = 0; i < periods.length - 1; i++) {
      const startDate = new Date(periods[i].startDate);
      const nextStartDate = new Date(periods[i+1].startDate);
      const diffTime = Math.abs(nextStartDate - startDate);
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      lengths.push(diffDays);
    }
    
    return lengths;
  }
  
  function findPeriodCycles() {
    const periods = [];
    let currentPeriod = null;
    
    const sortedData = [...state.cycleData].sort((a, b) => 
      new Date(a.date) - new Date(b.date)
    );
    
    for (const entry of sortedData) {
      if (entry.isPeriod && !currentPeriod) {
        currentPeriod = {
          startDate: entry.date,
          endDate: entry.date,
          flowData: [{ date: entry.date, intensity: entry.flowIntensity }]
        };
      } else if (entry.isPeriod && currentPeriod) {
        currentPeriod.endDate = entry.date;
        currentPeriod.flowData.push({ 
          date: entry.date, 
          intensity: entry.flowIntensity 
        });
      } else if (!entry.isPeriod && currentPeriod) {
        periods.push(currentPeriod);
        currentPeriod = null;
      }
    }
    
    if (currentPeriod) {
      periods.push(currentPeriod);
    }
    
    return periods;
  }
  
  function getMoodLabels() {
    const labels = [];
    const today = new Date();
    
    for (let i = 29; i >= 0; i--) {
      const date = new Date(today);
      date.setDate(date.getDate() - i);
      labels.push(date.toLocaleDateString('hu-HU', { month: 'short', day: 'numeric' }));
    }
    
    return labels;
  }
  
  function getMoodData() {
    const data = [];
    const today = new Date();
    
    for (let i = 29; i >= 0; i--) {
      const date = new Date(today);
      date.setDate(date.getDate() - i);
      const dateStr = date.toISOString().split('T')[0];
      
      const entry = state.cycleData.find(item => item.date === dateStr);
      data.push(entry ? entry.mood : null);
    }
    
    return data;
  }
  
  function getEnergyData() {
    const data = [];
    const today = new Date();
    
    for (let i = 29; i >= 0; i--) {
      const date = new Date(today);
      date.setDate(date.getDate() - i);
      const dateStr = date.toISOString().split('T')[0];
      
      const entry = state.cycleData.find(item => item.date === dateStr);
      data.push(entry ? entry.energy : null);
    }
    
    return data;
  }
  
  function getPeriodData() {
    const data = [];
    const today = new Date();
    
    for (let i = 29; i >= 0; i--) {
      const date = new Date(today);
      date.setDate(date.getDate() - i);
      const dateStr = date.toISOString().split('T')[0];
      
      const entry = state.cycleData.find(item => item.date === dateStr);
      data.push(entry && entry.isPeriod ? 1 : 0);
    }
    
    return data;
  }
  
  function initForm() {
    const cycleForm = document.getElementById('cycleForm');
    const entryDateInput = document.getElementById('entryDate');
    const periodStartInput = document.getElementById('periodStart');
    const periodEndInput = document.getElementById('periodEnd');
    
    const today = new Date().toISOString().split('T')[0];
    entryDateInput.value = today;
    
    loadDataForDate(today);
    
    cycleForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = {
        date: entryDateInput.value,
        isPeriod: document.getElementById('isPeriod').checked,
        flowIntensity: document.getElementById('flowIntensity').value,
        painLevel: parseInt(document.getElementById('painLevel').value),
        discharge: document.getElementById('discharge').value,
        cramps: document.getElementById('cramps').checked,
        headache: document.getElementById('headache').checked,
        bloating: document.getElementById('bloating').checked,
        breastTenderness: document.getElementById('breastTenderness').checked,
        acne: document.getElementById('acne').checked,
        fatigue: document.getElementById('fatigue').checked,
        mood: parseInt(document.getElementById('mood').value),
        energy: parseInt(document.getElementById('energy').value),
        sleep: parseInt(document.getElementById('sleep').value),
        notes: document.getElementById('notes').value
      };
      
      saveEntryData(formData);
      
      if (formData.isPeriod) {
        const existingPeriodStart = state.cycleData.find(entry => 
          entry.isPeriod && isWithinDays(new Date(entry.date), new Date(formData.date), -7)
        );
        
        if (!existingPeriodStart) {
          periodStartInput.value = formData.date;
        }
      }
      
      updateCharts();
      
      showNotification('Adatok sikeresen mentve!');
    });
    
    periodStartInput.addEventListener('change', function() {
      savePeriodDates(this.value, periodEndInput.value);
    });
    
    periodEndInput.addEventListener('change', function() {
      savePeriodDates(periodStartInput.value, this.value);
    });
    
    entryDateInput.addEventListener('change', function() {
      loadDataForDate(this.value);
    });
  }
  
  function saveEntryData(formData) {
    const existingIndex = state.cycleData.findIndex(entry => entry.date === formData.date);
    
    if (existingIndex !== -1) {
      state.cycleData[existingIndex] = formData;
    } else {
      state.cycleData.push(formData);
    }
    
    saveToLocalStorage();
  }
  
  function savePeriodDates(startDate, endDate) {
    if (!startDate || !endDate) return;
    
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    if (start > end) {
      showNotification('A kezdő dátum nem lehet későbbi, mint a záró dátum!', 'error');
      return;
    }
    
    const currentDate = new Date(start);
    while (currentDate <= end) {
      const dateString = currentDate.toISOString().split('T')[0];
      
      const existingIndex = state.cycleData.findIndex(entry => entry.date === dateString);
      
      if (existingIndex !== -1) {
        state.cycleData[existingIndex].isPeriod = true;
      } else {
        state.cycleData.push({
          date: dateString,
          isPeriod: true,
          flowIntensity: 'medium', 
          painLevel: 1,
          discharge: '',
          cramps: false,
          headache: false,
          bloating: false,
          breastTenderness: false,
          acne: false,
          fatigue: false,
          mood: 3,
          energy: 3,
          sleep: 3,
          notes: ''
        });
      }
      
      currentDate.setDate(currentDate.getDate() + 1);
    }
    
    saveToLocalStorage();
    
    updateCharts();
    
    showNotification('Menstruációs időszak sikeresen mentve!');
  }
  
  function loadDataForDate(dateString) {
    const entry = state.cycleData.find(item => item.date === dateString);
    
    if (entry) {
      document.getElementById('isPeriod').checked = entry.isPeriod;
      document.getElementById('flowIntensity').value = entry.flowIntensity;
      document.getElementById('painLevel').value = entry.painLevel;
      document.getElementById('discharge').value = entry.discharge;
      document.getElementById('cramps').checked = entry.cramps;
      document.getElementById('headache').checked = entry.headache;
      document.getElementById('bloating').checked = entry.bloating;
      document.getElementById('breastTenderness').checked = entry.breastTenderness;
      document.getElementById('acne').checked = entry.acne;
      document.getElementById('fatigue').checked = entry.fatigue;
      document.getElementById('mood').value = entry.mood;
      document.getElementById('energy').value = entry.energy;
      document.getElementById('sleep').value = entry.sleep;
      document.getElementById('notes').value = entry.notes;
    } else {
      document.getElementById('isPeriod').checked = false;
      document.getElementById('flowIntensity').value = '';
      document.getElementById('painLevel').value = 1;
      document.getElementById('discharge').value = '';
      document.getElementById('cramps').checked = false;
      document.getElementById('headache').checked = false;
      document.getElementById('bloating').checked = false;
      document.getElementById('breastTenderness').checked = false;
      document.getElementById('acne').checked = false;
      document.getElementById('fatigue').checked = false;
      document.getElementById('mood').value = 3;
      document.getElementById('energy').value = 3;
      document.getElementById('sleep').value = 3;
      document.getElementById('notes').value = '';
    }
  }
  
  function updateCharts() {
    const { symptomsChart, cycleChart, moodChart } = window.charts;
    
    symptomsChart.data.datasets[0].data = getSymptomStats();
    symptomsChart.update();
    
    cycleChart.data.labels = getCycleLabels();
    cycleChart.data.datasets[0].data = getCycleLengths();
    cycleChart.update();
    
    moodChart.data.datasets[0].data = getMoodData();
    moodChart.data.datasets[1].data = getEnergyData();
    moodChart.data.datasets[2].data = getPeriodData();
    moodChart.update();
  }
  
  function isWithinDays(date1, date2, days) {
    const diffTime = Math.abs(date2 - date1);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays <= Math.abs(days);
  }
  
  function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed bottom-4 right-4 p-4 rounded-lg shadow-lg ${
      type === 'success' ? 'bg-emerald-500' : 'bg-red-500'
    } text-white`;
    notification.textContent = message;
    
  
    document.body.appendChild(notification);
    
    setTimeout(() => {
      notification.remove();
    }, 3000);
  }
  
  
  function generatePredictions() {
    const periods = findPeriodCycles();
    
    if (periods.length < 2) {
      return {
        nextPeriod: null,
        fertileWindow: null,
        ovulation: null
      };
    }
    
  
    const cycleLengths = [];
    for (let i = 0; i < periods.length - 1; i++) {
      const startDate = new Date(periods[i].startDate);
      const nextStartDate = new Date(periods[i+1].startDate);
      const diffTime = Math.abs(nextStartDate - startDate);
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      cycleLengths.push(diffDays);
    }
    
    const avgCycleLength = cycleLengths.reduce((sum, length) => sum + length, 0) / cycleLengths.length;
    
    const periodLengths = periods.map(period => {
      const startDate = new Date(period.startDate);
      const endDate = new Date(period.endDate);
      const diffTime = Math.abs(endDate - startDate);
      return Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; 
    });
    
    const avgPeriodLength = periodLengths.reduce((sum, length) => sum + length, 0) / periodLengths.length;
    
  
    const lastPeriodStart = new Date(periods[periods.length - 1].startDate);
    
  
    const nextPeriodStart = new Date(lastPeriodStart);
    nextPeriodStart.setDate(nextPeriodStart.getDate() + Math.round(avgCycleLength));
    
    
    const ovulationDate = new Date(nextPeriodStart);
    ovulationDate.setDate(ovulationDate.getDate() - 14);
  
    const fertileStart = new Date(ovulationDate);
    fertileStart.setDate(fertileStart.getDate() - 5);
    
    const fertileEnd = new Date(ovulationDate);
    fertileEnd.setDate(fertileEnd.getDate() + 1);
    
    return {
      nextPeriod: {
        start: nextPeriodStart,
        end: new Date(new Date(nextPeriodStart).setDate(nextPeriodStart.getDate() + Math.round(avgPeriodLength) - 1))
      },
      fertileWindow: {
        start: fertileStart,
        end: fertileEnd
      },
      ovulation: ovulationDate
    };
  }
  
  
  function formatDate(date) {
    return date.toISOString().split('T')[0];
  }
  
  
  function initApp() {
  
    loadFromLocalStorage();
    
    
    window.charts = initCharts();
  
    initForm();
    
  
    const predictions = generatePredictions();
  
    if (predictions.nextPeriod) {
      
      console.log('Next period:', predictions.nextPeriod);
      console.log('Fertile window:', predictions.fertileWindow);
      console.log('Ovulation date:', predictions.ovulation);
    }
  }
  
  
  document.addEventListener('DOMContentLoaded', initApp);