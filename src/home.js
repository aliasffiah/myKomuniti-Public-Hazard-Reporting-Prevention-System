// Read reports saved by the Submit Report page.
function getReports() {
    const savedReports = localStorage.getItem('myKomunitiReports');
    if (!savedReports) {
        return [];
    }
    return JSON.parse(savedReports);
}

// Use the existing homepage card design and display text safely.
function addText(card, tag, text) {
    const element = document.createElement(tag);
    element.textContent = text;
    card.appendChild(element);
}

function showMessage(section, message) {
    const card = document.createElement('div');
    addText(card, 'p', message);
    section.appendChild(card);
}

function displayAlerts() {
    const section = document.getElementById('recentAlerts');
    // Keep the heading and remove previously displayed cards.
    while (section.children.length > 1) {
        section.lastElementChild.remove();
    }

    let reports;
    try {
        reports = getReports();
        if (!Array.isArray(reports)) {
            throw new Error('Invalid report data');
        }
    } catch (error) {
        showMessage(section, 'Neighbourhood alerts could not be loaded.');
        return;
    }

    // Only admin-approved active reports can appear publicly.
    let count = 0;
    for (const report of reports) {
        if (report.status !== 'In Progress') {
            continue;
        }
        if (count === 5) break;
        count++;
        const card = document.createElement('div');
        const date = new Date(report.date).toLocaleDateString('en-GB');
        addText(card, 'h3', report.title);
        addText(card, 'p', 'Category: ' + report.category);
        addText(card, 'p', 'Severity: ' + report.severity);
        addText(card, 'p', 'Location: ' + (report.location || 'Not provided'));
        addText(card, 'p', 'Reported: ' + date);
        addText(card, 'p', 'Status: ' + report.status);
        section.appendChild(card);
    }
    if (count === 0) {
        showMessage(section, "No verified neighbourhood alerts yet. Admin-approved active reports will appear here.");
    }
}

// Refresh alerts when opening the page or returning to it.
window.addEventListener('pageshow', displayAlerts);
window.addEventListener('storage', function (event) {
    if (event.key === 'myKomunitiReports' || event.key === null) {
        displayAlerts();
    }
});
