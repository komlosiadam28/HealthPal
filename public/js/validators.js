
const ValidationManager = {
    validators: {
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
    },

    initializeDatePicker: function() {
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
                    ValidationManager.validateField(document.getElementById('birthday'));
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
                ValidationManager.validateField(this);
            });
        }
    },

    validateField: function(input) {
        const validator = this.validators[input.id];
        if (!input.required && !input.value.trim()) {
            UIManager.clearError(input);
            return true;
        }
        if (input.required && !input.value.trim()) {
            UIManager.showError(input, "Ez a mező kötelező");
            return false;
        }
        if (validator) {
            const result = validator.validate(input.value);
            if (result !== true) {
                if (input.id === 'birthday' && input.value.trim() === '') {
                    UIManager.clearError(input);
                    return true;
                } else {
                    UIManager.showError(input, result);
                    UIManager.showExample(input, validator.example);
                    return false;
                }
            } else {
                UIManager.clearError(input);
                return true;
            }
        }
        
        UIManager.clearError(input);
        return true;
    },

    validateCurrentPage: function(currentDiv) {
        const inputs = currentDiv.querySelectorAll('input, select');
        let isValid = true;
        
        inputs.forEach(input => {
            if (input.name === 'newsletter') return;
            if (input.type === 'checkbox' && input.required && !input.checked) {
                UIManager.showError(input, "Ezt el kell fogadnod a folytatáshoz");
                isValid = false;
                return;
            }
            if (!this.validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
};