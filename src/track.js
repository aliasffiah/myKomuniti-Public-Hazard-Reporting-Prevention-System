const reportList = document.getElementById('newReports');
const notice = document.getElementById('trackNotice');
const solvedPage = reportList.dataset.solved === 'true';
let selectedId = null;
let editFiles = [];
let editOriginalFiles = [];
function getReports() {
    const reports = readReports();
    if (!Array.isArray(reports)) throw new Error('Invalid report list');
    return reports;
}
function isSolved(report) {
    return report.status === 'Solved' || report.status === 'Resolved';
}
function showNotice(text) {
    notice.textContent = text;
    notice.hidden = false;
}
function addText(parent, tag, className, value) {
    const element = document.createElement(tag);
    element.className = className;
    element.textContent = value;
    parent.appendChild(element);
    return element;
}
function addButton(parent, text, className, action) {
    const button = addText(parent, 'button', className, text);
    button.type = 'button';
    button.addEventListener('click', action);
}
// Create one visible card per report. addText uses textContent to display user text safely.
function displayReport(report) {
    const card = addText(reportList, 'article', 'track-report', '');
    const heading = addText(card, 'div', 'track-report-heading', '');
    const date = new Date(report.date).toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'});
    addText(heading, 'h2', '', report.title);
    addText(heading, 'span', 'track-date', 'Reported: ' + date);
    addText(card, 'p', 'track-extra', 'Reference: ' + report.id);
    addText(card, 'p', 'track-location', 'Address: ' + (report.location || 'Not provided'));
    addText(card, 'p', 'track-extra', 'Category: ' + report.category + ' | Severity: ' + report.severity);
    addText(card, 'p', 'track-location', 'Description: ' + (report.description || 'Not provided'));
    if (report.attachments && report.attachments.length) {
        showAttachments(card, report.attachments);
    }
    showAssessment(card, report);
    let statusClass = 'track-active';
    if (isSolved(report)) statusClass = 'track-solved';
    else if (report.status === 'Pending') statusClass = 'track-pending';
    else if (report.status === 'Rejected') statusClass = 'track-rejected';
    addText(card, 'span', 'track-status ' + statusClass, isSolved(report) ? 'Solved' : report.status);
    const history = addText(card, 'div', 'track-history', '');
    addText(history, 'h3', '', 'Tracking Card');
    const row = addText(history, 'div', 'track-history-row', '');
    addText(row, 'span', '', 'Report submitted successfully');
    addText(row, 'span', '', date);
    if (report.updatedAt) {
        const editRow = addText(history, 'div', 'track-history-row', '');
        addText(editRow, 'span', '', 'Report details updated');
        addText(editRow, 'span', '', new Date(report.updatedAt).toLocaleDateString('en-GB'));
    }
    const current = addText(history, 'div', 'track-history-row', '');
    addText(current, 'span', '', report.status === 'Pending' ? 'Awaiting review by community management' : 'Current report status');
    addText(current, 'span', '', report.status);
    if (report.status === 'Pending' && !solvedPage) {
        const actions = addText(card, 'div', 'track-actions', '');
        addButton(actions, 'Edit Report', 'track-button track-outline', function () { window.openEdit(report); });
        addButton(actions, 'Delete Report', 'track-button track-danger', function () {
            selectedId = report.id;
            document.getElementById('deleteReport').showModal();
        });
    }
}

