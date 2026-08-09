<?php

$pageTitle = 'Customer Profile';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Jane Doe</h2>

        <p>

            Customer since March 2025

        </p>

    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-outline-custom custom-btn">

            <i data-lucide="mail"></i>

            Contact

        </button>

        <button class="btn btn-primary custom-btn">

            <i data-lucide="square-pen"></i>

            Edit Customer

        </button>

    </div>

</div>

<div class="row g-4">

    <div class="col-lg-4">

        <div class="admin-card mb-4 text-center">

            <img

                src="<?= BASE_URL ?>assets/images/profile/default-avatar.jpg"

                class="rounded-circle mb-3"

                width="120"

                height="120"

                alt="Customer">

            <h3>

                Jane Doe

            </h3>

            <p>

                Premium Customer

            </p>

            <span class="status success">

                Verified

            </span>

        </div>

        <div class="admin-card mb-4">

            <h3 class="mb-4">

                Contact Information

            </h3>

            <p>

                <strong>Email</strong><br>

                jane@example.com

            </p>

            <p>

                <strong>Phone</strong><br>

                +234 801 234 5678

            </p>

            <p>

                <strong>Date Joined</strong><br>

                12 March 2025

            </p>

            <p class="mb-0">

                <strong>Last Login</strong><br>

                Today, 9:32 AM

            </p>

        </div>

        <div class="admin-card">

            <h3 class="mb-4">

                Addresses

            </h3>

            <p>

                25 Ada George Road

                <br>

                Port Harcourt

                <br>

                Rivers State

                <br>

                Nigeria

            </p>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="dashboard-stats mb-4">

            <div class="admin-card stat-card">

                <div class="stat-icon revenue">

                    <i data-lucide="shopping-bag"></i>

                </div>

                <div>

                    <h3>

                        34

                    </h3>

                    <small>

                        Orders

                    </small>

                </div>

            </div>

            <div class="admin-card stat-card">

                <div class="stat-icon customers">

                    <i data-lucide="banknote"></i>

                </div>

                <div>

                    <h3>

                        ₦842k

                    </h3>

                    <small>

                        Lifetime Spend

                    </small>

                </div>

            </div>

            <div class="admin-card stat-card">

                <div class="stat-icon orders">

                    <i data-lucide="star"></i>

                </div>

                <div>

                    <h3>

                        12

                    </h3>

                    <small>

                        Reviews

                    </small>

                </div>

            </div>

            <!-- WISHLIST -->

            <!-- <div class="admin-card stat-card">

                <div class="stat-icon products">

                    <i data-lucide="heart"></i>

                </div>

                <div>

                    <h3>

                        18

                    </h3>

                    <small>

                        Wishlist

                    </small>

                </div>

            </div> -->

        </div>

        <div class="admin-card">

            <h3 class="mb-4">

                Recent Orders

            </h3>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>Order</th>

                            <th>Date</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th></th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $orders = [

                            ['#100245', '12 Jun 2026', '₦46,000', 'Delivered'],

                            ['#100210', '30 May 2026', '₦18,500', 'Delivered'],

                            ['#100189', '11 May 2026', '₦24,000', 'Processing'],

                            ['#100144', '18 Apr 2026', '₦9,500', 'Cancelled']

                        ];

                        foreach ($orders as $order):

                            $status = 'success';

                            if ($order[3] == 'Processing') $status = 'pending';

                            if ($order[3] == 'Cancelled') $status = 'shipped';

                        ?>

                            <tr>

                                <td>

                                    <strong><?= $order[0]; ?></strong>

                                </td>

                                <td>

                                    <?= $order[1]; ?>

                                </td>

                                <td>

                                    <?= $order[2]; ?>

                                </td>

                                <td>

                                    <span class="status <?= $status; ?>">

                                        <?= $order[3]; ?>

                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <button
                                            class="admin-icon-btn"
                                            title="View Order">

                                            <i data-lucide="eye"></i>

                                        </button>

                                        <button
                                            class="admin-icon-btn"
                                            title="Invoice">

                                            <i data-lucide="receipt"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="admin-card mt-4">

            <h3 class="mb-4">

                Recent Customer Activity

            </h3>

            <div class="activity-list">

                <div class="activity-item">

                    <div class="stat-icon revenue">

                        <i data-lucide="shopping-bag"></i>

                    </div>

                    <div>

                        <strong>

                            Placed Order #100245

                        </strong>

                        <br>

                        <small>

                            2 hours ago

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="stat-icon customers">

                        <i data-lucide="star"></i>

                    </div>

                    <div>

                        <strong>

                            Left a 5-star review

                        </strong>

                        <br>

                        <small>

                            Yesterday

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="stat-icon orders">

                        <i data-lucide="heart"></i>

                    </div>

                    <div>

                        <strong>

                            Added "Vitamin C Serum" to wishlist

                        </strong>

                        <br>

                        <small>

                            3 days ago

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="stat-icon products">

                        <i data-lucide="user-check"></i>

                    </div>

                    <div>

                        <strong>

                            Updated account information

                        </strong>

                        <br>

                        <small>

                            Last week

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="stat-icon revenue">

                        <i data-lucide="mail"></i>

                    </div>

                    <div>

                        <strong>

                            Subscribed to promotional emails

                        </strong>

                        <br>

                        <small>

                            March 2025

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>