flatpickr("#birthday", {
    dateFormat: "Y-m-d",
    maxDate: new Date(),
    minDate: new Date(new Date().setFullYear(new Date().getFullYear() - 120))
});
const form = document.getElementById('registrationForm');
const progressBar = document.getElementById('progressBar');
let currentQuestion = 1;
const totalQuestions = 5;
const validators = {
    username: (value) => value.length >= 3 || "A név minimum 3 karakter legyen",
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || "Érvénytelen email cím",
    password: (value) => value.length >= 8 || "A jelszó minimum 8 karakter legyen",
    passwordConfirmation: (value) => {
        const password = document.getElementById('password').value;
        return value === password || "A jelszavak nem egyeznek";
    },
    birthday: (value) => {
        if (value.trim() === "" || value.trim() === "Mikor születtél?") {
            return "Ez a mező kötelező";
        }
        
        const birthDate = new Date(value);
        const today = new Date();
        const age = today.getFullYear() - birthDate.getFullYear();
        
        return (age <= 120 && age >= 0) || "A megadott életkor nem lehet több 120 évnél";
    },
    
    height: (value) => {
        const height = parseInt(value);
        return (height >= 40 && height <= 250) || "A magasság 40 és 250 cm között legyen";
    },
    weight: (value) => {
        const heightInput = document.getElementById('height');
        const heightValue = heightInput ? heightInput.value : null;

        if(!heightValue) {
            return "";
        }
    
        if (parseInt(heightValue) < 40 || parseInt(heightValue) > 250) {
            return true;
        }
    
        const weight = parseInt(value);
        return (weight >= 3 && weight <= 350) || "A súly 3 és 350 kg között legyen";
    }
    
};
document.querySelectorAll('.next-button').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const currentDiv = button.closest('.question');
        if (validateCurrentPage(currentDiv)) {
            const nextId = button.getAttribute('data-next');
            if (nextId === 'summary') {
                showSummary();
            } else if (nextId === 'terms') {
                document.getElementById('summary').style.display = 'none';
                document.getElementById('terms').style.display = 'block';
                currentQuestion++;
                updateProgressBar();
            } else {
                currentDiv.style.display = 'none';
                document.getElementById(nextId).style.display = 'block';
                currentQuestion++;
                updateProgressBar();
            }
        }
    });
});
form.addEventListener('submit', (e) => {
    e.preventDefault();
    const termsDiv = document.getElementById('terms'); 
    if (validateCurrentPage(termsDiv)) {
        console.log('Form submitted successfully!');
    }
});
function validateCurrentPage(currentDiv) {
    const inputs = currentDiv.querySelectorAll('input, select');
    let isValid = true;
    inputs.forEach(input => {
        if (input.name === 'newsletter') return;
        if (input.type === 'checkbox' && input.required && !input.checked) {
            showError(input, "Ezt el kell fogadnod a folytatáshoz");
            isValid = false;
            return;
        }
        const validator = validators[input.id];
        if (validator) {
            const result = validator(input.value);
            if (result !== true) {
                // Csak akkor jelenítjük meg a hibát, ha a dátum nem üres és nem is hibás
                if (input.id === 'birthday' && input.value.trim() === '') {
                    clearError(input);
                } else {
                    showError(input, result);
                    isValid = false;
                }
            } else {
                clearError(input);
            }
        } else if (input.required && !input.value) {
            showError(input, "Ez a mező kötelező");
            isValid = false;
        } else {
            clearError(input);
        }
    });
    return isValid;
}
function showError(input, message) {
    clearError(input);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = 'red';
    errorDiv.style.fontSize = '12px';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = message;
    input.parentNode.insertBefore(errorDiv, input.nextSibling);
    input.style.borderColor = 'red';
}
function clearError(input) {
    const errorMessage = input.nextElementSibling;
    if (errorMessage?.classList.contains('error-message')) {
        errorMessage.remove();
    }
    input.style.borderColor = '';
}
function updateProgressBar() {
    const progress = (currentQuestion / totalQuestions) * 100;
    progressBar.style.width = `${progress}%`;
}
function showSummary() {
    const summaryDiv = document.getElementById('summaryContent');
    const formData = new FormData(form);
    let summaryHTML = '';
    formData.forEach((value, key) => {
        if (key !== 'password' && key !== 'passwordConfirmation') {
            summaryHTML += `
                <div class="summary-item">
                    <strong>${formatLabel(key)}:</strong> 
                    <span>${formatValue(key, value)}</span>
                </div>`;
        }
    });
    summaryDiv.innerHTML = summaryHTML;
    document.getElementById('question3').style.display = 'none';
    document.getElementById('summary').style.display = 'block';
    currentQuestion++;
    updateProgressBar();
}
function formatLabel(key) {
    const labels = {
        username: 'Teljes név',
        email: 'Email cím',
        birthday: 'Születési dátum',
        gender: 'Nem',
        height: 'Magasság',
        weight: 'Testsúly',
        exerciseFrequency: 'Aktivitási szint',
        goal: 'Cél',
        allergy: 'Allergia',
        medAllergies: 'Gyógyszerallergia',
        medications: 'Gyógyszerszedés',
        healthConditions: 'Egészségügyi problémák',
        chronicDisease: 'Krónikus betegség'
    };
    return labels[key] || key;
}
function formatValue(key, value) {
    const valueMappers = {
        gender: {
            male: 'Férfi',
            female: 'Nő',
            other: 'Egyéb'
        },
        exerciseFrequency: {
            never: 'Kevés (ülő munka)',
            occasionally: 'Normál (pl. tanár)',
            regularly: 'Magas (napi sportolás)'
        },
        goal: {
            lose: 'Fogyni szeretnék',
            monitoring: 'Egészség nyomon követése',
            gain_weight: 'Tömeget szeretnék növelni'
        }
    };
    const commonResponses = {
        yes: 'Igen',
        no: 'Nem',
        not_sure: 'Nem tudom',
        occasionally: 'Alkalmanként',
        previously: 'Korábban volt',
        under_treatment: 'Kezelés alatt'
    };
    if (key === 'height') return `${value} cm`;
    if (key === 'weight') return `${value} kg`;

    return valueMappers[key]?.[value] || commonResponses[value] || value;
}

function updateClock() {
    const now = new Date();
    
    let hours = now.getHours();
    const minutes = now.getMinutes();
    const seconds = now.getSeconds();

    const ampm = hours >= 12 ? 'PM.' : 'AM.';
    hours = hours % 12;
    hours = hours ? hours : 12;

    const formattedMinutes = minutes < 10 ? '0' + minutes : minutes;

    document.getElementById('time').textContent = `${hours}:${formattedMinutes}`;
    document.getElementById('am-pm').textContent = ampm;
}

setInterval(updateClock, 1000);

updateClock();

const dropdownButton = document.getElementById('dropdownButton');
const dropdownMenu = document.querySelector('.dropdown-menu');

dropdownButton.addEventListener('click', () => {
    dropdownMenu.classList.toggle('show');
});

const subMenu = document.querySelector('.sub-menu');

dropdownMenu.addEventListener('mouseover', () => {
    subMenu.style.display = 'block';
});

dropdownMenu.addEventListener('mouseout', () => {
    subMenu.style.display = 'none';
});
