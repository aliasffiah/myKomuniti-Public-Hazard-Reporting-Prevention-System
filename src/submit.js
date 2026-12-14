// Show the extra category field only when Others is selected.
const category = document.getElementById('category');
const otherBox = document.getElementById('otherCategoryBox');
const otherCategory = document.getElementById('otherCategory');
category.addEventListener('change', function () {
    if (category.value === 'Others') {
        otherBox.hidden = false;
        otherCategory.disabled = false;
        otherCategory.required = true;
    } else {
        otherBox.hidden = true;
        otherCategory.disabled = true;
        otherCategory.required = false;
        otherCategory.value = '';
    }
});

// Select and validate optional attachments.
const attachments = document.getElementById('attachments');
const dropArea = document.getElementById('dropArea');
const fileError = document.getElementById('fileError');
let selectedFiles = [];
function showFiles() {
    const list = document.getElementById('fileList');
    list.replaceChildren();
    document.getElementById('fileCount').textContent = selectedFiles.length ? selectedFiles.length + ' file(s) selected' : 'No files selected';
    selectedFiles.forEach(function (file, index) {
        const item = document.createElement('li');
        item.textContent = file.name;
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.textContent = 'Remove';
        remove.addEventListener('click', function () {
            selectedFiles.splice(index, 1);
            fileError.textContent = '';
            showFiles();
        });
        item.appendChild(remove);
        list.appendChild(item);
    });
}
function addFiles(files) {
    // Validate new files before adding them to the list.
    fileError.textContent = '';
    if (selectedFiles.length + files.length > 5) {
        fileError.textContent = 'You can select up to 5 files only.';
        return;
    }
    for (const file of files) {
        const extension = file.name.toLowerCase().split('.').pop();
        const allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        if (!file.name.includes('.') || !allowed.includes(extension)) {
            fileError.textContent = 'Only JPG, PNG and PDF files are allowed.';
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            fileError.textContent = 'Each file must be 10 MB or smaller.';
            return;
        }
    }
    for (const file of files) {
        selectedFiles.push(file);
    }
    showFiles();
}
attachments.addEventListener('change', function () {
    addFiles(attachments.files);
    attachments.value = '';
});
dropArea.addEventListener('dragover', function (event) {
    event.preventDefault();
    dropArea.classList.add('dragging');
});
dropArea.addEventListener('dragleave', function () { dropArea.classList.remove('dragging'); });
dropArea.addEventListener('drop', function (event) {
    event.preventDefault();
    dropArea.classList.remove('dragging');
    addFiles(event.dataTransfer.files);
});

// Store report details locally for the Track Reports page.
const form = document.getElementById('reportForm');
const successDialog = document.getElementById('successDialog');
form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const title = document.getElementById('reportTitle').value.trim();
    const error = document.getElementById('submitError');
    if (!title || (category.value === 'Others' && !otherCategory.value.trim())) {
        error.textContent = 'Please fill in the required fields.';
        return;
    }
    if (fileError.textContent) {
        error.textContent = 'Please correct the attachment error or choose valid files.';
        return;
    }
    let hazardCategory = category.value;
    if (hazardCategory === 'Others') {
        hazardCategory = otherCategory.value.trim();
    }
    const fileNames = [];
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton.disabled) return;
    submitButton.disabled = true;
    const report = {
        id: 'R-' + Date.now(),
        title: title,
        category: hazardCategory,
        severity: form.querySelector('input[name="severity"]:checked').value,
        description: document.getElementById('description').value.trim(),
        location: document.getElementById('location').value.trim(),
        date: new Date().toISOString(),
        status: 'Pending',
        attachments: fileNames,
        originalSeverity: form.querySelector('input[name="severity"]:checked').value
    };
    try {
        for (const file of selectedFiles) {
            fileNames.push(await saveAttachment(file));
        }
        const reports = readReports();
        reports.unshift(report);
        writeReports(reports);
    } catch (err) {
        submitButton.disabled = false;
        for (const file of fileNames) await removeAttachment(file).catch(function () {});
        error.textContent = 'Unable to save the report or attachments in this browser.';
        return;
    }
    error.textContent = '';
    form.querySelector('button[type="submit"]').disabled = true;
    form.querySelector('button[type="submit"]').textContent = 'Submitted';
    document.getElementById('successReference').textContent = 'Reference: ' + report.id;
    successDialog.querySelector('a').href = 'track.html?submitted=' + encodeURIComponent(report.id);
    successDialog.showModal();
});
successDialog.addEventListener('cancel', function (event) { event.preventDefault(); });
