<?php

$pageTitle = 'Categories';
require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/admin-auth.php';

/*
|--------------------------------------------------------------------------
| Category Engine
|--------------------------------------------------------------------------
*/

$category = new Category();

/*
|--------------------------------------------------------------------------
| Filters
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');

$status = trim($_GET['status'] ?? '');

$sort = trim($_GET['sort'] ?? 'name');

/*
|--------------------------------------------------------------------------
| Flash Message
|--------------------------------------------------------------------------
*/

$success = Session::flash('success');

/*
|--------------------------------------------------------------------------
| Statistics
|--------------------------------------------------------------------------
*/

$totalCategories = $category->count();

$activeCategories = $category->countActive();

$inactiveCategories = $category->countInactive();

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

$categories = $category->getAll(

    $search,

    $status,

    $sort

);

?>

<div class="dashboard-header">

    <div>

        <h2>Categories</h2>

        <p>

            Organize your store catalogue into product categories.

        </p>

    </div>

    <a
        href="<?= BASE_URL ?>/admin/category-create.php"
        class="btn btn-primary custom-btn">

        <i data-lucide="plus"></i>

        Add Category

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

            <i data-lucide="grid-2x2"></i>

        </div>

        <div>

            <h3><?= $totalCategories; ?></h3>

            <small>Total Categories</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon revenue">

            <i data-lucide="check-circle-2"></i>

        </div>

        <div>

            <h3><?= $activeCategories; ?></h3>

            <small>Active</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon orders">

            <i data-lucide="eye-off"></i>

        </div>

        <div>

            <h3><?= $inactiveCategories; ?></h3>

            <small>Hidden</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon customers">

            <i data-lucide="package"></i>

        </div>

        <div>

            <h3>0</h3>

            <small>Products</small>

        </div>

    </div>

</div>

<div class="admin-card mb-4">

    <form method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-lg-4">

                <label class="form-label">

                    Search

                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search categories..."
                    value="<?= sanitize($search); ?>">

            </div>

            <div class="col-lg-3">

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
                        <?= $status === 'active' ? 'selected' : ''; ?>>

                        Active

                    </option>

                    <option
                        value="inactive"
                        <?= $status === 'inactive' ? 'selected' : ''; ?>>

                        Hidden

                    </option>

                </select>

            </div>

            <div class="col-lg-3">

                <label class="form-label">

                    Sort By

                </label>

                <select
                    name="sort"
                    class="form-select">

                    <option
                        value="name"
                        <?= $sort === 'name' ? 'selected' : ''; ?>>

                        Name

                    </option>

                    <option
                        value="newest"
                        <?= $sort === 'newest' ? 'selected' : ''; ?>>

                        Newest

                    </option>

                    <option
                        value="oldest"
                        <?= $sort === 'oldest' ? 'selected' : ''; ?>>

                        Oldest

                    </option>

                </select>

            </div>

            <div class="col-lg-2 d-grid">

                <button class="btn btn-primary custom-btn">

                    Apply

                </button>

            </div>

        </div>

    </form>

</div>
<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">

            Category List

        </h3>

        <small>

            Showing <?= count($categories); ?> Categories

        </small>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Category</th>

                    <th>Products</th>

                    <th>Slug</th>

                    <th>Status</th>

                    <th width="170">

                        Actions

                    </th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($categories)) : ?>

                    <?php foreach ($categories as $item) : ?>

                        <?php

                        $statusClass = $item['status'] === 'active'
                            ? 'success'
                            : 'pending';

                        ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <img
                                        src="<?= BASE_URL ?>uploads/categories/<?= $item['image']; ?>"
                                        class="product-thumb"
                                        alt="<?= sanitize($item['name']); ?>">

                                    <div>

                                        <strong>

                                            <?= sanitize($item['name']); ?>

                                        </strong>

                                        <small>

                                            <?= sanitize($item['description']); ?>

                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                0 Products

                            </td>

                            <td>

                                <span class="text-muted">

                                    <?= sanitize($item['slug']); ?>

                                </span>

                            </td>

                            <td>

                                <span class="status <?= $statusClass; ?>">

                                    <?= ucfirst($item['status']); ?>

                                </span>

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="<?= BASE_URL ?>admin/category-edit.php?id=<?= $item['id']; ?>"
                                        class="admin-icon-btn"
                                        title="Edit">

                                        <i data-lucide="square-pen"></i>

                                    </a>

                                    <?php if ($item['status'] === 'active') : ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/category-status.php?id=<?= $item['id']; ?>&action=deactivate"
                                            class="admin-icon-btn"
                                            title="Deactivate">

                                            <i data-lucide="eye-off"></i>

                                        </a>

                                    <?php else : ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/category-status.php?id=<?= $item['id']; ?>&action=activate"
                                            class="admin-icon-btn"
                                            title="Activate">

                                            <i data-lucide="eye"></i>

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            No categories found.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>
    <nav class="mt-4">

        <ul class="pagination justify-content-end">

            <li class="page-item disabled">

                <a class="page-link" href="#">

                    Previous

                </a>

            </li>

            <li class="page-item active">

                <a class="page-link" href="#">

                    1

                </a>

            </li>

            <li class="page-item">

                <a class="page-link" href="#">

                    Next

                </a>

            </li>

        </ul>

    </nav>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>