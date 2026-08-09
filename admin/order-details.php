<?php

$pageTitle = 'Order Details';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Order #100245</h2>

        <p>

            Placed on 12 June 2026 at 2:18 PM

        </p>

    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-outline-custom custom-btn">

            <i data-lucide="printer"></i>

            Print Invoice

        </button>

        <button class="btn btn-primary custom-btn">

            <i data-lucide="truck"></i>

            Update Status

        </button>

    </div>

</div>

<div class="row g-4">

    <div class="col-lg-8">

        <div class="admin-card mb-4">

            <h3 class="mb-4">

                Ordered Products

            </h3>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>Product</th>

                            <th>Price</th>

                            <th>Qty</th>

                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <img

                                        src="<?= BASE_URL ?>assets/images/products/product-1.jpg"

                                        class="product-thumb"

                                        alt="">

                                    <div>

                                        <strong>

                                            Vitamin C Serum

                                        </strong>

                                        <small>

                                            SKU: LUM-001

                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                ₦18,000

                            </td>

                            <td>

                                2

                            </td>

                            <td>

                                ₦36,000

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <img

                                        src="<?= BASE_URL ?>assets/images/products/product-2.jpg"

                                        class="product-thumb"

                                        alt="">

                                    <div>

                                        <strong>

                                            Hydrating Cleanser

                                        </strong>

                                        <small>

                                            SKU: LUM-002

                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                ₦12,500

                            </td>

                            <td>

                                1

                            </td>

                            <td>

                                ₦12,500

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="admin-card">

            <h3 class="mb-4">

                Order Timeline

            </h3>

            <div class="activity-list">

                <div class="activity-item">

                    <div class="status success">

                        Completed

                    </div>

                    <div>

                        <strong>

                            Order Placed

                        </strong>

                        <br>

                        <small>

                            12 Jun 2026 • 2:18 PM

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="status success">

                        Paid

                    </div>

                    <div>

                        <strong>

                            Payment Confirmed

                        </strong>

                        <br>

                        <small>

                            12 Jun 2026 • 2:21 PM

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="status shipped">

                        Shipping

                    </div>

                    <div>

                        <strong>

                            Packed & Ready

                        </strong>

                        <br>

                        <small>

                            13 Jun 2026 • 10:42 AM

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <div class="status pending">

                        Pending

                    </div>

                    <div>

                        <strong>

                            Awaiting Delivery

                        </strong>

                        <br>

                        <small>

                            Estimated Tomorrow

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="admin-card mb-4">

            <h3 class="mb-4">

                Customer

            </h3>

            <div class="d-flex align-items-center gap-3 mb-4">

                <img
                    src="<?= BASE_URL ?>assets/images/profile/default-avatar.jpg"
                    class="product-thumb"
                    alt="Customer">

                <div>

                    <strong>

                        Jane Doe

                    </strong>

                    <br>

                    <small>

                        jane@example.com

                    </small>

                    <br>

                    <small>

                        +234 801 234 5678

                    </small>

                </div>

            </div>

            <hr>

            <h6>

                Shipping Address

            </h6>

            <p class="mb-0">

                Jane Doe<br>

                25 Ada George Road<br>

                Port Harcourt<br>

                Rivers State<br>

                Nigeria

            </p>

        </div>

        <div class="admin-card mb-4">

            <h3 class="mb-4">

                Payment

            </h3>

            <table class="table table-borderless mb-0">

                <tr>

                    <td>Method</td>

                    <td class="text-end">

                        Paystack

                    </td>

                </tr>

                <tr>

                    <td>Reference</td>

                    <td class="text-end">

                        PSK-23918231

                    </td>

                </tr>

                <tr>

                    <td>Status</td>

                    <td class="text-end">

                        <span class="status success">

                            Paid

                        </span>

                    </td>

                </tr>

            </table>

        </div>

        <div class="admin-card mb-4">

            <h3 class="mb-4">

                Order Summary

            </h3>

            <table class="table table-borderless mb-3">

                <tr>

                    <td>Subtotal</td>

                    <td class="text-end">

                        ₦48,500

                    </td>

                </tr>

                <tr>

                    <td>Shipping</td>

                    <td class="text-end">

                        ₦2,500

                    </td>

                </tr>

                <tr>

                    <td>Discount</td>

                    <td class="text-end text-success">

                        -₦5,000

                    </td>

                </tr>

                <tr>

                    <th>Total</th>

                    <th class="text-end">

                        ₦46,000

                    </th>

                </tr>

            </table>

            <label class="form-label">

                Update Status

            </label>

            <select class="form-select mb-3">

                <option>Pending</option>

                <option selected>Processing</option>

                <option>Shipped</option>

                <option>Delivered</option>

                <option>Cancelled</option>

            </select>

            <button class="btn btn-primary custom-btn w-100">

                Save Status

            </button>

        </div>

        <div class="admin-card">

            <h3 class="mb-4">

                Internal Notes

            </h3>

            <textarea
                class="form-control"
                rows="6"
                placeholder="Only administrators can see these notes..."></textarea>

            <button class="btn btn-outline-custom custom-btn mt-3 w-100">

                Save Note

            </button>

        </div>

    </div>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>