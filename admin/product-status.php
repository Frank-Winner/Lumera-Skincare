<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/admin-auth.php';

$db = (new Database())->connect();

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if (!$id || !in_array($action, ['activate', 'deactivate'])) {
    redirect(BASE_URL . 'admin/products.php');
}

$product = new Product($db);

$status = $action === 'activate'
    ? 'active'
    : 'inactive';

if ($product->updateStatus($id, $status)) {

    Session::flash(
        'success',
        'Product status updated successfully.'
    );
}

redirect(BASE_URL . 'admin/products.php');
