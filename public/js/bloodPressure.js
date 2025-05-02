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