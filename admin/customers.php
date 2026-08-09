<?php

$pageTitle = 'Customers';

require_once __DIR__ . '/includes/header.php';

/* =========================================================
   PAGE DATA — WILL BE POPULATED BY CUSTOMER CONTROLLER
   ========================================================= */

// $search = trim($_GET['search'] ?? '');
// $status = trim($_GET['status'] ?? '');
// $sort = trim($_GET['sort'] ?? 'newest');

// $customers = [];
// $totalCustomers = 0;
// $activeCustomers = 0;
// $inactiveCustomers = 0;
// $newCustomers = 0;
// $totalRevenue = 0;

$pageTitle = 'Customers';

/* =========================================================
   CUSTOMER CONTROLLER
   ========================================================= */

$user = new User();

/* Filters */

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');

/* Pagination */

$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($currentPage - 1) * $perPage;

/* Customer Statistics */

$stats = $user->getCustomerStats();

$totalCustomers = (int) ($stats['total_customers'] ?? 0);
$activeCustomers = (int) ($stats['active_customers'] ?? 0);
$inactiveCustomers = (int) ($stats['inactive_customers'] ?? 0);
$newCustomers = (int) ($stats['new_customers'] ?? 0);
$totalRevenue = (float) ($stats['total_revenue'] ?? 0);

/* Customer Directory */

$customers = $user->getCustomers(
    $search,
    $status,
    $sort,
    $perPage,
    $offset
);

/* Filtered Customer Count */

$totalFilteredCustomers = $user->countFilteredCustomers(
    $search,
    $status
);

/* Pagination */

$totalPages = max(
    1,
    (int) ceil($totalFilteredCustomers / $perPage)
);

/* Prevent invalid page numbers */

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;

    $offset = ($currentPage - 1) * $perPage;

    $customers = $user->getCustomers(
        $search,
        $status,
        $sort,
        $perPage,
        $offset
    );
}

// require_once __DIR__ . '/includes/header.php';


?>

<!-- =========================================================
     PAGE HEADER
     ========================================================= -->

<div class="dashboard-header">

    <div>
        <h2>Customers</h2>

        <p>
            Manage your customer accounts and purchase history.
        </p>
    </div>

</div>


<!-- =========================================================
     CUSTOMER STATISTICS
     ========================================================= -->

<div class="row g-4 mb-4 stats">

    <div class="col-md-6 col-xl-4">

        <div class="admin-card stat-card">

            <div class="stat-icon customers">

                <i data-lucide="users"></i>

            </div>

            <div>

                <h3>
                    <?= $totalCustomers; ?>
                </h3>

                <small>
                    Total Customers
                </small>

            </div>

        </div>

    </div>


    <div class="col-md-6 col-xl-4">

        <div class="admin-card stat-card">

            <div class="stat-icon revenue">

                <i data-lucide="user-check"></i>

            </div>

            <div>

                <h3>
                    <?= $activeCustomers; ?>
                </h3>

                <small>
                    Active
                </small>

            </div>

        </div>

    </div>


    <div class="col-md-6 col-xl-4">

        <div class="admin-card stat-card">

            <div class="stat-icon orders">

                <i data-lucide="user-plus"></i>

            </div>

            <div>

                <h3>
                    <?= $newCustomers; ?>
                </h3>

                <small>
                    New This Month
                </small>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-6">

        <div class="admin-card stat-card">

            <div class="stat-icon products">

                <i data-lucide="badge-dollar-sign"></i>

            </div>

            <div>

                <h3>
                    ₦<?= number_format($totalRevenue, 2); ?>
                </h3>

                <small>
                    Total Revenue
                </small>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     CUSTOMER FILTERS
     ========================================================= -->

