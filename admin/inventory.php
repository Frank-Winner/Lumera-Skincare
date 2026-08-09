<?php

$pageTitle = 'Inventory';

require_once __DIR__ . '/includes/header.php';
?>

<?php




/* =========================================================
   DATABASE
   ========================================================= */

$db = (new Database())->connect();


/* =========================================================
   MODELS
   ========================================================= */

$inventory = new Inventory($db);

$category = new Category();


/* =========================================================
   FILTER VALUES
   ========================================================= */

$search = trim($_GET['search'] ?? '');

$categoryFilter = trim($_GET['category'] ?? '');

$stockStatus = trim($_GET['stock_status'] ?? '');

$sort = trim($_GET['sort'] ?? 'name');


/* =========================================================
   CATEGORIES
   ========================================================= */

$categories = $category->getAll();


/* =========================================================
   INVENTORY STATISTICS
   ========================================================= */

$totalProducts = $inventory->count();

$totalInventory = $inventory->totalStock();

$inStockProducts = $inventory->countInStock();

$lowStockProducts = $inventory->countLowStock();

$outOfStockProducts = $inventory->countOutOfStock();


/* =========================================================
   INVENTORY RECORDS
   ========================================================= */

$inventory = $inventory->getAll(
    $search,
    $categoryFilter,
    $stockStatus,
    $sort
);


/* =========================================================
   SUCCESS MESSAGE
   ========================================================= */

$success = Session::flash('success');


/* =========================================================
   PAGE
   ========================================================= */

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Inventory</h2>

        <p>
            Monitor and manage product stock levels.
        </p>

    </div>

</div>

<!--
                ----- INVENTORY CARDS --------- 
    -->

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">

        <div class="admin-card stat-card">

            <div class="stat-icon products">

                <i data-lucide="boxes"></i>

            </div>

            <div>

                <h3><?= $totalProducts; ?></h3>

                <small>Total Products</small>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="admin-card stat-card">

            <div class="stat-icon revenue">

                <i data-lucide="package-check"></i>

            </div>

            <div>

                <h3><?= $inStockProducts; ?></h3>

                <small>In Stock</small>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="admin-card stat-card">

            <div class="stat-icon orders">

                <i data-lucide="triangle-alert"></i>

            </div>

            <div>

                <h3><?= $lowStockProducts; ?></h3>

                <small>Low Stock</small>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="admin-card stat-card">

            <div class="stat-icon customers">

                <i data-lucide="package-x"></i>

            </div>

            <div>

                <h3><?= $outOfStockProducts; ?></h3>

                <small>Out of Stock</small>

            </div>

        </div>

    </div>

</div>

<!-- =========================================================
     INVENTORY FILTERS
     ========================================================= -->

<div class="admin-card mb-4">

    <form method="GET">

        <div class="row g-3 align-items-end">


            <!-- =================================================
                 SEARCH
                 ================================================= -->

            <div class="col-lg-4">

                <label class="form-label">

                    Search Products

                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by product name or SKU..."
                    value="<?= sanitize($search); ?>">

            </div>


            <!-- =================================================
                 CATEGORY FILTER
                 ================================================= -->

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
                            value="<?= (int) $item['id']; ?>"
                            <?= (
                                ($categoryFilter ?? '') == $item['id']
                            ) ? 'selected' : ''; ?>>

                            <?= sanitize($item['name']); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- =================================================
                 STOCK STATUS FILTER
                 ================================================= -->

            <div class="col-lg-3">

                <label class="form-label">

                    Stock Status

                </label>

                <select
                    name="stock_status"
                    class="form-select">

                    <option value="">

                        All Stock

                    </option>

                    <option
                        value="in_stock"
                        <?= (
                            ($stockStatus ?? '') === 'in_stock'
                        ) ? 'selected' : ''; ?>>

                        In Stock

                    </option>

                    <option
                        value="low_stock"
                        <?= (
                            ($stockStatus ?? '') === 'low_stock'
                        ) ? 'selected' : ''; ?>>

                        Low Stock

                    </option>

                    <option
                        value="out_of_stock"
                        <?= (
                            ($stockStatus ?? '') === 'out_of_stock'
                        ) ? 'selected' : ''; ?>>

                        Out of Stock

                    </option>

                </select>

            </div>


            <!-- =================================================
                 FILTER BUTTON
                 ================================================= -->

            <div class="col-lg-2 d-grid">

                <button
                    type="submit"
                    class="btn btn-primary btn-outline-custom custom-btn">

                    <i data-lucide="filter"></i>

                    Filter

                </button>

            </div>

        </div>


        <!-- =====================================================
             SORTING
             ===================================================== -->

        <div class="row g-3 mt-1 align-items-end">

            <div class="col-lg-3">

                <label class="form-label">

                    Sort By

                </label>

                <select
                    name="sort"
                    class="form-select">

                    <option
                        value="name"
                        <?= (
                            ($sort ?? 'name') === 'name'
                        ) ? 'selected' : ''; ?>>

                        Product Name

                    </option>

                    <option
                        value="newest"
                        <?= (
                            ($sort ?? '') === 'newest'
                        ) ? 'selected' : ''; ?>>

                        Newest

                    </option>

                    <option
                        value="oldest"
                        <?= (
                            ($sort ?? '') === 'oldest'
                        ) ? 'selected' : ''; ?>>

                        Oldest

                    </option>

                    <option
                        value="stock_low"
                        <?= (
                            ($sort ?? '') === 'stock_low'
                        ) ? 'selected' : ''; ?>>

                        Stock: Low to High

                    </option>

                    <option
                        value="stock_high"
                        <?= (
                            ($sort ?? '') === 'stock_high'
                        ) ? 'selected' : ''; ?>>

                        Stock: High to Low

                    </option>

                    <option
                        value="updated"
                        <?= (
                            ($sort ?? '') === 'updated'
                        ) ? 'selected' : ''; ?>>

                        Recently Updated

                    </option>

                </select>

            </div>


            <!-- =================================================
                 CLEAR FILTERS
                 ================================================= -->

            <div class="col-lg-2 d-grid">

                <a
                    href="<?= BASE_URL ?>admin/inventory.php"
                    class="btn btn-outline-secondary">

                    <i data-lucide="x"></i>

                    Clear

                </a>

            </div>

        </div>

    </form>

