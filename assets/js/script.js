const stepContents = document.querySelectorAll('.step-content');
const stepIndicators = document.querySelectorAll('.step');
let currentStep = 1;
const TRANSITION_DURATION = 500; // Durée de la transition en millisecondes (doit correspondre au 0.5s du CSS)

function transitionToStep(targetStep) {
    const currentStepContent = document.querySelector('.step-content.active');
    const newStepContent = document.querySelector(`.step-content[data-step="${targetStep}"]`);
    
    if (!currentStepContent || !newStepContent) return;
    
    // 1. Démarrer le Fade Out de l'ancienne étape
    currentStepContent.classList.remove('active');

    // 2. Cacher l'ancienne étape et afficher la nouvelle APRÈS le délai de transition
    setTimeout(() => {
        // Cacher complètement l'ancienne étape (après le fade out)
        currentStepContent.style.display = 'none';

        // Rendre la nouvelle étape visible (display: block)
        newStepContent.style.display = 'block';

        // L'utilisation de requestAnimationFrame garantit que le navigateur applique le 'display: block' 
        // avant d'appliquer l'opacité 1 (le fade-in).
        requestAnimationFrame(() => {
            // 3. Démarrer le Fade In de la nouvelle étape
            newStepContent.classList.add('active');
        });
        
        // Mettre à jour la variable d'étape et les indicateurs
        currentStep = targetStep;
        updateIndicators();

    }, TRANSITION_DURATION); 
}

function updateIndicators() {
    stepIndicators.forEach(indicator => {
        const stepNumber = parseInt(indicator.textContent);
        if (stepNumber === currentStep) {
            indicator.classList.add('active');
        } else {
            indicator.classList.remove('active');
        }
    });
}

function validateCurrentStep() {
    const currentStepDiv = document.querySelector(`.step-content[data-step="${currentStep}"]`);
    let isValid = true;
    
    const requiredInputs = currentStepDiv.querySelectorAll('[required]');

    requiredInputs.forEach(input => {
        if (!input.value || (input.tagName === 'SELECT' && input.value === "")) {
            input.style.borderColor = 'red';
            isValid = false;
        } else {
            input.style.borderColor = '';
        }
    });
    
    return isValid;
}


document.querySelectorAll('.next-btn').forEach(button => {
    button.addEventListener('click', (e) => {
        e.preventDefault();
        if (validateCurrentStep()) {
            if (currentStep < stepContents.length) {
                transitionToStep(currentStep + 1);
            }
        } else {
            alert("Veuillez remplir tous les champs obligatoires (*) de cette étape.");
        }
    });
});

document.querySelectorAll('.prev-btn').forEach(button => {
    button.addEventListener('click', () => {
        if (currentStep > 1) {
            transitionToStep(currentStep - 1);
        }
    });
});