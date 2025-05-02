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