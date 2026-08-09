<?php

$pageTitle = 'Orders';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Orders</h2>

        <p>Monitor customer orders and fulfilment.</p>

    </div>

</div>

<div class="dashboard-stats mb-4">

    <div class="admin-card stat-card">

        <div class="stat-icon orders">
            <i data-lucide="shopping-cart"></i>
        </div>

        <div>

            <h3>128</h3>

            <small>Total Orders</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon revenue">
            <i data-lucide="circle-check-big"></i>
        </div>

        <div>

            <h3>94</h3>

            <small>Completed</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon customers">
            <i data-lucide="clock-3"></i>
        </div>

        <div>

            <h3>21</h3>

            <small>Pending</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon products">
            <i data-lucide="truck"></i>
        </div>

        <div>

            <h3>13</h3>

            <small>Shipped</small>

        </div>

    </div>

</div>

<div class="admin-card mb-4">

    <div class="row g-3 align-items-end">

        <div class="col-lg-4">

            <label class="form-label">

                Search Orders

            </label>

            <input
                type="text"
                class="form-control"
                placeholder="Order ID or customer...">

        </div>

        <div class="col-lg-3">

            <label class="form-label">

                Status

            </label>

            <select class="form-select">

                <option>All Status</option>
                <option>Pending</option>
                <option>Paid</option>
                <option>Shipped</option>
                <option>Delivered</option>

            </select>

        </div>

        <div class="col-lg-3">

            <label class="form-label">

                Payment

            </label>

            <select class="form-select">

                <option>All</option>
                <option>Paid</option>
                <option>Unpaid</option>

            </select>

        </div>

        <div class="col-lg-2 d-grid">

            <button class="btn btn-outline-custom custom-btn">

                Filter

            </button>

        </div>

    </div>

</div>

<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">

            Latest Orders

        </h3>

        <small>

            128 Total Orders

        </small>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Order ID</th>

                    <th>Customer</th>

                    <th>Date</th>

                    <th>Total</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $orders = [

                    ['#1001', 'Jane Doe', '12 Jun 2026', '₦28,500', 'Delivered'],

                    ['#1002', 'John Smith', '12 Jun 2026', '₦18,200', 'Pending'],

                    ['#1003', 'David James', '13 Jun 2026', '₦56,000', 'Paid'],

                    ['#1004', 'Sarah Cole', '13 Jun 2026', '₦14,300', 'Shipped'],

                    ['#1005', 'Grace Peter', '14 Jun 2026', '₦32,700', 'Delivered'],

                    ['#1006', 'Michael Paul', '15 Jun 2026', '₦22,100', 'Pending']

                ];

                foreach ($orders as $order):

                    $status = 'success';

                    if ($order[4] == 'Pending') $status = 'pending';

                    if ($order[4] == 'Shipped') $status = 'shipped';

                ?>

                    <tr>

                        <td>

                            <strong><?= $order[0]; ?></strong>

                        </td>

                        <td><?= $order[1]; ?></td>

                        <td><?= $order[2]; ?></td>

                        <td><?= $order[3]; ?></td>

                        <td>

                            <span class="status <?= $status; ?>">

                                <?= $order[4]; ?>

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

                    3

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