<?php
$pageTitle = 'Edit Inventory';
require_once __DIR__ . '/includes/header.php';

$db = (new Database())->connect();
$inventory = new Inventory($db);

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// =========================================================
// VALIDATE PRODUCT
// =========================================================
if (!$id) {
    Session::flash('error', 'Invalid product.');
    redirect(BASE_URL . 'admin/inventory.php');
}

$inventoryData = $inventory->getByProductId($id);

if (!$inventoryData) {
    Session::flash('error', 'Inventory record not found.');
    redirect(BASE_URL . 'admin/inventory.php');
}

// =========================================================
// FORM VALUES
// =========================================================
$quantity = $inventoryData['quantity'];
$lowStockLevel = $inventoryData['low_stock_level'];
$trackInventory = (int) ($inventoryData['track_inventory'] ?? 0);

$validator = new Validator();
$errors = [];

// =========================================================
// FORM SUBMISSION
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = trim($_POST['quantity'] ?? '');
    $lowStockLevel = trim($_POST['low_stock_level'] ?? '');
    $trackInventory = isset($_POST['track_inventory']) ? 1 : 0;

    $data = [
        'quantity' => $quantity,
        'low_stock_level' => $lowStockLevel
    ];

    // =====================================================
    // VALIDATION
    // =====================================================
    $validator->validate($data, [
        'quantity' => 'required|numeric',
        'low_stock_level' => 'required|numeric'
    ]);

    if ($validator->passes() && (int) $quantity < 0) {
        $validator->addError(
            'quantity',
            'Quantity cannot be negative.'
        );
    }

    if ($validator->passes() && (int) $lowStockLevel < 0) {
        $validator->addError(
            'low_stock_level',
            'Low stock level cannot be negative.'
        );
    }

    // =====================================================
    // SAVE
    // =====================================================
    if ($validator->passes()) {
        try {
            $db->beginTransaction();

            if (!$inventory->save(
                $id,
                (int) $quantity,
                (int) $lowStockLevel
            )) {
                throw new RuntimeException(
                    $inventory->getError() ?: 'Unable to update inventory.'
                );
            }

            // Update product inventory tracking setting.
            $statement = $db->prepare("
                UPDATE products
                SET track_inventory = :track_inventory
                WHERE id = :product_id
            ");

            $statement->execute([
                'track_inventory' => $trackInventory,
                'product_id' => $id
            ]);

            $db->commit();

            Session::flash(
                'success',
                'Inventory updated successfully.'
            );

            redirect(BASE_URL . 'admin/inventory.php');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $validator->addError('general', $e->getMessage());
        }
    }

    $errors = $validator->errors();
}
?>

<!-- =========================================================
     PAGE HEADER
     ========================================================= -->
<div class="dashboard-header">
    <div>
        <h2>Edit Inventory</h2>
        <p>Update stock levels and inventory settings.</p>
    </div>
</div>

<!-- =========================================================
     GENERAL ERROR
     ========================================================= -->
<?php if (isset($errors['general'])): ?>
    <div class="alert alert-danger mb-4">
        <?= sanitize($errors['general']); ?>
    </div>
<?php endif; ?>

<!-- =========================================================
     FORM
     ========================================================= -->
<form
    method="post"
    action="<?= $_SERVER['PHP_SELF']; ?>?id=<?= $id; ?>">

    <input type="hidden" name="id" value="<?= $id; ?>">

    <div class="row g-4">

        <!-- =================================================
             PRODUCT INFORMATION
             ================================================= -->
        <div class="col-lg-8">

            <div class="admin-card">

                <h3 class="mb-4">Product</h3>

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= sanitize($inventoryData['name']); ?>"
                        readonly>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= sanitize($inventoryData['sku']); ?>"
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= sanitize($inventoryData['category_name'] ?? ''); ?>"
                            readonly>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-2">
                    <a
                        href="<?= BASE_URL ?>admin/product-edit.php?id=<?= $id; ?>"
                        class="btn btn-outline-secondary">
                        <i data-lucide="package"></i>
                        View Product
                    </a>

                    <a
                        href="<?= BASE_URL ?>admin/inventory.php"
                        class="btn btn-outline-secondary">
                        <i data-lucide="arrow-left"></i>
                        Back to Inventory
                    </a>
                </div>

            </div>

        </div>

        <!-- =================================================
             INVENTORY SETTINGS
             ================================================= -->
        <div class="col-lg-4">

            <div class="admin-card mb-4">

                <h3 class="mb-4">Stock</h3>

                <div class="mb-3">
                    <label class="form-label">
                        Quantity in Stock
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        min="0"
                        class="form-control"
                        value="<?= sanitize($quantity); ?>">

                    <?php if (isset($errors['quantity'])): ?>
                        <small class="text-danger">
                            <?= sanitize($errors['quantity']); ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Low Stock Alert
                    </label>

                    <input
                        type="number"
                        name="low_stock_level"
                        min="0"
                        class="form-control"
                        value="<?= sanitize($lowStockLevel); ?>">

                    <?php if (isset($errors['low_stock_level'])): ?>
                        <small class="text-danger">
                            <?= sanitize($errors['low_stock_level']); ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="form-check form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="track_inventory"
                        value="1"
                        <?= $trackInventory === 1 ? 'checked' : ''; ?>>

                    <label class="form-check-label">
                        Track Inventory
                    </label>
                </div>

            </div>

            <!-- =================================================
                 ACTIONS
                 ================================================= -->
            <div class="admin-card">

                <div class="d-grid gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary custom-btn">
                        <i data-lucide="save"></i>
                        Update Inventory
                    </button>

                    <a
                        href="<?= BASE_URL ?>admin/inventory.php"
                        class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </div>

        </div>

    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>