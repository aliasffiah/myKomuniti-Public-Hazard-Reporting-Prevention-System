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


category.dispatchEvent(new Event('change'));
// Select and validate attachments.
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
        const allowed = ['jpg', 'jpeg', 'png'];
        if (!file.name.includes('.') || !allowed.includes(extension)) {
            fileError.textContent = 'Only JPG and PNG files are allowed.';
            return;
        }
        if (!file.size || file.size > 5 * 1024 * 1024) {
            fileError.textContent = 'Each file must be 5 MB or smaller.';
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

function checkSpaces(event) {
    const input = event.target;
    input.setCustomValidity('');
    if (input.value && !input.value.trim()) {
        input.setCustomValidity('Enter text, not just spaces.');
    }
}
for (const id of ['reportTitle', 'description', 'location', 'otherCategory']) {
    document.getElementById(id).addEventListener('input', checkSpaces);
}
category.addEventListener('change', function () {
    otherCategory.setCustomValidity('');
});

const form = document.getElementById('reportForm');
const submitButton = form.querySelector('button[type="submit"]');
const submitError = document.getElementById('submitError');

function collectReport() {
    const data = new FormData(form);
    data.set('photoCount', String(selectedFiles.length));
    for (const file of selectedFiles) {
        data.append('photos[]', file);
    }
    return data;
}

async function sendReport() {
    const response = await fetch(form.action, {
        method: 'POST',
        body: collectReport()
    });
    if (response.redirected) {
        window.location.assign(response.url);
        return;
    }
    if (response.status === 403) {
        throw new Error('Reload this page and sign in again.');
    }
    const result = await response.json();
    if (!response.ok || !result.id) {
        throw new Error(result.error || 'Report not saved.');
    }
    submitButton.textContent = 'Submitted';
    document.getElementById('successReference').textContent = 'Reference: R-' + result.id;
    document.getElementById('successDialog').showModal();
}

form.addEventListener('submit', async function (event) {
    // Stay on this page so residents can correct a mistake without retyping the form.
    event.preventDefault();
    if (submitButton.disabled) return;
    if (fileError.textContent) {
        const proceed = confirm('Rejected files will be excluded. Submit with only the listed photos?');
        if (!proceed) return;
    }

    submitButton.disabled = true;
    submitError.textContent = '';
    try {
        await sendReport();
    } catch (error) {
        submitError.textContent = error.message;
        submitButton.disabled = false;
    }
});
