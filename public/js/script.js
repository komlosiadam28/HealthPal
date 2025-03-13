document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const progressBar = document.getElementById('progressBar');
    const inputFields = document.querySelectorAll('input, select');
    
    let currentQuestion = 1;
    const totalQuestions = 5;
    initializeDatePicker();
    const validators = {
        username: {
            validate: (value) => value.length >= 3 || "A név minimum 3 karakter legyen",
            example: "Pl. Kovács János"
        },
        email: {
            validate: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || "Érvénytelen email cím",
            example: "Pl. pelda@email.hu"
        },
        password: {
            validate: (value) => value.length >= 8 || "A jelszó minimum 8 karakter legyen",
            example: "Min. 8 karakter"
        },
        passwordConfirmation: {
            validate: (value) => {
                const password = document.getElementById('password').value;
                return value === password || "A jelszavak nem egyeznek";
            },
            example: "Jelszó ismét"
        },
        birthday: {
            validate: (value) => {
                if (value.trim() === "" || value.trim() === "Mikor születtél?") {
                    return "Ez a mező kötelező";
                }
                
                const birthDate = new Date(value);
                const today = new Date();
                const age = today.getFullYear() - birthDate.getFullYear();
                
                return (age <= 120 && age >= 0) || "A megadott életkor nem lehet több 120 évnél";
            },
            example: "Pl. 1990-01-01"
        },
        height: {
            validate: (value) => {
                if (!value) return true; 
                const height = parseInt(value);
                return (height >= 40 && height <= 250) || "A magasság 40 és 250 cm között legyen";
            },
            example: "Pl. 170 cm"
        },
        weight: {
            validate: (value) => {
                if (!value) return true; 
                
                const heightInput = document.getElementById('height');
                const heightValue = heightInput ? heightInput.value : null;

                if(!heightValue) {
                    return true;
                }
            
                if (parseInt(heightValue) < 40 || parseInt(heightValue) > 250) {
                    return true;
                }
            
                const weight = parseInt(value);
                return (weight >= 3 && weight <= 350) || "A súly 3 és 350 kg között legyen";
            },
            example: "Pl. 70 kg"
        }
    };
    initializeInputFields();
    initializeButtonHandlers();
    initializeFormSubmission();
    updateProgressBar();
    addAnimationStyles(); 
    function initializeDatePicker() {
        if (typeof flatpickr === 'function') {
            flatpickr("#birthday", {
                dateFormat: "Y-m-d",
                maxDate: new Date(),
                minDate: new Date(new Date().setFullYear(new Date().getFullYear() - 120)),
                onOpen: function() {
                    document.getElementById('birthday').classList.add('focus:ring-2', 'focus:ring-green-500');
                },
                onClose: function() {
                    document.getElementById('birthday').classList.remove('focus:ring-2', 'focus:ring-green-500');
                    validateField(document.getElementById('birthday'));
                }
            });
        } else {
            const birthdayInput = document.getElementById('birthday');
            birthdayInput.addEventListener('focus', function() {
                if (this.value === 'Mikor születtél?') {
                    this.value = '';
                    this.type = 'date';
                }
            });
            birthdayInput.addEventListener('blur', function() {
                validateField(this);
            });
        }
    }
    
    function initializeInputFields() {
        inputFields.forEach(input => {
            if (input.type !== 'checkbox') {
                const validator = validators[input.id];
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    if (input.classList.contains('border-red-500')) {
                        validateField(this);
                    }
                });
                if (validator && validator.example && !input.placeholder) {
                    input.placeholder = validator.example;
                }
            }
        });
    }


    
    function initializeButtonHandlers() {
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
                        fadeOut(currentDiv, function() {
                            currentDiv.style.display = 'none';
                            const nextDiv = document.getElementById(nextId);
                            nextDiv.style.display = 'block';
                            fadeIn(nextDiv);
                            currentQuestion++;
                            updateProgressBar();
                        });
                    }
                }
            });
        });
    }
    
    function initializeFormSubmission() {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const requiredCheckboxes = document.querySelectorAll('input[type="checkbox"][required]');
            let allChecked = true;
            
            requiredCheckboxes.forEach(checkbox => {
                if (!checkbox.checked) {
                    showError(checkbox, "Ezt el kell fogadnod a regisztrációhoz");
                    allChecked = false;
                }
            });
            
            if (allChecked) {
                const submitButton = document.querySelector('button[type="submit"]');
                submitButton.disabled = true;
                submitButton.textContent = 'Feldolgozás...';
                submitButton.classList.add('bg-gray-400');
                submitButton.classList.remove('bg-gradient-to-r', 'from-green-600', 'to-emerald-500', 'hover:from-green-700', 'hover:to-emerald-600');
                const formData = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        return response.text();
                    }
                    throw new Error('Hiba történt a regisztráció során');
                })
                .then(data => {
                    if (data.includes('Sikeres regisztráció')) {
                        window.location.href = '/bejelentkezes';
                    } else {
                        resetSubmitButton(submitButton);
                        alert('Sikeres regisztráció!');
                    }
                })
                .catch(error => {
                    resetSubmitButton(submitButton);
                    alert(error.message);
                });
            }
        });
    }
    function resetSubmitButton(button) {
        button.disabled = false;
        button.textContent = 'Regisztráció';
        button.classList.remove('bg-gray-400');
        button.classList.add('bg-gradient-to-r', 'from-green-600', 'to-emerald-500', 'hover:from-green-700', 'hover:to-emerald-600');
    }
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
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    function validateField(input) {
        const validator = validators[input.id];
        if (!input.required && !input.value.trim()) {
            clearError(input);
            return true;
        }
        if (input.required && !input.value.trim()) {
            showError(input, "Ez a mező kötelező");
            return false;
        }
        if (validator) {
            const result = validator.validate(input.value);
            if (result !== true) {
                if (input.id === 'birthday' && input.value.trim() === '') {
                    clearError(input);
                    return true;
                } else {
                    showError(input, result);
                    showExample(input, validator.example);
                    return false;
                }
            } else {
                clearError(input);
                return true;
            }
        }
        
        clearError(input);
        return true;
    }
    function showError(input, message) {
        clearError(input);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message text-red-500 text-xs mt-1 ml-1 animate-fadeIn';
        errorDiv.textContent = message;
        
        input.parentNode.insertBefore(errorDiv, input.nextSibling);
        input.classList.add('border-red-500');
        input.classList.remove('border-gray-300', 'focus:ring-green-500');
        input.classList.add('focus:ring-red-500');
        input.classList.add('animate-shake');
        setTimeout(() => {
            input.classList.remove('animate-shake');
        }, 500);
    }
    function showExample(input, example) {
        if (!example || input.value.trim() !== '') return;
        if (!input.dataset.originalPlaceholder) {
            input.dataset.originalPlaceholder = input.placeholder || '';
        }
        input.placeholder = example;
        input.classList.add('placeholder-red-400');
    }
    function clearError(input) {
        const parent = input.parentNode;
        const errorMessages = parent.querySelectorAll('.error-message');
        errorMessages.forEach(msg => msg.remove());
        if (input.dataset.originalPlaceholder && input.classList.contains('placeholder-red-400')) {
            input.placeholder = input.dataset.originalPlaceholder;
            input.classList.remove('placeholder-red-400');
        }
        
        input.classList.remove('border-red-500', 'focus:ring-red-500');
        input.classList.add('border-gray-300', 'focus:ring-green-500');
    }
    function updateProgressBar() {
        const progress = (currentQuestion / totalQuestions) * 100;
        progressBar.style.width = `${progress}%`;
        if (progress < 33) {
            progressBar.classList.remove('bg-green-500', 'bg-yellow-500');
            progressBar.classList.add('bg-green-600');
        } else if (progress < 66) {
            progressBar.classList.remove('bg-green-600', 'bg-green-500');
            progressBar.classList.add('bg-yellow-500');
        } else {
            progressBar.classList.remove('bg-green-600', 'bg-yellow-500');
            progressBar.classList.add('bg-green-500');
        }
    }
    function showSummary() {
        const summaryDiv = document.getElementById('summaryContent');
        const formData = new FormData(form);
        let summaryHTML = '<div class="space-y-3">';
        const categories = {
            'Személyes adatok': ['username', 'email', 'birthday', 'gender'],
            'Fizikai adatok': ['height', 'weight', 'exerciseFrequency'],
            'Célok': ['goal'],
            'Egészségügyi információk': ['allergy', 'medAllergies', 'medications', 'healthConditions', 'chronicDisease']
        };
        for (const [category, fields] of Object.entries(categories)) {
            let categoryContent = '';
            
            fields.forEach(key => {
                const value = formData.get(key);
                if (value && key !== 'password' && key !== 'passwordConfirmation') {
                    categoryContent += `
                        <div class="flex justify-between py-1 border-b border-gray-100">
                            <span class="text-gray-600">${formatLabel(key)}</span>
                            <span class="font-medium">${formatValue(key, value)}</span>
                        </div>`;
                }
            });
            
            if (categoryContent) {
                summaryHTML += `
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <h3 class="text-lg font-medium text-gray-800 mb-2">${category}</h3>
                        ${categoryContent}
                    </div>`;
            }
        }
        
        summaryHTML += '</div>';
        summaryDiv.innerHTML = summaryHTML;
        
        fadeOut(document.getElementById('question3'), function() {
            document.getElementById('question3').style.display = 'none';
            const summaryElement = document.getElementById('summary');
            summaryElement.style.display = 'block';
            fadeIn(summaryElement);
            currentQuestion++;
            updateProgressBar();
        });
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
    function fadeOut(element, callback) {
        element.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => {
            if (callback) callback();
        }, 300);
    }
    
    function fadeIn(element) {
        element.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => {
            element.classList.remove('opacity-0');
        }, 10);
    }
    function addAnimationStyles() {
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                50% { transform: translateX(5px); }
                75% { transform: translateX(-5px); }
            }
            .animate-shake {
                animation: shake 0.5s ease-in-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            .animate-fadeIn {
                animation: fadeIn 0.3s ease-in-out;
            }
            .placeholder-red-400::placeholder {
                color: rgb(248 113 113);
            }
        `;
        document.head.appendChild(style);
    }
});
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.perspective-1000 > div');

    cards.forEach(card => {
        card.addEventListener('click', function() {
            this.classList.toggle('rotate-y-180');
        });
    });
});