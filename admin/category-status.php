<?php

require_once __DIR__ . '/../config/app.php';

require_once __DIR__ . '/../middleware/admin-auth.php';

$id = (int) ($_GET['id'] ?? 0);

$action = $_GET['action'] ?? '';

if (!$id || !in_array($action, ['activate', 'deactivate'])) {

    redirect(BASE_URL . 'admin/categories.php');
}

$category = new Category();

$status = $action === 'activate'
    ? 'active'
    : 'inactive';

if ($category->updateStatus($id, $status)) {

    Session::flash(

        'success',

        'Category status updated successfully.'

    );
}

redirect(BASE_URL . 'admin/categories.php');
