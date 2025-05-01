const UIManager = {
    showError: function(input, message) {
        this.clearError(input);
        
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
    },

    showExample: function(input, example) {
        if (!example || input.value.trim() !== '') return;
        if (!input.dataset.originalPlaceholder) {
            input.dataset.originalPlaceholder = input.placeholder || '';
        }
        input.placeholder = example;
        input.classList.add('placeholder-red-400');
    },

    clearError: function(input) {
        const parent = input.parentNode;
        const errorMessages = parent.querySelectorAll('.error-message');
        errorMessages.forEach(msg => msg.remove());
        if (input.dataset.originalPlaceholder && input.classList.contains('placeholder-red-400')) {
            input.placeholder = input.dataset.originalPlaceholder;
            input.classList.remove('placeholder-red-400');
        }
        
        input.classList.remove('border-red-500', 'focus:ring-red-500');
        input.classList.add('border-gray-300', 'focus:ring-green-500');
    },

    updateProgressBar: function(currentQuestion, totalQuestions, progressBar) {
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
    },

    fadeOut: function(element, callback) {
        element.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => {
            if (callback) callback();
        }, 300);
    },
    
    fadeIn: function(element) {
        element.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => {
            element.classList.remove('opacity-0');
        }, 10);
    },

    addAnimationStyles: function() {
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
};