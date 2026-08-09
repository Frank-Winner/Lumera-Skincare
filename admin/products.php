<?php

$pageTitle = 'Products';

require_once __DIR__ . '/includes/header.php';

$db = (new Database())->connect();

$product = new Product($db);
$category = new Category();

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? 'name');

$success = Session::flash('success');

$totalProducts = $product->count();
$activeProducts = $product->countActive();
$inactiveProducts = $product->countInactive();

$totalInventory = $product->totalStock();

$categories = $category->getAll();

$products = $product->getAll(
    $search,
    $status,
    $sort,
    $categoryFilter
);

// $productId = '';

// foreach ($products as $prod) {
//     $productId = $prod['id'];
// }

// $productImage = $product->getProductPrimaryImage($db, $productId)
?>

<div class="dashboard-header">

    <div>

        <h2>Products</h2>

        <p>
            Manage your skincare and fragrance catalogue.
        </p>

    </div>

    <a
        href="<?= BASE_URL ?>admin/product-create.php"
        class="btn btn-primary custom-btn">

        <i data-lucide="plus"></i>

        Add Product

    </a>

</div>

<?php if ($success): ?>

    <div class="alert alert-success mb-4">

        <?= $success; ?>

    </div>

<?php endif; ?>

<div class="dashboard-stats mb-4">

    <div class="admin-card stat-card">

        <div class="stat-icon products">

            <i data-lucide="package"></i>

        </div>

        <div>

            <h3><?= $totalProducts; ?></h3>

            <small>Total Products</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon revenue">

            <i data-lucide="check-circle-2"></i>

        </div>

        <div>

            <h3><?= $activeProducts; ?></h3>

            <small>Active Products</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon orders">

            <i data-lucide="eye-off"></i>

        </div>

        <div>

            <h3><?= $inactiveProducts; ?></h3>

            <small>Hidden Products</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon customers">

            <i data-lucide="boxes"></i>

        </div>

        <div>

            <h3><?= $totalInventory; ?></h3>

            <small>Total Stock</small>

        </div>

    </div>

</div>


<div class="admin-card mb-4">

    <form method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-lg-4">

                <label class="form-label">

                    Search Products

                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by product name..."
                    value="<?= sanitize($search); ?>">

            </div>

            <div class="col-lg-3">

                <label class="form-label">

                    Category

                </label>

                <select
                    name="category"
                    class="form-select">

                    <option value="">

                        All Categories

                    </option>

                    <?php foreach ($categories as $item): ?>

                        <option
                            value="<?= $item['id']; ?>"
                            <?= $categoryFilter == $item['id'] ? 'selected' : ''; ?>>

                            <?= sanitize($item['name']); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-lg-2">

                <label class="form-label">

                    Status

                </label>

                <select
                    name="status"
                    class="form-select">

                    <option value="">

                        All

                    </option>

                    <option
                        value="active"
                        <?= $status == 'active' ? 'selected' : ''; ?>>

                        Active

                    </option>

                    <option
                        value="inactive"
                        <?= $status == 'inactive' ? 'selected' : ''; ?>>

                        Hidden

                    </option>

                </select>

            </div>

            <div class="col-lg-3 d-grid">

                <button class="btn btn-primary btn-outline-custom custom-btn">

                    <i data-lucide="filter"></i>

                    Apply Filters

                </button>

            </div>

        </div>

    </form>

</div>

<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">

            Product Catalogue

        </h3>

        <small>

            Showing <?= count($products); ?> Products

        </small>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th width="160">

                        Actions

                    </th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $item): ?>

                        <?php

                        if ($item['status'] === 'active') {

                            $statusClass = 'success';
                        } else {

                            $statusClass = 'pending';
                        }

                        ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div>
                                        <!-- <div class="product-thumb">
                                            
                                            <img src="" alt="">
                                        </div> -->

                                        <strong>

                                            <?= sanitize($item['name']); ?>

                                        </strong>

                                        <small>

                                            <?= sanitize($item['sku']); ?>

                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <?= sanitize($item['category_name']); ?>

                            </td>

                            <td>

                                ₦<?= number_format($item['price'], 2); ?>

                            </td>

                            <td>

                                <?= (int) $item['quantity']; ?>

                            </td>

                            <td>

                                <span class="status <?= $statusClass; ?>">

                                    <?= ucfirst($item['status']); ?>

                                </span>

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="<?= BASE_URL ?>admin/product-edit.php?id=<?= $item['id']; ?>"
                                        class="admin-icon-btn"
                                        title="Edit">

                                        <i data-lucide="square-pen"></i>

                                    </a>

                                    <?php if ($item['status'] === 'active'): ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/product-status.php?id=<?= $item['id']; ?>&action=deactivate"
                                            class="admin-icon-btn"
                                            title="Deactivate">

                                            <i data-lucide="eye-off"></i>

                                        </a>

                                    <?php else: ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/product-status.php?id=<?= $item['id']; ?>&action=activate"
                                            class="admin-icon-btn"
                                            title="Activate">

                                            <i data-lucide="eye"></i>

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            No products found.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <?php

    require_once __DIR__ . '/includes/footer.php';

    ?>