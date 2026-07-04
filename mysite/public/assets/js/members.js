/**
 * Members module JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    // Set default membership expiry to 1 year from start date
    const startInput = document.querySelector('input[name="membership_start"]');
    const expiryInput = document.querySelector('input[name="membership_expiry"]');

    if (startInput && expiryInput && !expiryInput.dataset.manual) {
        startInput.addEventListener('change', function () {
            if (this.value) {
                const start = new Date(this.value);
                start.setFullYear(start.getFullYear() + 1);
                expiryInput.value = start.toISOString().split('T')[0];
            }
        });
    }
});
