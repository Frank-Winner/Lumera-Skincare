<?php

$pageTitle = 'Reviews';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Reviews</h2>

        <p>

            Moderate customer reviews and ratings.

        </p>

    </div>

</div>

<div class="dashboard-stats mb-4">

    <div class="admin-card stat-card">

        <div class="stat-icon customers">

            <i data-lucide="star"></i>

        </div>

        <div>

            <h3>4.8</h3>

            <small>Average Rating</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon revenue">

            <i data-lucide="message-square"></i>

        </div>

        <div>

            <h3>684</h3>

            <small>Total Reviews</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon orders">

            <i data-lucide="check-check"></i>

        </div>

        <div>

            <h3>652</h3>

            <small>Approved</small>

        </div>

    </div>

    <div class="admin-card stat-card">

        <div class="stat-icon products">

            <i data-lucide="triangle-alert"></i>

        </div>

        <div>

            <h3>32</h3>

            <small>Pending Review</small>

        </div>

    </div>

</div>

<div class="admin-card mb-4">

    <div class="row">

        <div class="col-lg-6">

            <h4 class="mb-4">

                Rating Breakdown

            </h4>

            <div class="mb-3">

                <div class="d-flex justify-content-between">

                    <span>★★★★★</span>

                    <strong>520</strong>

                </div>

                <div class="progress">

                    <div class="progress-bar bg-success" style="width:82%"></div>

                </div>

            </div>

            <div class="mb-3">

                <div class="d-flex justify-content-between">

                    <span>★★★★☆</span>

                    <strong>108</strong>

                </div>

                <div class="progress">

                    <div class="progress-bar bg-primary" style="width:16%"></div>

                </div>

            </div>

            <div class="mb-3">

                <div class="d-flex justify-content-between">

                    <span>★★★☆☆</span>

                    <strong>31</strong>

                </div>

                <div class="progress">

                    <div class="progress-bar bg-warning" style="width:5%"></div>

                </div>

            </div>

            <div class="mb-3">

                <div class="d-flex justify-content-between">

                    <span>★★☆☆☆</span>

                    <strong>14</strong>

                </div>

                <div class="progress">

                    <div class="progress-bar bg-info" style="width:2%"></div>

                </div>

            </div>

            <div>

                <div class="d-flex justify-content-between">

                    <span>★☆☆☆☆</span>

                    <strong>11</strong>

                </div>

                <div class="progress">

                    <div class="progress-bar bg-danger" style="width:2%"></div>

                </div>

            </div>

        </div>

        <div class="col-lg-6 d-flex align-items-center justify-content-center">

            <div class="text-center">

                <h1 class="display-2 fw-bold">

                    4.8

                </h1>

                <p>

                    Based on 684 verified customer reviews

                </p>

            </div>

        </div>

    </div>

</div>

<div class="admin-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>

            Latest Reviews

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Customer</th>

                    <th>Product</th>

                    <th>Rating</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $reviews = [

                    ['Jane Doe', 'Vitamin C Serum', '★★★★★', 'Approved'],

                    ['John Smith', 'Hydrating Cleanser', '★★★★☆', 'Approved'],

                    ['Grace Peter', 'Night Repair Cream', '★★★★★', 'Approved'],

                    ['David James', 'Glow Toner', '★★★☆☆', 'Pending'],

                    ['Sarah Cole', 'Perfume Collection', '★★★★★', 'Approved']
                ];

                foreach ($reviews as $review):

                    $status = $review[3] == 'Approved' ? 'success' : 'pending';

                ?>

                    <tr>

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                <img

                                    src="<?= BASE_URL ?>assets/images/profile/default-avatar.jpg"

                                    class="product-thumb"

                                    alt="Customer">

                                <div>

                                    <strong><?= $review[0]; ?></strong>

                                    <small>Verified Buyer</small>

                                </div>

                            </div>

                        </td>

                        <td>

                            <?= $review[1]; ?>

                        </td>

                        <td>

                            <?= $review[2]; ?>

                        </td>

                        <td>

                            <span class="status <?= $status; ?>">

                                <?= $review[3]; ?>

                            </span>

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <button
                                    class="admin-icon-btn"
                                    title="View Review">

                                    <i data-lucide="eye"></i>

                                </button>

                                <button
                                    class="admin-icon-btn"
                                    title="Approve">

                                    <i data-lucide="badge-check"></i>

                                </button>

                                <button
                                    class="admin-icon-btn"
                                    title="Delete">

                                    <i data-lucide="trash-2"></i>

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