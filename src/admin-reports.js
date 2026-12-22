// PHP saves reports. JavaScript only handles the page controls.
document.getElementById('resetFilters').onclick = () => location.assign('managereport.php');
document.getElementById('statusFilter').onchange = event => event.target.form.requestSubmit();

const details = document.getElementById('reportDetails');
if (details) {
    details.showModal();
    document.getElementById('closeDetails').onclick = () => details.close();
    details.onclose = () => {
        const url = new URL(location.href);
        url.searchParams.delete('id');
        history.replaceState(null, '', url);
    };
}
const update = document.getElementById('adminUpdateForm');
if (update) {
    update.onsubmit = event => {
        if (!confirm(update.querySelector('button').textContent + '?')) event.preventDefault();
    };
}