<div class="admin-card mb-4">

    <form method="GET">

        <div class="row g-3 align-items-end">

            <!-- Search -->

            <div class="col-lg-4">

                <label class="form-label">
                    Search Customer
                </label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Name or email..."
                    value="<?= sanitize($search); ?>">

            </div>


            <!-- Status -->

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

                        Inactive

                    </option>

                </select>

            </div>


            <!-- Sort -->

            <div class="col-lg-3">

                <label class="form-label">
                    Sort By
                </label>

                <select
                    name="sort"
                    class="form-select">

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

                    <option
                        value="name"
                        <?= $sort === 'name' ? 'selected' : ''; ?>>

                        Name: A–Z

                    </option>

                    <option
                        value="orders"
                        <?= $sort === 'orders' ? 'selected' : ''; ?>>

                        Most Orders

                    </option>

                    <option
                        value="spending"
                        <?= $sort === 'spending' ? 'selected' : ''; ?>>

                        Highest Spending

                    </option>

                </select>

            </div>


            <!-- Filter -->

            <div class="col-lg-2 d-grid">

                <button
                    type="submit"
                    class="btn btn-outline-custom btn-primary custom-btn">

                    <i data-lucide="filter"></i>

                    Apply

                </button>

            </div>

        </div>


        <!-- Clear Filters -->

        <?php if ($search !== '' || $status !== '' || $sort !== 'newest'): ?>

            <div class="mt-3">

                <a
                    href="<?= BASE_URL ?>admin/customers.php"
                    class="btn btn-sm btn-outline-secondary">

                    <i data-lucide="x"></i>

                    Clear Filters

                </a>

            </div>

        <?php endif; ?>

    </form>

</div>


<!-- =========================================================
     CUSTOMER DIRECTORY
     ========================================================= -->

<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">
            Customer Directory
        </h3>

        <small>
            Showing <?= count($customers); ?> Customers
        </small>

    </div>


    <!-- =====================================================
         CUSTOMER TABLE
         ===================================================== -->

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>
                        Customer
                    </th>

                    <th>
                        Phone
                    </th>

                    <th>
                        Orders
                    </th>

                    <th>
                        Total Spent
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Actions
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php if (!empty($customers)): ?>

                    <?php foreach ($customers as $customer): ?>

                        <?php

                        $customerId = (int) ($customer->id ?? 0);
                        $customerName = $customer->fullname ?? '';
                        $customerEmail = $customer->email ?? '';
                        $customerPhone = $customer->phone ?? '';
                        $customerOrders = (int) ($customer->order_count ?? 0);
                        $customerSpent = (float) ($customer->total_spent ?? 0);
                        $customerStatus = $customer->status ?? 'inactive';

                        $statusClass = $customerStatus === 'active'
                            ? 'success'
                            : 'pending';

                        ?>

                        <tr>

                            <!-- Customer -->

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <img
                                        src="<?= BASE_URL ?>assets/images/profile/default-avatar.jpg"
                                        class="product-thumb"
                                        alt="Customer">

                                    <div>

                                        <strong class="d-block">

                                            <?= sanitize($customerName); ?>

                                        </strong>

                                        <small>

                                            <?= sanitize($customerEmail); ?>

                                        </small>

                                    </div>

                                </div>

                            </td>


                            <!-- Phone -->

                            <td>

                                <?= sanitize($customerPhone ?: '—'); ?>

                            </td>


                            <!-- Orders -->

                            <td>

                                <?= $customerOrders; ?>

                            </td>


                            <!-- Total Spent -->

                            <td>

                                ₦<?= number_format($customerSpent, 2); ?>

                            </td>


                            <!-- Status -->

                            <td>

                                <span class="status <?= $statusClass; ?>">

                                    <?= ucfirst($customerStatus); ?>

                                </span>

                            </td>


                            <!-- Actions -->

                            <td>

                                <div class="d-flex gap-2">

                                    <!-- View Customer -->

                                    <a
                                        href="<?= BASE_URL ?>admin/customer-view.php?id=<?= $customerId; ?>"
                                        class="admin-icon-btn"
                                        title="View Customer">

                                        <i data-lucide="eye"></i>

                                    </a>


                                    <!-- Activate / Deactivate -->

                                    <?php if ($customerStatus === 'active'): ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/customer-status.php?id=<?= $customerId; ?>&action=deactivate"
                                            class="admin-icon-btn customer-deactivate-btn"
                                            data-customer-name="<?= sanitize($customerName); ?>"
                                            title="Deactivate Customer">

                                            <i data-lucide="user-x"></i>

                                        </a>

                                    <?php else: ?>

                                        <a
                                            href="<?= BASE_URL ?>admin/customer-status.php?id=<?= $customerId; ?>&action=activate"
                                            class="admin-icon-btn"
                                            title="Activate Customer">

                                            <i data-lucide="user-check"></i>

                                        </a>

                                    <?php endif; ?>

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
                            colspan="6"
                            class="text-center py-5">

                            <div>

                                <i
                                    data-lucide="users-round"
                                    class="mb-3">
                                </i>

                                <p class="mb-0">

                                    No customers found.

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
     PAGINATION
     ========================================================= -->

