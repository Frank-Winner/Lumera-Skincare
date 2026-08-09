<?php

$pageTitle = 'Create Promotion';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Create Coupon / Promotion</h2>

        <p>

            Create discounts, coupon codes and promotional campaigns.

        </p>

    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-outline-custom custom-btn">

            Cancel

        </button>

        <button class="btn btn-primary custom-btn">

            <i data-lucide="badge-percent"></i>

            Publish Promotion

        </button>

    </div>

</div>

<form>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Promotion Details

                </h3>

                <div class="row">

                    <div class="col-md-8 mb-3">

                        <label class="form-label">

                            Coupon Code

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="LUMERA20">

                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">

                        <button
                            type="button"
                            class="btn btn-outline-custom custom-btn w-100">

                            <i data-lucide="refresh-cw"></i>

                            Generate

                        </button>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Promotion Name

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        placeholder="20% Launch Discount">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Description

                    </label>

                    <textarea
                        rows="4"
                        class="form-control"
                        placeholder="Promotion description..."></textarea>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Discount Type

                        </label>

                        <select class="form-select">

                            <option>Percentage</option>

                            <option>Fixed Amount</option>

                            <option>Free Shipping</option>

                            <option>Buy X Get Y</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Discount Value

                        </label>

                        <input
                            type="number"
                            class="form-control"
                            placeholder="20">

                    </div>

                </div>

            </div>

            <div class="admin-card">

                <h3 class="mb-4">

                    Validity Period

                </h3>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Start Date

                        </label>

                        <input
                            type="date"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Expiry Date

                        </label>

                        <input
                            type="date"
                            class="form-control">

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <label class="form-label">

                            Start Time

                        </label>

                        <input
                            type="time"
                            class="form-control">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">

                            End Time

                        </label>

                        <input
                            type="time"
                            class="form-control">

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Conditions

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Minimum Order Amount

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        placeholder="5000">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Maximum Discount

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        placeholder="10000">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Usage Limit

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        placeholder="100">

                </div>

                <div>

                    <label class="form-label">

                        Usage Per Customer

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        placeholder="1">

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Applicability

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Categories

                    </label>

                    <select
                        class="form-select"
                        multiple>

                        <option>Cleanser</option>
                        <option>Serums</option>
                        <option>Moisturizers</option>
                        <option>Sunscreens</option>
                        <option>Perfumes</option>

                    </select>

                </div>

                <div>

                    <label class="form-label">

                        Products

                    </label>

                    <select
                        class="form-select"
                        multiple>

                        <option>Vitamin C Serum</option>
                        <option>Niacinamide Serum</option>
                        <option>Hydrating Cleanser</option>
                        <option>Daily SPF 50</option>

                    </select>

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Promotion Options

                </h3>

                <div class="form-check form-switch mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        checked>

                    <label class="form-check-label">

                        Active Promotion

                    </label>

                </div>

                <div class="form-check form-switch mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox">

                    <label class="form-check-label">

                        Stack With Other Coupons

                    </label>

                </div>

                <div class="form-check form-switch mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox">

                    <label class="form-check-label">

                        Free Shipping

                    </label>

                </div>

                <div class="form-check form-switch">

                    <input
                        class="form-check-input"
                        type="checkbox">

                    <label class="form-check-label">

                        First Order Only

                    </label>

                </div>

            </div>

            <div class="admin-card">

                <h3 class="mb-4">

                    Publish

                </h3>

                <div class="d-grid gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary custom-btn">

                        <i data-lucide="badge-percent"></i>

                        Publish Promotion

                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-custom custom-btn">

                        Save Draft

                    </button>

                    <button
                        type="reset"
                        class="btn btn-light">

                        Reset

                    </button>

                </div>

            </div>

        </div>

    </div>

</form>

<?php

require_once __DIR__ . '/includes/footer.php';

?>