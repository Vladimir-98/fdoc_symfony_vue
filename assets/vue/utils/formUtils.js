
// Transform form data
export function transformFormData(form) {

    const result = {};

    const formData = new FormData(form);

    formData.forEach((value, key) => {
        const keys = key.split('[').map(k => k.replace(']', ''));

        keys.reduce((acc, currentKey, index) => {
            if (index === keys.length - 1) {
                acc[currentKey] = isNaN(value) ? value : value;
            } else {
                acc[currentKey] = acc[currentKey] || {};
            }
            return acc[currentKey];
        }, result);
    });

    return result;
}

// Handle form errors
export function setFormErrors(errors, $t) {
    errors.forEach(error => {
        const inputId = error.field.replace(/\./g, '_');

        const label = document.querySelector(`label[for='${inputId}']`);

        if (label) {
            const errorDiv = document.createElement('div');
            errorDiv.classList.add('invalid-feedback', 'd-block');

            const badge = document.createElement('div');
            badge.classList.add('badge', 'bg-danger', 'ml-2', 'text-uppercase');
            badge.textContent = 'Error';

            const messageDiv = document.createElement('div');
            messageDiv.classList.add('form-error-message');
            messageDiv.textContent = $t(error.message);

            errorDiv.appendChild(badge);
            errorDiv.appendChild(messageDiv);

            label.appendChild(errorDiv);
        }
    });
}

// Clear form errors
export function clearFormErrors() {
    const errorElements = document.querySelectorAll('.invalid-feedback');
    errorElements.forEach(error => error.remove());
}