function displayReports() {
    reportList.replaceChildren();
    try {
        const reports = getReports();
        let count = 0;
        for (const report of reports) {
            if (isSolved(report) === solvedPage) {
                displayReport(report);
                count++;
            }
        }
        if (count === 0) {
            let text = 'No ongoing reports yet. Submit a new report to get started.';
            if (solvedPage) text = 'No solved reports yet. Completed reports will appear here once your reports have been resolved.';
            addText(reportList, 'p', 'track-empty', text);
        }
    } catch (error) {
        addText(reportList, 'p', 'track-empty', 'Saved reports could not be loaded.');
    }
}
// Edit and delete are available only on the ongoing reports page.
if (!solvedPage) {
    const editDialog = document.getElementById('editReport');
    const deleteDialog = document.getElementById('deleteReport');
    const editForm = document.getElementById('editForm');
    const category = document.getElementById('editCategory');
    const other = document.getElementById('editOther');
    const otherBox = document.getElementById('editOtherBox');
    const errorText = document.getElementById('editError');
    function updateCategory() {
        if (category.value === 'Others') {
            otherBox.hidden = false;
            other.required = true;
        } else {
            otherBox.hidden = true;
            other.required = false;
        }
    }
    function openEdit(report) {
        selectedId = report.id;
        document.getElementById('editTitle').value = report.title;
        document.getElementById('editLocation').value = report.location || '';
        document.getElementById('editDescription').value = report.description || '';
        document.getElementById('editSeverity').value = report.severity;
        const categories = ['Flood', 'Drainage', 'Road damage', 'Fallen tree'];
        if (categories.includes(report.category)) {
            category.value = report.category;
            other.value = '';
        } else {
            category.value = 'Others';
            other.value = report.category;
        }
        updateCategory();
        errorText.textContent = '';
        editOriginalFiles = (report.attachments || []).slice();
        editFiles = editOriginalFiles.slice();
        document.getElementById('editFiles').value = '';
        renderEditFiles();
        editDialog.showModal();
    }
    function renderEditFiles() {
        const list = document.getElementById('editFileList');
        list.replaceChildren();
        for (let i = 0; i < editFiles.length; i++) {
            const row = addText(list, 'div', 'attachment-row', attachmentName(editFiles[i]));
            addButton(row, 'Remove', 'track-button track-outline', function () {
                editFiles.splice(i, 1);
                renderEditFiles();
            });
        }
    }
    document.getElementById('editFiles').addEventListener('change', function () {
        const files = Array.from(this.files);
        if (editFiles.length + files.length > 5) {
            errorText.textContent = 'Maximum 5 attachments.';
        } else if (files.some(function (file) { return !validAttachment(file); })) {
            errorText.textContent = 'Choose JPG, PNG or PDF files up to 10 MB each.';
        } else {
            editFiles.push(...files);
            errorText.textContent = '';
            renderEditFiles();
        }
        this.value = '';
    });
    category.addEventListener('change', updateCategory);
    document.getElementById('cancelEditReport').addEventListener('click', function () { editDialog.close(); });
    document.getElementById('cancelDelete').addEventListener('click', function () { deleteDialog.close(); });
    // Remove new files if the edit fails before the browser saves the report.
    async function discardNewFiles(files) {
        for (const file of files) {
            await removeAttachment(file).catch(function () {});
        }
    }

    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const title = document.getElementById('editTitle').value.trim();
        if (!title || (category.value === 'Others' && !other.value.trim())) {
            errorText.textContent = 'Please fill in the required fields.';
            return;
        }
        if (!confirm('Are you sure you want to save these changes?')) return;
        const newFiles = [];
        const saveButton = editForm.querySelector('button[type="submit"]');
        if (saveButton.disabled) return;
        saveButton.disabled = true;
        try {
            const storedFiles = [];
            for (const file of editFiles) {
                if (file instanceof File) {
                    const saved = await saveAttachment(file);
                    storedFiles.push(saved);
                    newFiles.push(saved);
                } else storedFiles.push(file);
            }
            const reports = getReports();
            
            for (const report of reports) {
                if (report.id === selectedId && report.status === 'Pending') {
                    report.title = title;
                    report.category = category.value;
                    if (category.value === 'Others') report.category = other.value.trim();
                    report.severity = document.getElementById('editSeverity').value;
                    report.location = document.getElementById('editLocation').value.trim();
                    report.description = document.getElementById('editDescription').value.trim();
                    report.originalSeverity = report.severity;
                    report.updatedAt = new Date().toISOString();
                    report.attachments = storedFiles;
                    writeReports(reports);
                    for (const file of editOriginalFiles) {
                        if (!editFiles.includes(file)) removeAttachment(file).catch(function () {});
                    }
                    editDialog.close();
                    displayReports();
                    showNotice('Report updated successfully.');
                    return;
                }
            }
            editDialog.close();
            displayReports();
            await discardNewFiles(newFiles);
            showNotice('This report is no longer available for editing.');
        } catch (error) {
            await discardNewFiles(newFiles);
            errorText.textContent = 'Unable to save your changes.';
        } finally { saveButton.disabled = false; }
    });
    document.getElementById('confirmDelete').addEventListener('click', function () {
        try {
            const reports = getReports();
            for (let i = 0; i < reports.length; i++) {
                if (reports[i].id === selectedId && reports[i].status === 'Pending') {
                    const removed = reports.splice(i, 1)[0];
                    writeReports(reports);
                    for (const file of removed.attachments || []) removeAttachment(file).catch(function () {});
                    deleteDialog.close();
                    displayReports();
                    showNotice('Report deleted successfully.');
                    return;
                }
            }
            showNotice('This report is no longer available for deletion.');
        } catch (error) {
            showNotice('Unable to delete this report.');
        }
        deleteDialog.close();
        displayReports();
    });
    // Make the edit function available to report-card buttons.
    window.openEdit = openEdit;
    const submitted = new URLSearchParams(window.location.search).get('submitted');
    try {
        for (const report of getReports()) {
            if (report.id === submitted) {
                showNotice('Report submitted successfully! You can track its progress below.');
                break;
            }
        }
    } catch (error) { showNotice('Saved reports could not be loaded.'); }
}
window.addEventListener('pageshow', displayReports);
window.addEventListener('storage', function (event) {
    if (event.key === 'myKomunitiReports' || event.key === null) displayReports();
});
displayReports();
