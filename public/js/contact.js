document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    const formElements = {
      name: document.getElementById('name'),
      email: document.getElementById('email'),
      subject: document.getElementById('subject'),
      message: document.getElementById('message')
    };
    
    contactForm.addEventListener('submit', handleFormSubmit);
    setupInputListeners();
    
    function handleFormSubmit(event) {
      event.preventDefault();
      resetValidationState();
      
      const validationResults = validateForm();
      
      if (validationResults.isValid) {
        submitForm();
      }
    }
    
    function validateForm() {
      let isValid = true;
      if (!isFieldValid(formElements.name, 'nameError')) isValid = false;
      if (!isEmailValid(formElements.email, 'emailError')) isValid = false;
      if (!isFieldValid(formElements.subject, 'subjectError')) isValid = false;
      if (!isFieldValid(formElements.message, 'messageError')) isValid = false;
      
      return { isValid };
    }
    
    function isFieldValid(field, errorId) {
      if (!field.value.trim()) {
        markFieldAsInvalid(field, errorId);
        return false;
      }
      return true;
    }
    
    function isEmailValid(emailField, errorId) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (!emailField.value.trim() || !emailRegex.test(emailField.value)) {
        markFieldAsInvalid(emailField, errorId);
        return false;
      }
      return true;
    }
    
    function markFieldAsInvalid(field, errorId) {
      field.classList.add('border-red-500');
      showErrorMessage(errorId);
    }
    
    function showErrorMessage(errorId) {
      const errorElement = document.getElementById(errorId);
      errorElement.classList.remove('hidden');
    }
    
    function resetValidationState() {
      document.querySelectorAll('[id$="Error"]').forEach(element => {
        element.classList.add('hidden');
      });
      Object.values(formElements).forEach(element => {
        element.classList.remove('border-red-500');
      });
    }
    
    function setupInputListeners() {
      Object.values(formElements).forEach(input => {
        input.addEventListener('input', handleInputChange);
      });
    }
    
    function handleInputChange(event) {
      const field = event.target;
      field.classList.remove('border-red-500');
      
      const errorId = field.id + 'Error';
      document.getElementById(errorId).classList.add('hidden');
    }
    
    function submitForm() {
      alert('Köszönjük szépen! Az üzeneted sikeresen elküldtük!');
      contactForm.reset();
    }
  });

