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


category.dispatchEvent(new Event('change'));
const form = document.getElementById('reportForm');
form.addEventListener('submit', async event => {
    event.preventDefault();
    const error = document.getElementById('submitError');
    const button = form.querySelector('button[type="submit"]');
    if (button.disabled) return;
    button.disabled = true;
    error.textContent = '';
    try {
        const response = await fetch(form.action, {method:'POST', body:new FormData(form)});
        if (response.redirected) {
            window.location.assign(response.url);
            return;
        }
        if (response.status === 403) throw Error('Reload this page and sign in again.');
        const result = await response.json();
        if (!response.ok || !result.id) throw Error(result.error || 'Report not saved.');
        button.textContent = 'Submitted';
        document.getElementById('successReference').textContent = 'Reference: R-' + result.id;
        document.getElementById('successDialog').showModal();
    } catch (err) {
        error.textContent = err.message;
        button.disabled = false;
    }
});
