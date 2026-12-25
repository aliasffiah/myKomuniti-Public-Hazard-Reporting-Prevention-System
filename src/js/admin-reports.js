document.getElementById('resetFilters').onclick = function () {
    location.assign('managereport.php');
};
document.getElementById('statusFilter').onchange = function () {
    this.form.requestSubmit();
};

const details = document.getElementById('reportDetails');
if (details) {
    details.showModal();
    document.getElementById('closeDetails').onclick = function () {
        details.close();
    };
    // Clear the ID so refresh keeps the popup closed.
    details.onclose = function () {
        const url = new URL(location.href);
        url.searchParams.delete('id');
        history.replaceState(null, '', url);
    };
}
const update = document.getElementById('adminUpdateForm');
if (update) {
    update.onsubmit = function (event) {
        const action = update.querySelector('button').textContent;
        if (!confirm(action + '?')) {
            event.preventDefault();
        }
    };
}
