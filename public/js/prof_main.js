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