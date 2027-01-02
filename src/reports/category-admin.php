<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// Keep the custom option and any category used in report history.
function categoryList() {
    return queryDB("SELECT c.category_id, c.category_name,
        EXISTS (SELECT 1 FROM hazard_reports r WHERE r.category_id = c.category_id) AS in_use
        FROM hazard_categories c ORDER BY c.category_id")->fetchAll();
}

function saveCategory($action) {
    if (!in_array($action, ['add', 'edit', 'delete'], true)) {
        return 'Choose a valid action.';
    }

    // Ignore extra spaces in names.
    $name = trim(preg_replace('/[\s\p{Z}]+/u', ' ', field('category_name')) ?? '');
    if ($action !== 'delete') {
        if (!preg_match('/[\p{L}\p{N}]/u', $name) || mb_strlen($name, 'UTF-8') > 100) {
            return 'Enter a name with a letter or number, up to 100 characters.';
        }
    }

    if ($action === 'add') {
        queryDB('INSERT INTO hazard_categories (category_name) VALUES (?)', [$name]);
        return 'Category added.';
    }

    $id = filter_var(field('category_id'), FILTER_VALIDATE_INT);
    if (!$id || $id < 1) return 'Choose a valid category.';

    // Lock the row while checking for new reports or another admin's changes.
    $db = db();
    $db->beginTransaction();
    $current = queryDB('SELECT category_name FROM hazard_categories
        WHERE category_id = ? FOR UPDATE', [$id])->fetchColumn();
    if ($current === false || $current !== field('original_name')) {
        $db->rollBack();
        return 'This category changed. Check the list and try again.';
    }
    $used = queryDB('SELECT 1 FROM hazard_reports WHERE category_id = ? LIMIT 1', [$id])->fetchColumn();
    if ($current === 'Others' || $used) {
        $db->rollBack();
        return 'This category is protected and cannot be changed.';
    }

    if ($action === 'delete') {
        queryDB('DELETE FROM hazard_categories WHERE category_id = ?', [$id]);
        $message = 'Category deleted.';
    } else {
        queryDB('UPDATE hazard_categories SET category_name = ? WHERE category_id = ?', [$name, $id]);
        $message = 'Category updated.';
    }
    $db->commit();
    return $message;
}

// The existing session check verifies the form token before this file runs.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_action'])) {
    try {
        $message = saveCategory(field('category_action'));
    } catch (PDOException $error) {
        if (db()->inTransaction()) db()->rollBack();
        // The database already requires unique category names.
        if (($error->errorInfo[1] ?? 0) == 1062) {
            $message = 'That category name already exists.';
        } else {
            error_log('Category save failed: '.$error->getCode());
            $message = 'Could not save this change. Refresh and try again.';
        }
    }
    $_SESSION['category_notice'] = $message;
    // Return to the same filters without repeating the change on refresh.
    $filters = array_intersect_key($_GET, array_flip(['q', 'status_id', 'sort']));
    redirectTo('managereport.php'.($filters ? '?'.http_build_query($filters) : ''));
}

$categoryNotice = $_SESSION['category_notice'] ?? '';
unset($_SESSION['category_notice']);
