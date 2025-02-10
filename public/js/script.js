import formDatas from "./formDatas.js";
import FormData from "./FormData.js";

document.addEventListener('DOMContentLoaded', async function () {
    const form = document.getElementById('registrationForm');
    const totalQuestions = 5;
    let currentQuestionIndex = 0;

    var fields = [];
    for (var i = 0; i < formDatas.length; i++) {
        var data = new FormData(formDatas[i].id, formDatas[i].label, formDatas[i].validate, formDatas[i].errorMessage);
        fields.push(data);
    }
    const nextButtons = document.querySelectorAll('.next-button');
    const progressBar = document.getElementById('progressBar');

    function updateProgressBar() {
        const progressPercentage = ((currentQuestionIndex + 1) / totalQuestions) * 100;
        progressBar.style.width = `${progressPercentage}%`;
    }

    function showQuestion(currentQuestion, nextQuestionId) {
        currentQuestion.style.display = 'none';
        const nextQuestion = document.getElementById(nextQuestionId);
        if (nextQuestion) {
            nextQuestion.style.display = 'block';
        }
    }
    function validateCurrentSection(currentQuestion) {
        const inputs = currentQuestion.querySelectorAll('input');
        const selects = currentQuestion.querySelectorAll('select')
        let allValid = true;

        currentQuestion.querySelectorAll('.error-message').forEach(msg => msg.remove());

        inputs.forEach(input => {
            if (!input.validity.valid) {
                allValid = false;
                showError(input, getError(input));
            }
        });
        selects.forEach(select => {
            if (!select.validity.valid) {
                allValid = false;
                showError(select, getError(select));
            }
        });

        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('passwordConfirmation').value;
        if (password && confirmPassword && password !== confirmPassword) {
            allValid = false;
            showError(document.getElementById('passwordConfirmation'), "A jelszavak nem egyeznek.");
        }

        return allValid;
    }


    function showError(input, errorMessage) {
        input.classList.add('error');
        const existingError = input.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        const errorElement = document.createElement('a');
        errorElement.classList.add('error-message');
        errorElement.textContent = errorMessage;
        input.parentNode.insertBefore(errorElement, input.nextSibling);
    }

    function getError(input) {
        for (var i = 0; i < fields.length; i++) {
            if (fields[i].getId() === input.id) {
                return fields[i].getErrorMessage();
            }
        }
    }

    nextButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            const currentQuestion = this.closest('.question');

            if (validateCurrentSection(currentQuestion)) {
                const nextQuestionId = this.getAttribute('data-next');

                if (nextQuestionId === 'summary') {
                    displaySummary();
                }

                showQuestion(currentQuestion, nextQuestionId);
                currentQuestionIndex++;
                updateProgressBar();
            }
        });
    });

    function displaySummary() {
        const summaryContent = document.getElementById('summaryContent');
        summaryContent.innerHTML = '';
        const questions = ['question1', 'question2', 'question3'];

        questions.forEach(questionId => {
            const question = document.getElementById(questionId);
            const inputs = question.querySelectorAll('input');
            const selects = question.querySelectorAll('select');

            inputs.forEach(input => {
                fields.forEach(field => {
                    if (input.id && input.value && input.id !== 'password' && input.id !== 'passwordConfirmation') {
                        if (input.id == field.getId()) {
                            const entry = document.createElement('p');
                            entry.innerHTML = `<strong>${field.getLabel()}:</strong> ${input.value}`;
                            summaryContent.appendChild(entry);
                        }
                    }
                });
            });
            selects.forEach(select => {
                fields.forEach(field => {
                    if (select.id && select.value) {
                        if (select.id == field.getId()) {
                        const entry = document.createElement('p');
                        entry.innerHTML = `<strong>${field.getLabel()}:</strong> ${select.value}`;
                        summaryContent.appendChild(entry);
                        }
                    }
                });
            });
        });
    }

    const termsCheckbox = document.getElementById('terms_checkbox');
    const dataProtectionCheckbox = document.getElementById('data_protection_checkbox');

    form.addEventListener('submit', function (event) {
        if (!termsCheckbox.checked || !dataProtectionCheckbox.checked) {
            event.preventDefault();

            if (!termsCheckbox.checked) {
                termsCheckbox.setCustomValidity('Kérjük, fogadja el a felhasználási feltételeket');
                termsCheckbox.reportValidity();
            }

            if (!dataProtectionCheckbox.checked) {
                dataProtectionCheckbox.setCustomValidity('Kérjük, fogadja el az adatkezelési tájékoztatót');
                dataProtectionCheckbox.reportValidity();
            }
        }
    });

    termsCheckbox.addEventListener('change', () => termsCheckbox.setCustomValidity(''));
    dataProtectionCheckbox.addEventListener('change', () => dataProtectionCheckbox.setCustomValidity(''));

    flatpickr("#birthday", {
        dateFormat: "Y-m-d",
        allowInput: true
    });
});
