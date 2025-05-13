// Add this line at the top of your file (outside of any objects or functions)
let currentQuestion = 1;

const EventHandlers = {
    initializeInputFields: function(inputFields) {
        inputFields.forEach(input => {
            if (input.type !== 'checkbox') {
                const validator = ValidationManager.validators[input.id];
                input.addEventListener('blur', function() {
                    ValidationManager.validateField(this);
                });
                
                input.addEventListener('input', function() {
                    if (input.classList.contains('border-red-500')) {
                        ValidationManager.validateField(this);
                    }
                });
                if (validator && validator.example && !input.placeholder) {
                    input.placeholder = validator.example;
                }
            }
        });
    },

    initializeButtonHandlers: function() {
        document.querySelectorAll('.next-button').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const currentDiv = button.closest('.question');
                if (ValidationManager.validateCurrentPage(currentDiv)) {
                    const nextId = button.getAttribute('data-next');
                    if (nextId === 'summary') {
                        FormManager.showSummary(document.getElementById('registrationForm'), document.getElementById('progressBar'));
                    } else if (nextId === 'terms') {
                        document.getElementById('summary').style.display = 'none';
                        document.getElementById('terms').style.display = 'block';
                        currentQuestion++;
                        UIManager.updateProgressBar(currentQuestion, 5, document.getElementById('progressBar'));
                    } else {
                        UIManager.fadeOut(currentDiv, function() {
                            currentDiv.style.display = 'none';
                            const nextDiv = document.getElementById(nextId);
                            nextDiv.style.display = 'block';
                            UIManager.fadeIn(nextDiv);
                            currentQuestion++;
                            UIManager.updateProgressBar(currentQuestion, 5, document.getElementById('progressBar'));
                        });
                    }
                }
            });
        });
    },

    initializeFormSubmission: function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const requiredCheckboxes = document.querySelectorAll('input[type="checkbox"][required]');
            let allChecked = true;
            
            requiredCheckboxes.forEach(checkbox => {
                if (!checkbox.checked) {
                    UIManager.showError(checkbox, "Ezt el kell fogadnod a regisztrációhoz");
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
                        FormManager.resetSubmitButton(submitButton);
                        alert('Sikeres regisztráció!');
                    }
                })
                .catch(error => {
                    FormManager.resetSubmitButton(submitButton);
                    alert(error.message);
                });
            }
        });
    }
};