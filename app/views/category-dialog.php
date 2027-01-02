<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');
?>
<dialog class="report-dialog" id="categoryDialog" aria-labelledby="categoryHeading">
    <form method="dialog" class="category-line">
        <h2 id="categoryHeading">Manage Categories</h2>
        <button>Close</button>
    </form>
    <p>Only unused categories can be edited or deleted. Others allows residents to enter a custom category.</p>
    <form method="post" class="category-line">
        <?= tokenInput() ?>
        <input name="category_name" aria-label="New category name" placeholder="Category name" required maxlength="100" autofocus>
        <button name="category_action" value="add">Add Category</button>
    </form>
    <p id="categoryNotice" role="status"><?= escape($categoryNotice) ?></p>

    <?php foreach (categoryList() as $category): ?>
        <?php $name = $category['category_name']; ?>
        <div class="category-line category-row">
            <strong><?= escape($name) ?></strong>
            <?php if ($name === 'Others' || $category['in_use']): ?>
                <span><?= $name === 'Others' ? 'Required' : 'In use' ?></span>
            <?php else: ?>
                <form method="post" class="category-controls">
                    <?= tokenInput() ?>
                    <input type="hidden" name="category_id" value="<?= (int)$category['category_id'] ?>">
                    <input type="hidden" name="original_name" value="<?= escape($name) ?>">
                    <input name="category_name" aria-label="Edit category name" value="<?= escape($name) ?>" required maxlength="100" disabled hidden>
                    <button type="button" class="edit-category">Edit</button>
                    <button name="category_action" value="edit" hidden>Save</button>
                    <button type="button" class="cancel-edit" hidden>Cancel</button>
                    <button name="category_action" value="delete">Delete</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</dialog>
