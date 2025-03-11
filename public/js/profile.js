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

const initGlucoseChart = () => {
  const glucoseCtx = document.getElementById('glucoseChart');
  if (!glucoseCtx) return;
  
  const data = {
    labels: ['04:00', '08:00', '11:00', '12:00', '14:00', '16:00', '18:00', '20:00'],
    datasets: [
      {
        label: 'Mért érték',
        data: [5.5, 7.2, 8.5, 6.8, 7.5, 6.2, 7.8, 5.9],
        borderColor: '#047857',
        backgroundColor: 'rgba(4, 120, 87, 0.1)',
        tension: 0.3,
        pointBackgroundColor: '#047857',
        pointRadius: 4,
        borderWidth: 2,
        fill: true
      },
      {
        label: 'Célérték',
        data: [6.0, 6.0, 6.0, 6.0, 6.0, 6.0, 6.0, 6.0],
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
        padding: 8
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
};

const initBloodPressureChart = () => {
  const bpCtx = document.getElementById('bloodPressureChart');
  if (!bpCtx) return;
  
  const data = {
    labels: ['01.16', '01.17', '01.18', '01.19', '01.20'],
    datasets: [{
      label: 'Szisztolés',
      data: [140, 145, 135, 150, 155],
      borderColor: '#ef4444',
      backgroundColor: 'rgba(239, 68, 68, 0.1)',
      tension: 0.3,
      pointBackgroundColor: '#ef4444',
      pointRadius: 4,
      borderWidth: 2,
      fill: true
    }]
  };

  const options = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      y: {
        min: 100,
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
        padding: 8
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
    item.addEventListener('click', (e) => {
      e.preventDefault();
      document.querySelectorAll('.menu-item.active').forEach(active => {
        active.classList.remove('active');
      });
      item.classList.add('active');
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

document.addEventListener('DOMContentLoaded', () => {
  initProgressRing();
  initGlucoseChart();
  initBloodPressureChart();
  initCalendar();
  initMenu();
  initCardAnimations();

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