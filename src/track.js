// Read reports saved by the Submit Report page.
const reportList = document.getElementById('newReports');
const notice = document.getElementById('trackNotice');
let reports = [];
try {
    reports = JSON.parse(localStorage.getItem('myKomunitiReports') || '[]');
} catch (error) {
    notice.textContent = 'Saved reports could not be loaded.';
    notice.hidden = false;
}

// Use textContent so user input is displayed as text, not HTML.
function addText(parent, tag, className, value) {
    const element = document.createElement(tag);
    element.className = className;
    element.textContent = value;
    parent.appendChild(element);
    return element;
}
function displayReport(report) {
    const solved = report.status === 'Solved' || report.status === 'Resolved';
    const card = document.createElement('article');
    card.className = solved ? 'track-report track-completed' : 'track-report';
    const details = document.createElement('div');
    card.appendChild(details);
    const heading = addText(details, 'div', 'track-report-heading', '');
    const date = new Date(report.date).toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'});
    addText(heading, 'h2', '', report.title);
    addText(heading, 'span', 'track-date', 'Reported: ' + date);
    addText(details, 'p', 'track-location', 'Address: ' + (report.location || 'Not provided'));
    if (!solved) {
        addText(details, 'p', 'track-extra', 'Category: ' + report.category + ' | Severity: ' + report.severity);
        addText(details, 'p', 'track-status-label', 'Status');
    }
    addText(solved ? card : details, 'span', 'track-status ' + (solved ? 'track-solved' : 'track-pending'), solved ? 'Solved' : report.status);
    if (!solved) {
        const history = addText(details, 'div', 'track-history', '');
        addText(history, 'h3', '', 'Tracking Card');
        const row = addText(history, 'div', 'track-history-row', '');
        addText(row, 'span', '', 'Report submitted successfully');
        addText(row, 'span', '', date);
        const row2 = addText(history, 'div', 'track-history-row', '');
        addText(row2, 'span', '', report.status === 'Pending' ? 'Awaiting review by community management' : 'Current report status');
        addText(row2, 'span', '', report.status);
    }
    reportList.appendChild(card);
}
// Show ongoing reports first, followed by completed reports.
for (const report of reports) {
    if (report.status !== 'Solved' && report.status !== 'Resolved') {
        displayReport(report);
    }
}
for (const report of reports) {
    if (report.status === 'Solved' || report.status === 'Resolved') {
        displayReport(report);
    }
}
const submitted = new URLSearchParams(window.location.search).get('submitted');
for (const report of reports) {
    if (report.id === submitted) {
        notice.textContent = 'Report submitted successfully! You can track its progress below.';
        notice.hidden = false;
        break;
    }
}