</div>

<!-- =========================================================
     INVENTORY TABLE
     ========================================================= -->

<div class="admin-card">

    <!-- Table Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="mb-1">
                Inventory
            </h3>

            <small>
                Showing <?= count($inventory); ?> Products
            </small>

        </div>

    </div>


    <!-- =====================================================
         INVENTORY TABLE
         ===================================================== -->

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Product</th>

                    <th>SKU</th>

                    <th>Category</th>

                    <th>Stock</th>

                    <th>Low Stock Alert</th>

                    <th>Stock Status</th>

                    <th>Last Updated</th>

                    <th width="120">
                        Actions
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php if (!empty($inventory)): ?>

                    <?php foreach ($inventory as $item): ?>

                        <?php

                        /* =================================================
                           PRODUCT VALUES
                           ================================================= */

                        $productId = (int) ($item['product_id'] ?? 0);

                        $productName = $item['name'] ?? '';

                        $sku = $item['sku'] ?? '';

                        $categoryName = $item['category_name'] ?? '';


                        /* =================================================
                           INVENTORY VALUES
                           ================================================= */

                        $quantity = (int) ($item['quantity'] ?? 0);

                        $lowStockLevel = (int) (
                            $item['low_stock_level'] ?? 0
                        );


                        /* =================================================
                           STOCK STATUS
                           ================================================= */

                        if ($quantity <= 0) {

                            $stockStatus = 'Out of Stock';

                            $stockClass = 'pending';
                        } elseif (
                            $lowStockLevel > 0 &&
                            $quantity <= $lowStockLevel
                        ) {

                            $stockStatus = 'Low Stock';

                            $stockClass = 'pending';
                        } else {

                            $stockStatus = 'In Stock';

                            $stockClass = 'success';
                        }

                        ?>


                        <!-- =================================================
                             INVENTORY ROW
                             ================================================= -->

                        <tr>


                            <!-- Product -->
                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div>

                                        <strong class="d-block">

                                            <?= sanitize($productName); ?>

                                        </strong>

                                        <small class="text-muted">

                                            Product #<?= $productId; ?>

                                        </small>

                                    </div>

                                </div>

                            </td>


                            <!-- SKU -->
                            <td>

                                <?= sanitize($sku); ?>

                            </td>


                            <!-- Category -->
                            <td>

                                <?= sanitize($categoryName); ?>

                            </td>


                            <!-- Quantity -->
                            <td>

                                <strong>

                                    <?= $quantity; ?>

                                </strong>

                            </td>


                            <!-- Low Stock Level -->
                            <td>

                                <?= $lowStockLevel; ?>

                            </td>


                            <!-- Stock Status -->
                            <td>

                                <span
                                    class="status <?= $stockClass; ?>">

                                    <?= $stockStatus; ?>

                                </span>

                            </td>


                            <!-- Last Updated -->
                            <td>

                                <?php if (
                                    !empty($item['inventory_updated_at'])
                                ): ?>

                                    <?= date(
                                        'M j, Y',
                                        strtotime(
                                            $item['inventory_updated_at']
                                        )
                                    ); ?>

                                <?php else: ?>

                                    <span class="text-muted">

                                        Never

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- Actions -->
                            <td>

                                <div class="d-flex gap-2">


                                    <!-- Edit Inventory -->
                                    <a
                                        href="<?= BASE_URL ?>admin/inventory-edit.php?id=<?= $productId; ?>"
                                        class="admin-icon-btn"
                                        title="Edit Inventory">

                                        <i
                                            data-lucide="square-pen">
                                        </i>

                                    </a>


                                    <!-- View Product -->
                                    <a
                                        href="<?= BASE_URL ?>admin/product-edit.php?id=<?= $productId; ?>"
                                        class="admin-icon-btn"
                                        title="View Product">

                                        <i
                                            data-lucide="package">
                                        </i>

                                    </a>


                                </div>

                            </td>

                        </tr>


                    <?php endforeach; ?>


                <?php else: ?>


                    <!-- =================================================
                         EMPTY STATE
                         ================================================= -->

                    <tr>

                        <td
                            colspan="8"
                            class="text-center py-5">

                            <div>

                                <i
                                    data-lucide="package-open"
                                    class="mb-3">
                                </i>

                                <p class="mb-0">

                                    No inventory records found.

                                </p>

                            </div>

                        </td>

                    </tr>


                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- =========================================================
     INVENTORY PAGE FOOTER / RESULT SUMMARY
     ========================================================= -->

<div class="d-flex justify-content-between align-items-center mt-4">

    <small class="text-muted">

        Showing <?= count($inventory); ?>
        inventory record<?= count($inventory) === 1 ? '' : 's'; ?>

    </small>


    <?php if (
        !empty($search) ||
        !empty($categoryFilter) ||
        !empty($stockStatus) ||
        (($sort ?? 'name') !== 'name')
    ): ?>

        <a
            href="<?= BASE_URL ?>admin/inventory.php"
            class="btn btn-sm btn-outline-secondary">

            <i data-lucide="rotate-ccw"></i>

            Reset View

        </a>

    <?php endif; ?>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>