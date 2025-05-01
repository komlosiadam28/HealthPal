document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const progressBar = document.getElementById('progressBar');
    const inputFields = document.querySelectorAll('input, select');
    
    let currentQuestion = 1;
    const totalQuestions = 5;
    

    ValidationManager.initializeDatePicker();
    UIManager.addAnimationStyles();
    EventHandlers.initializeInputFields(inputFields);
    EventHandlers.initializeButtonHandlers();
    EventHandlers.initializeFormSubmission(form);
    UIManager.updateProgressBar(currentQuestion, totalQuestions, progressBar);
    

    const cards = document.querySelectorAll('.perspective-1000 > div');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            this.classList.toggle('rotate-y-180');
        });
    });
});