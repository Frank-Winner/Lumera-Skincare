<?php

$pageTitle = 'Customer Details';

require_once __DIR__ . '/../config/app.php';

/* =========================================================
   CUSTOMER CONTROLLER
   ========================================================= */

$user = new User();

$customerId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

$customer = false;
$customerStats = [];

if ($customerId) {
    $customer = $user->getCustomerById($customerId);

    if ($customer) {
        $customerStats = $user->getSingleCustomerStats($customerId);
    }
}

/* =========================================================
   CUSTOMER DATA
   ========================================================= */

$customerName = '';
$customerEmail = '';
$customerPhone = '';
$customerImage = 'default-avatar.jpg';
$customerStatus = 'inactive';
$customerRole = 'customer';
$customerVerified = false;
$customerJoined = '';
$customerUpdated = '';

$customerOrderCount = 0;
$customerTotalSpent = 0;
$customerReviewCount = 0;
$customerAverageRating = 0;

if ($customer) {
    $customerName = $customer->fullname ?? '';
    $customerEmail = $customer->email ?? '';
    $customerPhone = $customer->phone ?? '';
    $customerImage = $customer->profile_image ?: 'default-avatar.jpg';
    $customerStatus = $customer->status ?? 'inactive';
    $customerRole = $customer->role ?? 'customer';
    $customerVerified = (bool) ($customer->email_verified ?? false);
    $customerJoined = $customer->created_at ?? '';
    $customerUpdated = $customer->updated_at ?? '';

    $customerOrderCount = (int) ($customerStats['order_count'] ?? 0);
    $customerTotalSpent = (float) ($customerStats['total_spent'] ?? 0);
}

/* =========================================================
   ORDERS ENGINE — READY
   ========================================================= */

$customerOrders = [];

$totalCustomerOrders = $customerOrderCount;
$customerPendingOrders = 0;
$customerCompletedOrders = 0;
$customerCancelledOrders = 0;

/* =========================================================
   REVIEWS ENGINE — READY
   ========================================================= */

$customerReviews = [];

$totalCustomerReviews = 0;
$customerAverageReviewRating = 0;

require_once __DIR__ . '/includes/header.php';

?>

<!-- =========================================================
     PAGE HEADER
     ========================================================= -->

<div class="dashboard-header">

    <div>

        <h2>Customer Details</h2>

        <p>
            View customer account information, orders and reviews.
        </p>

    </div>

    <div>

        <a
            href="<?= BASE_URL ?>admin/customers.php"
            class="btn btn-outline-custom custom-btn btn-primary">

            <i data-lucide="arrow-left"></i>

            Back to Customers

        </a>

    </div>

</div>


