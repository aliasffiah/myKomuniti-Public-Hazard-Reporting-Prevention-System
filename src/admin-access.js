// Temporary admin access for the frontend demo only.
// This is not secure authentication.
const page = window.location.pathname.split('/').pop();

if (page === 'admindashboard.html' || page === 'managereport.html' || page === 'analytics.html') {
    if (sessionStorage.getItem('adminDemo') !== 'yes') {
        window.location.replace('login.html');
    }
}

// Connect the login and logout links after the page loads.
document.addEventListener('DOMContentLoaded', function () {
    const portal = document.getElementById('adminPortal');
    const logout = document.getElementById('adminLogout');

    if (portal) {
        portal.addEventListener('click', function (event) {
            event.preventDefault();
            sessionStorage.removeItem('residentDemo');
            sessionStorage.setItem('adminDemo', 'yes');
            window.location.href = 'admindashboard.html';
        });
    }

    if (logout) {
        logout.addEventListener('click', function (event) {
            event.preventDefault();
            sessionStorage.removeItem('adminDemo');
            window.location.replace('login.html');
        });
    }
});

// Recheck access if an admin page is restored using the Back button.
window.addEventListener('pageshow', function () {
    if (page === 'admindashboard.html' || page === 'managereport.html' || page === 'analytics.html') {
        if (sessionStorage.getItem('adminDemo') !== 'yes') {
            window.location.replace('login.html');
        }
    }
});
