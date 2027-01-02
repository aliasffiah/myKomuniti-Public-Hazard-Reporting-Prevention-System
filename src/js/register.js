const registerForm = document.getElementById('registerForm');

registerForm.addEventListener('submit', function (event) {
    const name = document.getElementById('fullname');
    const email = document.getElementById('email');
    const address = document.getElementById('address');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const repeat = document.getElementById('confirmPassword');

    // Count digits without spaces, brackets or dashes.
    const number = phone.value.trim();
    const digits = number.replace(/[^0-9]/g, '');

    if (!name.value.trim()) {
        showError(name, 'Enter your full name.');
    } else if (!email.value.split('@').pop().includes('.')) {
        showError(email, 'Enter a complete email address.');
    } else if (!address.value.trim()) {
        showError(address, 'Enter your address.');
    } else if (Array.from(password.value).length < 8) {
        showError(password, 'Use at least 8 characters.');
    } else if (new TextEncoder().encode(password.value).length > 72) {
        showError(password, 'Use a shorter password (maximum 72 bytes).');
    } else if (password.value !== repeat.value) {
        showError(repeat, 'Passwords do not match.');
    } else if (!/^[+]?[0-9 ()-]+$/.test(number) || digits.length < 7) {
        showError(phone, 'Enter a valid phone number with at least seven digits.');
    }

    // Use the browser's message next to the field.
    function showError(field, message) {
        event.preventDefault();
        field.setCustomValidity(message);
        field.reportValidity();
        field.setCustomValidity('');
    }
});
