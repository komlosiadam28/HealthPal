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
  
  window.initProgressRing = function() {
    const circle = document.querySelector('.progress-ring__circle');
    if (!circle) return;
  
    const radius = circle.r.baseVal.value;
    const circumference = radius * 2 * Math.PI;
  
    circle.style.strokeDasharray = `${circumference} ${circumference}`;
    circle.style.strokeDashoffset = `${circumference}`;
  };