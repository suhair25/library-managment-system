/**
 * Borrowings module JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    const memberSelect = document.getElementById('memberSelect');
    const bookSelect = document.getElementById('bookSelect');

    if (memberSelect && bookSelect) {
        // Highlight when both selected
        [memberSelect, bookSelect].forEach(function (el) {
            el.addEventListener('change', function () {
                if (memberSelect.value && bookSelect.value) {
                    document.querySelector('button[type="submit"]')?.classList.add('pulse');
                }
            });
        });
    }
});
