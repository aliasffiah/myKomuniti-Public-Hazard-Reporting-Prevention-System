// Temporary resident session for UI testing; not account authentication.
(function () {
    const currentPage = location.pathname.split('/').pop();
    const privatePages = ['profile.html', 'submit.html', 'track.html', 'solvedreports.html'];
    const signedIn = sessionStorage.getItem('residentDemo') === 'yes';
    if (privatePages.includes(currentPage) && !signedIn) {
        location.replace('login.html');
        return;
    }
    const nav = document.querySelector('header nav');
    if (nav && signedIn) {
        const login = nav.querySelector('a[href="login.html"]');
        if (login) {
            login.textContent = 'Logout';
            login.classList.remove('active');
            login.addEventListener('click', function (event) {
                event.preventDefault();
                if (confirm('Are you sure you want to log out?')) {
                    sessionStorage.removeItem('residentDemo');
                    location.replace('home.html');
                }
            });
        }
    } else if (nav) {
        for (const link of nav.querySelectorAll('a')) {
            if (privatePages.includes(link.getAttribute('href'))) link.style.display = 'none';
        }
    }
    if (currentPage === 'login.html' || currentPage === 'register.html') {
        const form = document.querySelector('main form');
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const confirmation = document.getElementById('confirmPassword');
            if (confirmation && confirmation.value !== document.getElementById('password').value) {
                alert('Passwords do not match.');
                return;
            }
            sessionStorage.removeItem('adminDemo');
            sessionStorage.setItem('residentDemo', 'yes');
            location.href = 'profile.html';
        });
    }
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) location.reload();
    });
})();