<?php if (!empty($customers)): ?>

    <nav class="mt-4">

        <ul class="pagination justify-content-end">

            <!-- Previous -->

            <li
                class="page-item <?= $currentPage <= 1 ? 'disabled' : ''; ?>">

                <a
                    class="page-link"
                    href="<?= $currentPage > 1
                                ? BASE_URL . 'admin/customers.php?' . http_build_query([
                                    'search' => $search,
                                    'status' => $status,
                                    'sort' => $sort,
                                    'page' => $currentPage - 1
                                ])
                                : '#'; ?>">

                    Previous

                </a>

            </li>


            <!-- Page Numbers -->

            <?php for ($page = 1; $page <= $totalPages; $page++): ?>

                <li
                    class="page-item <?= $page === $currentPage ? 'active' : ''; ?>">

                    <a
                        class="page-link"
                        href="<?= BASE_URL . 'admin/customers.php?' . http_build_query([
                                    'search' => $search,
                                    'status' => $status,
                                    'sort' => $sort,
                                    'page' => $page
                                ]); ?>">

                        <?= $page; ?>

                    </a>

                </li>

            <?php endfor; ?>


            <!-- Next -->

            <li
                class="page-item <?= $currentPage >= $totalPages ? 'disabled' : ''; ?>">

                <a
                    class="page-link"
                    href="<?= $currentPage < $totalPages
                                ? BASE_URL . 'admin/customers.php?' . http_build_query([
                                    'search' => $search,
                                    'status' => $status,
                                    'sort' => $sort,
                                    'page' => $currentPage + 1
                                ])
                                : '#'; ?>">

                    Next

                </a>

            </li>

        </ul>

    </nav>

<?php endif; ?>


<!-- =========================================================
     DEACTIVATION CONFIRMATION MODAL
     ========================================================= -->

<div
    class="customer-confirm-modal"
    id="deactivateModal"
    aria-hidden="true">

    ```
    <div class="customer-confirm-backdrop"></div>

    <div
        class="customer-confirm-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deactivateModalTitle">

        <div class="customer-confirm-icon">
            <i data-lucide="user-round-x"></i>
        </div>

        <div class="customer-confirm-content">

            <h4 id="deactivateModalTitle">
                Deactivate Customer?
            </h4>

            <p>
                You are about to deactivate
                <strong id="deactivateCustomerName"></strong>.
            </p>

            <p class="customer-confirm-warning">
                This customer will no longer be able to use their
                account until it is activated again.
            </p>

        </div>

        <div class="customer-confirm-actions">

            <button
                type="button"
                class="btn btn-outline-secondary"
                id="cancelDeactivate">

                Cancel

            </button>

            <a
                href="#"
                class="btn btn-danger"
                id="confirmDeactivate">

                Deactivate Customer

            </a>

        </div>

    </div>
    ```

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('deactivateModal');
        const nameElement = document.getElementById('deactivateCustomerName');
        const confirmButton = document.getElementById('confirmDeactivate');
        const cancelButton = document.getElementById('cancelDeactivate');
        const backdrop = modal.querySelector('.customer-confirm-backdrop');

        document.querySelectorAll('.customer-deactivate-btn').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();

                nameElement.textContent = this.dataset.customerName;
                confirmButton.href = this.href;

                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
            });
        });

        function closeModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        }

        cancelButton.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    });
</script>



<?php

require_once __DIR__ . '/includes/footer.php';

?>