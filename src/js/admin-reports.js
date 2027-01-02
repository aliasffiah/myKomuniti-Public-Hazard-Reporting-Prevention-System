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

// Keep the current search and status while sorting.
document.getElementById('severitySort').onchange = function () {
    this.form.requestSubmit();
};

// A reason or note must contain more than spaces.
for (const field of document.querySelectorAll('#cancelReason, #actionNote')) {
    field.addEventListener('input', function () {
        field.setCustomValidity(field.value.trim() ? '' : 'Please enter a reason or note.');
    });
}

const cancelForm = document.getElementById('adminCancelForm');
if (cancelForm) {
    cancelForm.onsubmit = function (event) {
        if (!confirm('Cancel this report? This cannot be undone.')) {
            event.preventDefault();
        }
    };
}
