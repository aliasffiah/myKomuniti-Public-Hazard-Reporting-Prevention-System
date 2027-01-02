const categoryDialog = document.getElementById('categoryDialog');
document.getElementById('manageCategories').onclick = function () {
    categoryDialog.showModal();
};

// Show the result after saving and returning to the page.
if (document.getElementById('categoryNotice').textContent.trim()) {
    categoryDialog.showModal();
}

for (const form of categoryDialog.querySelectorAll('.category-controls')) {
    const input = form.elements.category_name;
    const label = form.parentElement.querySelector('strong');
    const edit = form.querySelector('.edit-category');
    // Only match buttons, even if the category is named edit or delete.
    const save = form.querySelector('button[value="edit"]');
    const cancel = form.querySelector('.cancel-edit');
    const remove = form.querySelector('button[value="delete"]');

    // Edit one name without changing the saved label.
    function showEditor(open) {
        label.hidden = edit.hidden = remove.hidden = open;
        input.hidden = input.disabled = save.hidden = cancel.hidden = !open;
        input.value = form.elements.original_name.value;
        if (open) input.focus();
    }

    edit.onclick = () => showEditor(true);
    cancel.onclick = () => showEditor(false);
    form.onsubmit = function (event) {
        if (event.submitter === remove && !confirm('Delete "' + label.textContent + '"?')) {
            event.preventDefault();
        }
    };
}
