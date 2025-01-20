document
  .getElementById("dropdownButton")
  .addEventListener("click", function () {
    const dropdownMenu = this.nextElementSibling;
    dropdownMenu.classList.toggle("show");
  });
flatpickr("#birthday", {
  dateFormat: "Y-m-d",
  allowInput: true,
});

const totalQuestions = 5;
let currentQuestionIndex = 0;

document.querySelectorAll(".next-button").forEach((button) => {
  button.addEventListener("click", function () {
    const currentQuestion = this.closest(".question");
    const nextQuestionId = this.getAttribute("data-next");
    const nextQuestion = document.getElementById(nextQuestionId);

    currentQuestion.style.display = "none";
    nextQuestion.style.display = "block";

    currentQuestionIndex++;
    updateProgressBar();

    if (nextQuestionId === "summary") {
      const username = document.getElementById("username").value;
      const email = document.getElementById("email").value;
      const birthday = document.getElementById("birthday").value;
      const gender = document.getElementById("gender").value;
      const password = document.getElementById("password").value;
      const favoriteFood = document.getElementById("favoriteFood").value;
      const hobby = document.getElementById("hobby").value;
      const exerciseFrequency =
        document.getElementById("exerciseFrequency").value;
      const sleepHours = document.getElementById("sleepHours").value;
      const smoking = document.getElementById("smoking").value;
      const allergies = document.getElementById("allergies").value;
      const medications = document.getElementById("medications").value;
      const healthConditions =
        document.getElementById("healthConditions").value;
      const doctorContact = document.getElementById("doctorContact").value;

      document.getElementById("summaryContent").innerHTML = `
                <strong>Név:</strong> ${username}<br>
                <strong>E-mail:</strong> ${email}<br>
                <strong>Születési dátum:</strong> ${birthday}<br>
                <strong>Nem:</strong> ${gender}<br>
                     <strong>Jelszó:</strong> ${password}<br>
                <strong>Kedvenc étel:</strong> ${favoriteFood}<br>
                <strong>Hobbi:</strong> ${hobby}<br>
                <strong>Milyen gyakran sportolsz:</strong> ${exerciseFrequency}<br>
                <strong>Átlagos alvás órák:</strong> ${sleepHours}<br>
                <strong>Dohányzol:</strong> ${smoking}<br>
                <strong>Allergiák:</strong> ${allergies}<br>
                <strong>Gyógyszerek:</strong> ${medications}<br>
                <strong>Egészségügyi problémák:</strong> ${healthConditions}<br>
                <strong>Orvos neve és elérhetősége:</strong> ${doctorContact}<br>
            `;
    }
  });
});

function updateProgressBar() {
  const progressBar = document.getElementById("progressBar");
  const progressText = document.getElementById("progressText");
  const progressPercentage =
    ((currentQuestionIndex + 1) / totalQuestions) * 100;

  progressBar.style.width = `${progressPercentage}%`;
  progressText.textContent = `${Math.round(progressPercentage)}% kész`;
}

function updateCurrentTime() {
  const currentTimeElement = document.getElementById("current-time");
  const now = new Date();
  const hours = now.getHours();
  const minutes = now.getMinutes();

  const displayHours = (hours % 12 || 12).toString().padStart(2, "0");
  const displayMinutes = minutes.toString().padStart(2, "0");
  const amPm = hours >= 12 ? "PM" : "AM";

  currentTimeElement.innerHTML = `<span id="time">${displayHours}:${displayMinutes}</span><span id="am-pm">${amPm}</span>`;
}

setInterval(updateCurrentTime, 1000);

updateCurrentTime();
