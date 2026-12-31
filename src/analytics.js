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

// Selecting a month reloads the page with that month's data.
const reportMonth = document.getElementById('reportMonth');
if (reportMonth) {
    reportMonth.addEventListener('change', () => reportMonth.form.submit());
}
