// Local admin demo. No fake reports or second report store.
const statuses = ['Pending', 'Under Review', 'In Progress', 'Solved', 'Rejected'];
const severities = ['Low', 'Medium', 'High'];
const rows = document.getElementById('reportRows');
const priority = document.getElementById('priorityReports');
const notice = document.getElementById('adminNotice');
let proposed = null;
function showDetails(report) {
    const content = document.getElementById('detailContent');
    content.replaceChildren();
    reportText(content, 'h3', report.title);
    for (const field of ['id', 'category', 'severity', 'status', 'location', 'description']) {
        reportText(content, 'p', field.charAt(0).toUpperCase() + field.slice(1) + ': ' + (report[field] || 'Not provided'));
    }
    reportText(content, 'p', 'Submitted: ' + new Date(report.date).toLocaleString('en-GB'));
    showAssessment(content, report);
    showAttachments(content, report.attachments || []);
    document.getElementById('reportDetails').showModal();
}
function makeSelect(parent, values, current, label) {
    const select = document.createElement('select');
    select.setAttribute('aria-label', label);
    for (const value of values) {
        const option = reportText(select, 'option', value);
        option.value = value;
    }
    select.value = current;
    parent.appendChild(select);
    return select;
}
function displayAdminReports() {
    if (sessionStorage.getItem('adminDemo') !== 'yes') return;
    let reports;
    try { reports = readReports(); } catch (error) {
        if (notice) notice.textContent = 'Unable to load reports.';
        if (priority) priority.textContent = 'Unable to load reports.';
        return;
    }
    if (priority) {
        priority.replaceChildren();
        let count = 0;
        for (const report of reports) {
            if (report.severity === 'High' && report.status === 'In Progress') {
                const row = reportText(priority, 'div', '');
                row.className = 'priority-row';
                reportText(row, 'span', report.title + ' — ' + report.location);
                reportButton(row, 'Info', function () { showDetails(report); });
                count++;
            }
        }
        if (!count) reportText(priority, 'p', 'No verified high-priority reports at the moment.').className = 'priority-row';
        return;
    }
    rows.replaceChildren();
    const query = document.getElementById('reportSearch').value.trim().toLowerCase();
    const filter = document.getElementById('statusFilter').value;
    let count = 0;
    for (const report of reports) {
        const searchable = [report.id, report.title, report.location].join(' ').toLowerCase();
        if (!searchable.includes(query) || (filter !== 'All Status' && report.status !== filter)) continue;
        count++;
        const row = document.createElement('tr');
        rows.appendChild(row);
        reportText(row, 'td', report.id);
        reportText(row, 'td', report.title);
        const severity = makeSelect(reportText(row, 'td', ''), severities, report.severity, 'Severity for ' + report.id);
        reportText(row, 'td', report.location || 'Not provided');
        const status = makeSelect(reportText(row, 'td', ''), statuses, report.status, 'Status for ' + report.id);
        const actions = reportText(row, 'td', '');
        reportButton(actions, 'View Details', function () { showDetails(report); });
        const save = reportButton(actions, 'Save Changes', function () { confirmUpdate(report, severity.value, status.value); });
        save.disabled = true;
        function checkChanges() { save.disabled = severity.value === report.severity && status.value === report.status; }
        severity.addEventListener('change', checkChanges);
        status.addEventListener('change', checkChanges);
    }
    document.getElementById('reportCount').textContent = 'Showing ' + count + ' of ' + reports.length + ' reports';
    if (!count) {
        const cell = reportText(reportText(rows, 'tr', ''), 'td', reports.length ? 'No matching reports found.' : 'No reports submitted yet.');
        cell.colSpan = 6;
    }
}
function confirmUpdate(report, severity, status) {
    proposed = { id: report.id, oldSeverity: report.severity, oldStatus: report.status, oldUpdated: report.updatedAt, severity: severity, status: status };
    document.getElementById('changeSummary').textContent = 'Severity: ' + report.severity + ' → ' + severity + ' | Status: ' + report.status + ' → ' + status;
    const severityReason = document.getElementById('severityReason');
    const rejectionReason = document.getElementById('rejectionReason');
    severityReason.value = '';
    rejectionReason.value = '';
    severityReason.required = severity !== report.severity;
    rejectionReason.required = status === 'Rejected' && status !== report.status;
    document.getElementById('severityReasonBox').hidden = !severityReason.required;
    document.getElementById('rejectionReasonBox').hidden = !rejectionReason.required;
    let effect = 'This report will remain hidden from public alerts.';
    if (status === 'In Progress') effect = 'Confirm that this report has been verified. It will appear in public alerts.';
    if (status === 'Solved') effect = 'This report will move to Solved Reports and disappear from public alerts.';
    document.getElementById('updateEffect').textContent = effect;
    document.getElementById('updateError').textContent = '';
    document.getElementById('adminConfirm').showModal();
}
if (rows) {
    document.getElementById('reportSearch').addEventListener('input', displayAdminReports);
    document.getElementById('searchButton').addEventListener('click', displayAdminReports);
    document.getElementById('statusFilter').addEventListener('change', displayAdminReports);
    document.getElementById('resetFilters').addEventListener('click', function () {
        document.getElementById('reportSearch').value = '';
        document.getElementById('statusFilter').value = 'All Status';
        displayAdminReports();
    });
    document.getElementById('cancelUpdate').addEventListener('click', function () { document.getElementById('adminConfirm').close(); });
    document.getElementById('adminUpdateForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const errorText = document.getElementById('updateError');
        const reason = document.getElementById('severityReason').value.trim();
        const rejection = document.getElementById('rejectionReason').value.trim();
        if ((proposed.severity !== proposed.oldSeverity && !reason) || (proposed.status === 'Rejected' && proposed.oldStatus !== 'Rejected' && !rejection)) {
            errorText.textContent = 'Please enter the required reason.';
            return;
        }
        try {
            if (sessionStorage.getItem('adminDemo') !== 'yes') throw new Error('Session ended');
            const reports = readReports();
            const report = reports.find(function (item) { return item.id === proposed.id; });
            if (!report || report.status !== proposed.oldStatus || report.severity !== proposed.oldSeverity || report.updatedAt !== proposed.oldUpdated) {
                errorText.textContent = 'This report changed. Close and refresh before saving.';
                return;
            }
            if (!report.originalSeverity) report.originalSeverity = report.severity;
            if (report.severity !== proposed.severity) report.severityReason = reason;
            if (proposed.status === 'Rejected' && report.status !== 'Rejected') report.rejectionReason = rejection;
            if (proposed.status !== 'Rejected') delete report.rejectionReason;
            report.severity = proposed.severity;
            report.status = proposed.status;
            report.adminUpdatedAt = new Date().toISOString();
            report.updatedAt = report.adminUpdatedAt;
            writeReports(reports);
            document.getElementById('adminConfirm').close();
            notice.textContent = 'Report updated successfully!';
            displayAdminReports();
        } catch (error) { errorText.textContent = 'Unable to save changes.'; }
    });
}
window.addEventListener('pageshow', displayAdminReports);
window.addEventListener('storage', function (event) { if (event.key === 'myKomunitiReports') displayAdminReports(); });
displayAdminReports();
