// Form validation utilities

const Validation = {
    patterns: {
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        username: /^[a-zA-Z0-9_]{3,20}$/,
        password: /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{6,}$/,
        phone: /^(\+420)? ?[1-9][0-9]{2} ?[0-9]{3} ?[0-9]{3}$/
    },

    messages: {
        required: 'Toto pole je povinné.',
        email: 'Zadejte platný email.',
        minLength: (min) => `Minimální délka je ${min} znaků.`,
        maxLength: (max) => `Maximální délka je ${max} znaků.`,
        password: 'Heslo musí obsahovat alespoň 6 znaků, jedno písmeno a jednu číslici.',
        passwordMatch: 'Hesla se neshodují.',
        username: 'Uživatelské jméno může obsahovat pouze písmena, číslice a podtržítko (3-20 znaků).',
        number: 'Zadejte platné číslo.',
        positive: 'Číslo musí být kladné.',
        dateFuture: 'Datum musí být v budoucnosti.'
    },

    validateField: function(field) {
        const value = field.value.trim();
        const constraints = field.dataset;
        let errors = [];

        // Required validation
        if (field.required && !value) {
            errors.push(this.messages.required);
        }

        // Pattern validation
        if (value && constraints.pattern) {
            const pattern = this.patterns[constraints.pattern];
            if (pattern && !pattern.test(value)) {
                errors.push(this.messages[constraints.pattern] || 'Neplatný formát.');
            }
        }

        // Min length
        if (value && constraints.minLength) {
            const min = parseInt(constraints.minLength);
            if (value.length < min) {
                errors.push(this.messages.minLength(min));
            }
        }

        // Max length
        if (value && constraints.maxLength) {
            const max = parseInt(constraints.maxLength);
            if (value.length > max) {
                errors.push(this.messages.maxLength(max));
            }
        }

        // Number validation
        if (constraints.type === 'number' && value) {
            if (isNaN(value) || value === '') {
                errors.push(this.messages.number);
            } else if (constraints.min && parseFloat(value) < parseFloat(constraints.min)) {
                errors.push(`Minimální hodnota je ${constraints.min}.`);
            } else if (constraints.max && parseFloat(value) > parseFloat(constraints.max)) {
                errors.push(`Maximální hodnota je ${constraints.max}.`);
            }
        }

        // Date validation
        if (field.type === 'date' && value) {
            const date = new Date(value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (date < today) {
                errors.push(this.messages.dateFuture);
            }
        }

        return errors;
    },

    validateForm: function(form) {
        const fields = form.querySelectorAll('[data-validate]');
        let isValid = true;
        const errors = {};

        fields.forEach(field => {
            const fieldErrors = this.validateField(field);
            
            if (fieldErrors.length > 0) {
                isValid = false;
                errors[field.name] = fieldErrors;
                
                // Show errors
                this.showFieldError(field, fieldErrors[0]);
            } else {
                this.clearFieldError(field);
            }
        });

        // Password confirmation validation
        const password = form.querySelector('input[name="password"]');
        const confirmPassword = form.querySelector('input[name="confirm_password"]');
        
        if (password && confirmPassword && password.value && confirmPassword.value) {
            if (password.value !== confirmPassword.value) {
                isValid = false;
                this.showFieldError(confirmPassword, this.messages.passwordMatch);
            }
        }

        return { isValid, errors };
    },

    showFieldError: function(field, message) {
        // Remove existing error
        this.clearFieldError(field);

        // Add error class
        field.classList.add('is-invalid');

        // Create error message element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.id = field.id + 'Error';
        errorDiv.textContent = message;

        // Insert after field
        field.parentNode.appendChild(errorDiv);
    },

    clearFieldError: function(field) {
        field.classList.remove('is-invalid');
        
        const errorDiv = field.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    },

    setupRealTimeValidation: function(form) {
        const fields = form.querySelectorAll('[data-validate]');
        
        fields.forEach(field => {
            // Validate on blur
            field.addEventListener('blur', () => {
                const errors = this.validateField(field);
                if (errors.length > 0) {
                    this.showFieldError(field, errors[0]);
                } else {
                    this.clearFieldError(field);
                    field.classList.add('is-valid');
                }
            });

            // Clear validation on input
            field.addEventListener('input', () => {
                field.classList.remove('is-valid', 'is-invalid');
                this.clearFieldError(field);
            });
        });

        // Password confirmation real-time validation
        const password = form.querySelector('input[name="password"]');
        const confirmPassword = form.querySelector('input[name="confirm_password"]');
        
        if (password && confirmPassword) {
            const validatePasswordMatch = () => {
                if (password.value && confirmPassword.value && password.value !== confirmPassword.value) {
                    this.showFieldError(confirmPassword, this.messages.passwordMatch);
                } else {
                    this.clearFieldError(confirmPassword);
                }
            };

            password.addEventListener('input', validatePasswordMatch);
            confirmPassword.addEventListener('input', validatePasswordMatch);
        }
    },

    initialize: function() {
        // Auto-initialize forms with data-validate attribute
        const forms = document.querySelectorAll('form[data-validate]');
        forms.forEach(form => {
            this.setupRealTimeValidation(form);
            
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                
                const result = this.validateForm(form);
                
                if (result.isValid) {
                    form.submit();
                } else {
                    // Scroll to first error
                    const firstErrorField = form.querySelector('.is-invalid');
                    if (firstErrorField) {
                        firstErrorField.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                        firstErrorField.focus();
                    }
                }
            });
        });

        // Character counter for textareas
        const textareas = document.querySelectorAll('textarea[data-maxlength]');
        textareas.forEach(textarea => {
            const maxLength = parseInt(textarea.dataset.maxlength);
            const counterId = textarea.id + '-counter';
            
            // Create counter
            let counter = document.getElementById(counterId);
            if (!counter) {
                counter = document.createElement('div');
                counter.className = 'form-text text-end mt-1';
                counter.id = counterId;
                textarea.parentNode.appendChild(counter);
            }
            
            const updateCounter = () => {
                const length = textarea.value.length;
                counter.textContent = `${length}/${maxLength}`;
                
                if (length > maxLength) {
                    counter.classList.add('text-danger');
                    textarea.classList.add('is-invalid');
                } else {
                    counter.classList.remove('text-danger');
                    textarea.classList.remove('is-invalid');
                }
            };
            
            textarea.addEventListener('input', updateCounter);
            updateCounter(); // Initial update
        });

        // File upload validation
        const fileInputs = document.querySelectorAll('input[type="file"][data-maxsize]');
        fileInputs.forEach(input => {
            input.addEventListener('change', () => {
                const maxSize = parseInt(input.dataset.maxsize);
                const files = input.files;
                
                if (files.length > 0) {
                    const file = files[0];
                    
                    if (file.size > maxSize) {
                        const maxSizeMB = (maxSize / (1024 * 1024)).toFixed(1);
                        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(1);
                        
                        this.showFieldError(input, `Soubor je příliš velký (${fileSizeMB} MB). Maximální velikost je ${maxSizeMB} MB.`);
                        input.value = '';
                    } else {
                        this.clearFieldError(input);
                    }
                }
            });
        });
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    Validation.initialize();
});

// Export for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Validation;
}