<?php if ($customer): ?>

    <!-- =====================================================
     CUSTOMER PROFILE
     ===================================================== -->

    <div class="admin-card mb-4">

        <div class="d-flex justify-content-between align-items-center gap-4">

            <div class="d-flex align-items-center gap-3">

                <img
                    src="<?= BASE_URL ?>assets/images/profile/<?= sanitize($customerImage); ?>"
                    class="product-thumb"
                    alt="Customer">

                <div>

                    <h3 class="mb-1">
                        <?= sanitize($customerName); ?>
                    </h3>

                    <p class="mb-1">
                        <?= sanitize($customerEmail); ?>
                    </p>

                    <small>
                        Customer since <?= sanitize($customerJoined); ?>
                    </small>

                </div>

            </div>


            <div class="d-flex align-items-center gap-3">

                <span class="status <?= $customerStatus === 'active' ? 'success' : 'pending'; ?>">

                    <?= ucfirst($customerStatus); ?>

                </span>


                <?php if ($customerStatus === 'active'): ?>

                    <a
                        href="<?= BASE_URL ?>admin/customer-status.php?id=<?= $customerId; ?>&action=deactivate&return=customer-view"
                        class="admin-icon-btn customer-deactivate-btn"
                        data-customer-name="<?= sanitize($customerName); ?>"
                        title="Deactivate Customer">

                        <i data-lucide="user-x"></i>

                    </a>

                <?php else: ?>

                    <a
                        href="<?= BASE_URL ?>admin/customer-status.php?id=<?= $customerId; ?>&action=activate&return=customer-view"
                        class="admin-icon-btn"
                        title="Activate Customer">

                        <i data-lucide="user-check"></i>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- =====================================================
         CUSTOMER STATISTICS
         ===================================================== -->

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-4">

            <div class="admin-card stat-card">

                <div class="stat-icon customers">

                    <i data-lucide="shopping-bag"></i>

                </div>

                <div>

                    <h3>
                        <?= $customerOrderCount; ?>
                    </h3>

                    <small>
                        Total Orders
                    </small>

                </div>

            </div>

        </div>


        <div class="col-md-6 col-xl-5">

            <div class="admin-card stat-card">

                <div class="stat-icon revenue">

                    <i data-lucide="badge-dollar-sign"></i>

                </div>

                <div>

                    <h3>
                        ₦<?= number_format($customerTotalSpent, 2); ?>
                    </h3>

                    <small>
                        Total Spent
                    </small>

                </div>

            </div>

        </div>


        <div class="col-md-6 col-xl-3">

            <div class="admin-card stat-card">

                <div class="stat-icon orders">

                    <i data-lucide="message-square"></i>

                </div>

                <div>

                    <h3>
                        <?= $customerReviewCount; ?>
                    </h3>

                    <small>
                        Reviews
                    </small>

                </div>

            </div>

        </div>


        <div class="col-md-6 col-xl-3">

            <div class="admin-card stat-card">

                <div class="stat-icon products">

                    <i data-lucide="star"></i>

                </div>

                <div>

                    <h3>
                        <?= number_format($customerAverageRating, 1); ?>
                    </h3>

                    <small>
                        Average Rating
                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         CUSTOMER INFORMATION
         ===================================================== -->

    <div class="admin-card mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="mb-0">
                Account Information
            </h3>

        </div>


        <div class="row g-4">

            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Full Name
                </small>

                <strong>
                    <?= sanitize($customerName); ?>
                </strong>

            </div>


            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Email Address
                </small>

                <strong>
                    <?= sanitize($customerEmail); ?>
                </strong>

            </div>


            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Phone
                </small>

                <strong>
                    <?= sanitize($customerPhone ?: '—'); ?>
                </strong>

            </div>


            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Email Verification
                </small>

                <strong>
                    <?= $customerVerified ? 'Verified' : 'Not Verified'; ?>
                </strong>

            </div>


            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Account Created
                </small>

                <strong>
                    <?= sanitize($customerJoined); ?>
                </strong>

            </div>


            <div class="col-md-6">

                <small class="text-muted d-block mb-1">
                    Last Updated
                </small>

                <strong>
                    <?= sanitize($customerUpdated ?: '—'); ?>
                </strong>

            </div>

        </div>

    </div>


    <!-- =====================================================
         ORDER SUMMARY
         ===================================================== -->

    <div class="admin-card mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="mb-0">
                Orders
            </h3>

            <small>
                <?= $totalCustomerOrders; ?> Orders
            </small>

        </div>


        <div class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="customer-detail-stat">

                    <strong>
                        <?= $customerPendingOrders; ?>
                    </strong>

                    <small>
                        Pending
                    </small>

                </div>

            </div>


            <div class="col-md-4">

                <div class="customer-detail-stat">

                    <strong>
                        <?= $customerCompletedOrders; ?>
                    </strong>

                    <small>
                        Completed
                    </small>

                </div>

            </div>


            <div class="col-md-4">

                <div class="customer-detail-stat">

                    <strong>
                        <?= $customerCancelledOrders; ?>
                    </strong>

                    <small>
                        Cancelled
                    </small>

                </div>

            </div>

        </div>


        <!-- =================================================
             ORDER HISTORY — ORDERS ENGINE READY
             ================================================= -->

        <?php if (!empty($customerOrders)): ?>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>Order</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($customerOrders as $order): ?>

                            <tr>

                                <td>
                                    #<?= (int) $order->id; ?>
                                </td>

                                <td>
                                    <?= sanitize($order->created_at ?? '—'); ?>
                                </td>

                                <td>
                                    <?= (int) ($order->item_count ?? 0); ?>
                                </td>

                                <td>
                                    ₦<?= number_format((float) ($order->total ?? 0), 2); ?>
                                </td>

                                <td>

                                    <span class="status <?= sanitize($order->status_class ?? 'pending'); ?>">

                                        <?= sanitize($order->status_label ?? 'Pending'); ?>

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="<?= BASE_URL ?>admin/order-view.php?id=<?= (int) $order->id; ?>"
                                        class="admin-icon-btn"
                                        title="View Order">

                                        <i data-lucide="eye"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="text-center py-5">

                <i
                    data-lucide="shopping-bag"
                    class="mb-3">
                </i>

                <p class="mb-0">
                    This customer has no orders yet.
                </p>

            </div>

        <?php endif; ?>

    </div>


    <!-- =====================================================
         REVIEW SUMMARY
         ===================================================== -->

    <div class="admin-card mb-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="mb-0">
                Reviews
            </h3>

            <small>
                <?= $totalCustomerReviews; ?> Reviews
            </small>

        </div>


        <!-- =================================================
             REVIEW HISTORY — REVIEWS ENGINE READY
             ================================================= -->

        <?php if (!empty($customerReviews)): ?>

            <div class="customer-reviews">

                <?php foreach ($customerReviews as $review): ?>

                    <div class="customer-review-item">

                        <div class="d-flex justify-content-between align-items-start">

                            <div>

                                <strong>
                                    <?= sanitize($review->product_name ?? 'Product'); ?>
                                </strong>

                                <div class="mt-1">

                                    <?php

                                    $reviewRating = (int) ($review->rating ?? 0);

                                    for ($star = 1; $star <= 5; $star++):

                                    ?>

                                        <i
                                            data-lucide="star"
                                            class="<?= $star <= $reviewRating ? 'filled' : ''; ?>">
                                        </i>

                                    <?php endfor; ?>

                                </div>

                            </div>


                            <small>
                                <?= sanitize($review->created_at ?? '—'); ?>
                            </small>

                        </div>


                        <p class="mt-3 mb-0">

                            <?= sanitize($review->comment ?? ''); ?>

                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="text-center py-5">

                <i
                    data-lucide="message-square"
                    class="mb-3">
                </i>

                <p class="mb-0">
                    This customer has not submitted any reviews yet.
                </p>

            </div>

        <?php endif; ?>

    </div>


<?php else: ?>

    <!-- =====================================================
         CUSTOMER NOT FOUND
         ===================================================== -->

    <div class="admin-card text-center py-5">

        <i
            data-lucide="user-round-x"
            class="mb-3">
        </i>

        <h3>
            Customer Not Found
        </h3>

        <p>
            The requested customer could not be found.
        </p>

        <a
            href="<?= BASE_URL ?>admin/customers.php"
            class="btn btn-outline-custom custom-btn btn-primary">

            <i data-lucide="arrow-left"></i>

            Back to Customers

        </a>

    </div>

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