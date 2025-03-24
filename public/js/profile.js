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
    datasets: [
      {
        label: 'Szisztolés',
        data: [140, 145, 135, 150, 155],
        borderColor: '#ef4444',
        backgroundColor: 'rgba(239, 68, 68, 0.1)',
        tension: 0.3,
        pointBackgroundColor: '#ef4444',
        pointRadius: 4,
        borderWidth: 2,
        fill: true
      },
      {
        label: 'Diasztolés',
        data: [90, 95, 85, 95, 98],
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
        display: true,
        position: 'top',
        labels: {
          font: {
            size: 10
          },
          boxWidth: 12
        }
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
});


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

document.addEventListener('DOMContentLoaded', function () {
  const bubblesContainer = document.getElementById('bubbles');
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




  const bpCanvas = document.getElementById('bloodPressureChart');
  if (bpCanvas && typeof Chart !== 'undefined') {

    const dates = ['01.01', '01.05', '01.10', '01.15', '01.20'];
    const systolic = [140, 148, 153, 145, 155];
    const diastolic = [90, 95, 92, 94, 97];

    const bpChart = new Chart(bpCanvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: dates,
        datasets: [
          {
            label: 'Szisztolés',
            data: systolic,
            borderColor: '#047857',
            backgroundColor: 'rgba(4, 120, 87, 0.1)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
          },
          {
            label: 'Diasztolés',
            data: diastolic,
            borderColor: '#34d399',
            backgroundColor: 'rgba(52, 211, 153, 0.1)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: false,
            min: 50,
            grid: {
              color: 'rgba(4, 120, 87, 0.1)'
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        },
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            mode: 'index',
            intersect: false
          }
        }
      }
    });
  }
});

async function getUserData() {
  try {
    const response = await fetch('/profil/getProfilAdatok');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const data = await response.json();
    const userData = data.data;
    
    document.querySelector('.magassag').textContent = `${userData.user_height} cm`;
  } catch (error) {
    console.error('Hiba történt:', error);
  }
}
getUserData();

async function getWeightData() {
  try {
    const response = await fetch('/suly');
    if (!response.ok) {
      throw new Error('Hálózati hiba történt');
    }
    const data = await response.json();
    const weightData = data.data[0];
    
    document.querySelector('.suly').textContent = `${weightData.user_weight_weight} kg`;
  } catch (error) {
    console.error('Hiba történt:', error);
  }
}
getWeightData();
