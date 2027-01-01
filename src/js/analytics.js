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

// Reload the summary, charts and PDF link for the selected month.
const reportMonth = document.getElementById('reportMonth');
if (reportMonth) {
    reportMonth.onchange = function () {
        this.form.requestSubmit();
    };
}
