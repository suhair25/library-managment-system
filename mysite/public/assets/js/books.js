/**
 * Books module JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
    // Genre filter auto-submit optional enhancement
    const genreSelect = document.querySelector('select[name="genre"]');
    if (genreSelect) {
        genreSelect.addEventListener('change', function () {
            // Optional: uncomment to auto-submit on genre change
            // this.form.submit();
        });
    }
});
