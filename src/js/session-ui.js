// Check the session when returning to a cached page.
window.addEventListener('pageshow', event => {
    if (event.persisted) window.location.reload();
});
