// Dropdown: show only the bar chart that was picked.
const breakdownType = document.getElementById('breakdownType');
if (breakdownType) {
    breakdownType.addEventListener('change', () => {
        document.querySelectorAll('[data-group]').forEach(chart => {
            chart.hidden = chart.dataset.group !== breakdownType.value;
        });
    });
}

// View Details: open the report monitoring popup.
const viewDetails = document.getElementById('viewDetails');
if (viewDetails) {
    viewDetails.addEventListener('click', () => document.getElementById('detailsDialog').showModal());
}

// Export the month currently selected, even before Generate is clicked.
const exportForm = document.getElementById('exportForm');
if (exportForm) {
    exportForm.addEventListener('submit', () => {
        const selected = document.querySelector('#monthForm select').value;
        exportForm.action = 'analytics.php?month=' + encodeURIComponent(selected);
    });
}
