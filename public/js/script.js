// Dátumválasztó inicializálása
flatpickr("#birthday", {
    dateFormat: "Y-m-d",
    maxDate: new Date(),
});

// Form kezelés
const form = document.getElementById('registrationForm');
const progressBar = document.getElementById('progressBar');
let currentQuestion = 1;
const totalQuestions = 5;

// Validációs szabályok
const validators = {
    username: (value) => value.length >= 3 || "A név minimum 3 karakter legyen",
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || "Érvénytelen email cím",
    password: (value) => value.length >= 8 || "A jelszó minimum 8 karakter legyen",
    passwordConfirmation: (value) => {
        const password = document.getElementById('password').value;
        if (!value) return "A jelszó megerősítése kötelező";
        return value === password || "A jelszavak nem egyeznek";
    },
    gender: (value) => value || "Kérjük válasszon nemet",
    height: (value) => {
        if (!value) return "A magasság megadása kötelező";
        const numValue = parseFloat(value);
        return (numValue >= 50 && numValue <= 250) || "A magasság 50 és 250 cm között legyen";
    },
    weight: (value) => {
        if (!value) return "A súly megadása kötelező";
        const numValue = parseFloat(value);
        return (numValue >= 3 && numValue <= 350) || "A súly 3 és 350 kg között legyen";
    },
    exerciseFrequency: (value) => value || "Kérjük válassza ki az aktivitási szintet",
    goal: (value) => value || "Kérjük válassza ki a célját",
    allergy: (value) => value || "Kérjük válasszon egy opciót",
    medAllergies: (value) => value || "Kérjük válasszon egy opciót",
    medications: (value) => value || "Kérjük válasszon egy opciót",
    healthConditions: (value) => value || "Kérjük válasszon egy opciót",
    chronicDisease: (value) => value || "Kérjük válasszon egy opciót",
    terms_checkbox: (checked) => checked || "A felhasználási feltételek elfogadása kötelező",
    data_protection_checkbox: (checked) => checked || "Az adatkezelési tájékoztató elfogadása kötelező"
};

// Léptetés kezelése
document.querySelectorAll('.next-button, .primary-button').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        const currentDiv = document.getElementById(`question${currentQuestion}`);
        
        // Aktuális oldal validálása
        if (validateCurrentPage(currentDiv)) {
            const nextId = button.getAttribute('data-next');
            
            if (nextId === 'summary') {
                showSummary();
            } else if (button.classList.contains('primary-button')) {
                // Itt küldheted el a form-ot
                form.submit();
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
    let isValid = true;
    
    // Először töröljük az összes hibaüzenetet
    const inputs = currentDiv.querySelectorAll('input, select');
    inputs.forEach(input => clearError(input));
    
    if (currentDiv.id === 'question1') {
        // Első oldal validációja
        const requiredFields = ['username', 'email', 'birthday', 'gender', 'password', 'passwordConfirmation'];
        requiredFields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
    } else if (currentDiv.id === 'question2') {
        // Második oldal validációja
        const requiredFields = ['height', 'weight', 'exerciseFrequency', 'goal', 'allergy'];
        requiredFields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
    } else if (currentDiv.id === 'question3') {
        // Harmadik oldal validációja
        const requiredFields = ['medAllergies', 'medications', 'healthConditions', 'chronicDisease'];
        requiredFields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
    } else if (currentDiv.id === 'terms') {
        // Felhasználási feltételek validációja
        if (!validateCheckbox('terms_checkbox')) {
            isValid = false;
        }
        if (!validateCheckbox('data_protection_checkbox')) {
            isValid = false;
        }
    }
    
    return isValid;
}

// Mező validáció
function validateField(input) {
    if (!input) return true; // Ha nem létezik a mező, átugorjuk
    
    const validator = validators[input.id];
    if (validator) {
        const result = validator(input.value);
        if (result !== true) {
            showError(input, result);
            return false;
        }
    } else if (input.required && !input.value) {
        showError(input, "Ez a mező kötelező");
        return false;
    }
    return true;
}

// Checkbox validáció
function validateCheckbox(id) {
    const checkbox = document.getElementById(id);
    if (!checkbox) return true;
    
    const validator = validators[id];
    if (validator) {
        const result = validator(checkbox.checked);
        if (result !== true) {
            showError(checkbox, result);
            return false;
        }
    }
    return true;
}

// Hibaüzenet megjelenítése
function showError(input, message) {
    clearError(input); // Először töröljük a meglévő hibaüzenetet
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    
    if (input.type === 'checkbox') {
        const container = input.closest('.checkbox-container');
        if (container) {
            container.parentNode.insertBefore(errorDiv, container.nextSibling);
        }
    } else {
        input.parentNode.insertBefore(errorDiv, input.nextSibling);
    }
    
    input.classList.add('error');
}

// Hibaüzenet törlése
function clearError(input) {
    if (input.type === 'checkbox') {
        const container = input.closest('.checkbox-container');
        if (container) {
            const errorMessage = container.nextElementSibling;
            if (errorMessage?.classList.contains('error-message')) {
                errorMessage.remove();
            }
        }
    } else {
        const errorMessage = input.nextElementSibling;
        if (errorMessage?.classList.contains('error-message')) {
            errorMessage.remove();
        }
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
        chronicDisease: {
            yes: 'Igen',
            no: 'Nem',
            under_treatment: "Kezelés alatt állok"
        }
    };
    
    return valueMappers[key]?.[value] || value;
}