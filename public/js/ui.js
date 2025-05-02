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