```php
<?php

require_once __DIR__ . '/../config/app.php';

$user = new User();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = $_GET['action'] ?? '';

if (!$id || !in_array($action, ['activate', 'deactivate'], true)) {
    header('Location: ' . BASE_URL . 'admin/customers.php');
    exit;
}

if (!$user->customerExists($id)) {
    header('Location: ' . BASE_URL . 'admin/customers.php');
    exit;
}

$success = $action === 'activate'
    ? $user->activate($id)
    : $user->deactivate($id);

$return = $_GET['return'] ?? 'customers';

if ($return === 'customer-view' && $id) {
    header(
        'Location: ' . BASE_URL . 'admin/customer-view.php?id=' . $id
    );
    exit;
}

header(
    'Location: ' . BASE_URL . 'admin/customers.php'
);
exit;
