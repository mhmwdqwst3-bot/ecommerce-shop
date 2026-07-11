document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function () {
            const submitButton = form.querySelector('button[type=submit]');
            if (submitButton) {
                submitButton.disabled = true;
            }
        });
    });
});
