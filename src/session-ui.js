// Revalidate a restored page against the current server session.
window.addEventListener('pageshow', event => {
    if (event.persisted) window.location.reload();
});
