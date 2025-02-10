// Dátumválasztó inicializálása
flatpickr("#birthday", {
    dateFormat: "Y-m-d",
    maxDate: new Date(),
});

// Form kezelés
const form = document.getElementById('registrationForm');
const progressBar = document.getElementById('progressBar');
let currentQuestion = 1;
const totalQuestions = 4;

// Validációs szabályok
const validators = {
    username: (value) => value.length >= 3 || "A név minimum 3 karakter legyen",
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || "Érvénytelen email cím",
    password: (value) => value.length >= 8 || "A jelszó minimum 8 karakter legyen",
    passwordConfirmation: (value) => {
        const password = document.getElementById('password').value;
        return value === password || "A jelszavak nem egyeznek";
    },
    height: (value) => (value >= 50 && value <= 250) || "A magasság 50 és 250 cm között legyen",
    weight: (value) => (value >= 3 && value <= 350) || "A súly 3 és 350 kg között legyen"
};

// Léptetés kezelése
document.querySelectorAll('.next-button').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const currentDiv = document.getElementById(`question${currentQuestion}`);
        
        // Aktuális oldal validálása
        if (validateCurrentPage(currentDiv)) {
            const nextId = button.getAttribute('data-next');
            
            if (nextId === 'summary') {
                showSummary();
            } else {
                currentDiv.style.display = 'none';
                document.getElementById(nextId).style.display = 'block';
                currentQuestion++;
                updateProgressBar();
            }
        }
    });
});

// Validáció
function validateCurrentPage(currentDiv) {
    const inputs = currentDiv.querySelectorAll('input, select');
    let isValid = true;
    
    inputs.forEach(input => {
        if (input.type === 'checkbox') return;
        
        const validator = validators[input.id];
        if (validator) {
            const result = validator(input.value);
            if (result !== true) {
                showError(input, result);
                isValid = false;
            } else {
                clearError(input);
            }
        } else if (input.required && !input.value) {
            showError(input, "Ez a mező kötelező");
            isValid = false;
        }
    });
    
    return isValid;
}

// Hibaüzenet megjelenítése
function showError(input, message) {
    const existingError = input.nextElementSibling?.classList.contains('error-message');
    if (!existingError) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        input.parentNode.insertBefore(errorDiv, input.nextSibling);
        input.classList.add('error');
    }
}

// Hibaüzenet törlése
function clearError(input) {
    const errorMessage = input.nextElementSibling;
    if (errorMessage?.classList.contains('error-message')) {
        errorMessage.remove();
    }
    input.classList.remove('error');
}

// Progressbar frissítése
function updateProgressBar() {
    const progress = (currentQuestion / totalQuestions) * 100;
    progressBar.style.width = `${progress}%`;
}

// Összegzés megjelenítése
function showSummary() {
    const summaryDiv = document.getElementById('summaryContent');
    const formData = new FormData(form);
    let summaryHTML = '<div class="summary-content">';
    
    // Adatok összegyűjtése (jelszó kihagyásával)
    formData.forEach((value, key) => {
        if (key !== 'password' && key !== 'password_confirmation') {
            summaryHTML += `
                <div class="summary-item">
                    <strong>${formatLabel(key)}:</strong> 
                    <span>${formatValue(key, value)}</span>
                </div>`;
        }
    });
    
    summaryHTML += '</div>';
    summaryDiv.innerHTML = summaryHTML;
    
    document.getElementById('question3').style.display = 'none';
    document.getElementById('summary').style.display = 'block';
    currentQuestion++;
    updateProgressBar();
}

// Címkék formázása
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

// Értékek formázása
function formatValue(key, value) {
    const valueMappers = {
        gender: {
            male: 'Férfi',
            female: 'Nő',
            other: 'Egyéb'
        },
        exerciseFrequency: {
            never: 'Kevés',
            occasionally: 'Normál',
            regularly: 'Magas'
        },
        goal: {
            lose: 'Fogyás',
            monitoring: 'Egészség nyomonkövetése',
            gain_weight: 'Tömegnövelés'
        },
        allergy: {
            yes: 'Van',
            no: 'Nincs'
        },
        medAllergies: {
            yes: 'Van',
            no: 'Nincs',
            not_sure: "Nem biztos"
        },
        medications: {
            yes: 'Szoktam',
            no: 'Nem szoktam',
            occasionally: "Néha"
        },
        healthConditions: {
            yes: 'Igen',
            no: 'Nem',
            previously: "Korábban volt"
        },
        chronicDisease:{
            yes: 'Igen',
            no: 'Nem',
            under_treatment: "Kezelés alatt állok"
        }
    };
    
    return valueMappers[key]?.[value] || value;
}