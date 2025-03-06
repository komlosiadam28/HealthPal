const glucoseCtx = document.getElementById('glucoseChart').getContext('2d');
const glucoseChart = new Chart(glucoseCtx, {
  type: 'line',
  data: {
    labels: ['06:00', '08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00', '22:00'],
    datasets: [{
      label: 'Vércukorszint',
      data: [6, 10, 6, 12, 6, 10, 6, 10, 6],
      borderColor: '#188830',
      backgroundColor: 'rgba(0, 0, 0)',
      borderWidth: 2,
      pointRadius: 2,
      pointBackgroundColor: '#188830',
      fill: false,
      tension: 0.1
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        enabled: true
      }
    },
    scales: {
      y: {
        min: 0,
        max: 15,
        grid: {
          color: 'rgb(0, 0, 0)'
        },
        ticks: {
          color: 'rgb(0, 0, 0)',
          font: {
            size: 15
          }
        }
      },
      x: {
        grid: {
          display: false
        },
        ticks: {
          color: 'rgb(0, 0, 0)',
          font: {
            size: 15
          }
        }
      }
    }
  }
});

const bpCtx = document.getElementById('bloodPressureChart').getContext('2d');
const bloodPressureChart = new Chart(bpCtx, {
  type: 'line',
  data: {
    labels: ['01.16', '01.17', '01.18', '01.19', '01.20'],
    datasets: [{
      label: 'Vérnyomás',
      data: [110, 125, 140, 135, 140],
      borderColor: '#ee0000',
      backgroundColor: 'rgba(239, 68, 68, 0.1)',
      borderWidth: 2,
      pointRadius: 4,
      pointBackgroundColor: '#ee0000',
      fill: false,
      tension: 0.1
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      }
    },
    scales: {
      y: {
        min: 100,
        max: 160,
        grid: {
          color: 'rgb(0, 0, 0)'
        },
        ticks: {
          color: 'rgb(0, 0, 0)',
          font: {
            size: 18
          }
        }
      },
      x: {
        grid: {
          display: false
        },
        ticks: {
          color: 'rgb(0, 0, 0)',
          font: {
            size: 10
          }
        }
      }
    }
  }
});