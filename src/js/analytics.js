// Show the selected chart.
const breakdownType = document.getElementById('breakdownType');
if (breakdownType) {
    breakdownType.addEventListener('change', function () {
        // Match the option to the chart's group.
        const charts = document.querySelectorAll('[data-group]');
        for (const chart of charts) {
            chart.hidden = chart.dataset.group !== breakdownType.value;
        }
    });
}

// Open the report details.
const viewDetails = document.getElementById('viewDetails');
if (viewDetails) {
    viewDetails.addEventListener('click', function () {
        document.getElementById('detailsDialog').showModal();
    });
}

// Export the selected month, even before Generate.
const exportForm = document.getElementById('exportForm');
if (exportForm) {
    exportForm.addEventListener('submit', function () {
        const selected = document.querySelector('#monthForm select').value;
        exportForm.action = 'analytics.php?month=' + encodeURIComponent(selected);
    });
}
