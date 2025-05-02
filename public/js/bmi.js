let userHeight = 0;
let userWeight = 0;

function calculateBMI(weight, height) {
  const heightInMeters = height / 100;
  return (weight / (heightInMeters * heightInMeters)).toFixed(2);
}

function updateBMI() {
  if (userHeight > 0 && userWeight > 0) {
    const bmi = calculateBMI(userWeight, userHeight);
    const bmiElement = document.querySelector('.card .text-center:nth-child(3) p:nth-child(2)');
    if (bmiElement) {
      bmiElement.textContent = bmi;
    }
  }
}