<?php

$pageTitle = 'Marketing';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Marketing</h2>

        <p>

            Promotions, coupons and campaign management.

        </p>

    </div>

    <a
        href="#"
        class="btn btn-primary custom-btn">

        <i data-lucide="plus"></i>

        New Coupon

    </a>

</div>

<div class="dashboard-stats mb-4">

    <div class="admin-card stat-card">

        <div class="stat-icon revenue">

            <i data-lucide="ticket-percent"></i>

        </div>

        <div>

            <h3>18</h3>

            <small>Coupons</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon orders">

            <i data-lucide="badge-percent"></i>

        </div>

        <div>

            <h3>7</h3>

            <small>Active Campaigns</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon customers">

            <i data-lucide="gift"></i>

        </div>

        <div>

            <h3>1,428</h3>

            <small>Coupon Uses</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon products">

            <i data-lucide="banknote"></i>

        </div>

        <div>

            <h3>₦4.2M</h3>

            <small>Discount Given</small>

        </div>

    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-4">

        <div class="admin-card">

            <h4>

                Summer Glow

            </h4>

            <p>

                20% off Serums

            </p>

            <span class="status success">

                Running

            </span>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="admin-card">

            <h4>

                Weekend Flash Sale

            </h4>

            <p>

                15% Storewide

            </p>

            <span class="status pending">

                Upcoming

            </span>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="admin-card">

            <h4>

                Free Shipping

            </h4>

            <p>

                Orders above ₦30,000

            </p>

            <span class="status shipped">

                Automatic

            </span>

        </div>

    </div>

</div>

<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>

            Coupon Codes

        </h3>

        <a href="#" class="btn btn-outline-custom custom-btn">

            Generate Coupon

        </a>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Code</th>

                    <th>Type</th>

                    <th>Discount</th>

                    <th>Usage</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $coupons = [

                    ['WELCOME10', 'Percentage', '10%', '132', 'Active'],

                    ['GLOW20', 'Percentage', '20%', '58', 'Active'],

                    ['SHIPFREE', 'Shipping', 'Free Shipping', '230', 'Active'],

                    ['FLASH15', 'Percentage', '15%', '0', 'Scheduled'],

                    ['VIP5000', 'Fixed', '₦5,000', '17', 'Expired']

                ];

                foreach ($coupons as $coupon):

                    $status = 'success';

                    if ($coupon[4] == 'Scheduled') $status = 'pending';

                    if ($coupon[4] == 'Expired') $status = 'shipped';

                ?>

                    <tr>

                        <td>

                            <strong>

                                <?= $coupon[0]; ?>

                            </strong>

                        </td>

                        <td>

                            <?= $coupon[1]; ?>

                        </td>

                        <td>

                            <?= $coupon[2]; ?>

                        </td>

                        <td>

                            <?= $coupon[3]; ?>

                        </td>

                        <td>

                            <span class="status <?= $status; ?>">

                                <?= $coupon[4]; ?>

                            </span>

                        </td>

                        <td>

                            <div class="d-flex gap-2">
                                <button
                                    class="admin-icon-btn"
                                    title="View">

                                    <i data-lucide="eye"></i>

                                </button>

                                <button
                                    class="admin-icon-btn"
                                    title="Edit">

                                    <i data-lucide="square-pen"></i>

                                </button>

                                <button
                                    class="admin-icon-btn"
                                    title="Copy Code">

                                    <i data-lucide="copy"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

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

                    2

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