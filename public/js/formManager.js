const FormManager = {
    showSummary: function(form, progressBar) {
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
                            <span class="text-gray-600">${Utils.formatLabel(key)}</span>
                            <span class="font-medium">${Utils.formatValue(key, value)}</span>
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
        
        UIManager.fadeOut(document.getElementById('question3'), function() {
            document.getElementById('question3').style.display = 'none';
            const summaryElement = document.getElementById('summary');
            summaryElement.style.display = 'block';
            UIManager.fadeIn(summaryElement);
            currentQuestion = 4; 
            UIManager.updateProgressBar(currentQuestion, 5, progressBar);
        });
    },

    resetSubmitButton: function(button) {
        button.disabled = false;
        button.textContent = 'Regisztráció';
        button.classList.remove('bg-gray-400');
        button.classList.add('bg-gradient-to-r', 'from-green-600', 'to-emerald-500', 'hover:from-green-700', 'hover:to-emerald-600');
    }
};