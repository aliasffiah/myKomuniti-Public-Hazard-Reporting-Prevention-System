function readAllDemoReports() {
    const reports = JSON.parse(localStorage.getItem('myKomunitiReports') || '[]');
    if (!Array.isArray(reports)) throw new Error('Invalid reports');
    for (const report of reports) {
        if (report.status === 'In Review' || report.status === 'Approved' || report.status === 'In Action') report.status = 'Under Review';
        if (report.status === 'Resolved') report.status = 'Solved';
    }
    return reports;
}

function readReports() {
    const records = readAllDemoReports();
    if (document.body.dataset.role === 'ADMIN') {
        return records;
    }
    const ownReports = [];
    for (const record of records) {
        if (record.demoOwner === document.body.dataset.member) {
            ownReports.push(record);
        }
    }
    return ownReports;
}

function writeReports(reports) {
    if (document.body.dataset.role === 'RESIDENT') {
        const member = document.body.dataset.member;
        const combined = [];
        for (const report of reports) {
            const copy = Object.assign({}, report);
            copy.demoOwner = member;
            combined.push(copy);
        }
        for (const report of readAllDemoReports()) {
            if (report.demoOwner !== member) {
                combined.push(report);
            }
        }
        reports = combined;
    }
    localStorage.setItem('myKomunitiReports', JSON.stringify(reports));
}
function validAttachment(file) {
    const extension = file.name.toLowerCase().split('.').pop();
    return file.name.includes('.') && ['jpg', 'jpeg', 'png', 'pdf'].includes(extension) && file.size <= 10 * 1024 * 1024;
}
function attachmentName(file) {
    if (typeof file === 'string') return file;
    return file.name;
}
// IndexedDB keeps actual files locally without filling localStorage with images.
function attachmentDatabase() {
    return new Promise(function (resolve, reject) {
        const request = indexedDB.open('myKomunitiAttachments', 1);
        request.onupgradeneeded = function () {
            request.result.createObjectStore('files');
        };
        request.onsuccess = function () { resolve(request.result); };
        request.onerror = function () { reject(request.error); };
    });
}
async function attachmentOperation(mode, action) {
    const db = await attachmentDatabase();
    return new Promise(function (resolve, reject) {
        const transaction = db.transaction('files', mode);
        const request = action(transaction.objectStore('files'));
        transaction.oncomplete = function () { db.close(); resolve(request.result); };
        transaction.onabort = function () { db.close(); reject(transaction.error); };
        transaction.onerror = function () { db.close(); reject(transaction.error); };
    });
}
async function saveAttachment(file) {
    if (!validAttachment(file)) throw new Error('Invalid attachment');
    const id = crypto.randomUUID ? crypto.randomUUID() : Date.now() + '-' + Math.random();
    await attachmentOperation('readwrite', function (store) { return store.put(file, id); });
    return { id: id, name: file.name, size: file.size };
}
async function removeAttachment(file) {
    if (file && file.id) await attachmentOperation('readwrite', function (store) { return store.delete(file.id); });
}
function reportText(parent, tag, text) {
    const element = document.createElement(tag);
    element.textContent = text;
    parent.appendChild(element);
    return element;
}
function reportButton(parent, text, action) {
    const button = reportText(parent, 'button', text);
    button.type = 'button';
    button.addEventListener('click', action);
    return button;
}
async function openAttachment(file, download) {
    try {
        const blob = await attachmentOperation('readonly', function (store) { return store.get(file.id); });
        if (!blob) throw new Error('Missing attachment');
        const ext = file.name.toLowerCase().split('.').pop();
        const mime = ext === 'pdf' ? 'application/pdf' : ext === 'png' ? 'image/png' : 'image/jpeg';
        const url = URL.createObjectURL(new Blob([blob], {type: mime}));
        if (download) {
            const link = document.createElement('a');
            link.href = url;
            link.download = file.name;
            link.click();
            setTimeout(function () { URL.revokeObjectURL(url); }, 60000);
        } else {
            // Render only image/PDF files, never arbitrary HTML.
            const dialog = document.createElement('dialog');
            dialog.className = 'report-dialog attachment-preview';
            reportText(dialog, 'h2', file.name);
            if (ext === 'pdf') {
                const frame = document.createElement('iframe');
                frame.title = file.name;
                frame.src = url;
                dialog.appendChild(frame);
            } else {
                const image = document.createElement('img');
                image.alt = file.name;
                image.src = url;
                dialog.appendChild(image);
            }
            reportButton(dialog, 'Close', function () { dialog.close(); });
            dialog.addEventListener('close', function () { URL.revokeObjectURL(url); dialog.remove(); });
            document.body.appendChild(dialog);
            dialog.showModal();
        }
    } catch (error) { alert('This attachment is not available in this browser.'); }
}
function showAttachments(parent, files) {
    reportText(parent, 'h3', 'Attachments (' + files.length + ')');
    for (const file of files) {
        const row = reportText(parent, 'div', attachmentName(file));
        row.className = 'attachment-row';
        if (typeof file === 'string' || !file.id) {
            reportText(row, 'small', 'Filename only — original file was not saved.');
        } else {
            reportButton(row, 'View', function () { openAttachment(file, false); });
            reportButton(row, 'Download', function () { openAttachment(file, true); });
        }
    }
}
function showAssessment(parent, report) {
    if (report.originalSeverity) reportText(parent, 'p', 'Original severity: ' + report.originalSeverity);
    if (report.severityReason) reportText(parent, 'p', 'Severity change reason: ' + report.severityReason);
    if (report.status === 'Rejected' && report.rejectionReason) reportText(parent, 'p', 'Rejection reason: ' + report.rejectionReason);
    if (report.adminUpdatedAt) reportText(parent, 'p', 'Last updated by admin: ' + new Date(report.adminUpdatedAt).toLocaleString('en-GB'));
}
