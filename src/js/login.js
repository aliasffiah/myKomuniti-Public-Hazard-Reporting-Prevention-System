// HTML checks required fields and email format.
const loginForm = document.getElementById('loginForm');
loginForm.addEventListener('submit', function (event) {
    const email = document.getElementById('username');
    const password = document.getElementById('password');

    // Match the email and password limits in account.php.
    if (!email.value.split('@').pop().includes('.')) {
        event.preventDefault();
        email.setCustomValidity('Enter a complete email address.');
        email.reportValidity();
        email.setCustomValidity('');
    } else if (new TextEncoder().encode(password.value).length > 72) {
        event.preventDefault();
        password.setCustomValidity('Password exceeds 72 bytes.');
        password.reportValidity();
        password.setCustomValidity('');
    }
});
