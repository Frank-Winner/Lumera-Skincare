<?php

$pageTitle = 'Settings';

require_once __DIR__ . '/includes/header.php';

?>

<div class="dashboard-header">

    <div>

        <h2>Store Settings</h2>

        <p>

            Configure your ecommerce store.

        </p>

    </div>

    <button class="btn btn-primary custom-btn">

        <i data-lucide="save"></i>

        Save Changes

    </button>

</div>

<div class="row g-4">

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Store Information

            </h3>

            <div class="mb-3">

                <label class="form-label">

                    Store Name

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="Luméra Skincare">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Support Email

                </label>

                <input
                    type="email"
                    class="form-control"
                    value="support@lumera.com">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Phone

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="+234 XXX XXX XXXX">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Address

                </label>

                <textarea
                    class="form-control"
                    rows="4">Port Harcourt, Nigeria</textarea>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Branding

            </h3>

            <div class="mb-3">

                <label class="form-label">

                    Store Logo

                </label>

                <input
                    type="file"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Favicon

                </label>

                <input
                    type="file"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Primary Color

                </label>

                <input
                    type="color"
                    class="form-control form-control-color"
                    value="#d6a77a">

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Payments

            </h3>

            <div class="form-check form-switch mb-3">

                <input
                    class="form-check-input"
                    type="checkbox"
                    checked>

                <label class="form-check-label">

                    Paystack

                </label>

            </div>

            <div class="form-check form-switch mb-3">

                <input
                    class="form-check-input"
                    type="checkbox"
                    checked>

                <label class="form-check-label">

                    Flutterwave

                </label>

            </div>

            <div class="form-check form-switch mb-3">

                <input
                    class="form-check-input"
                    type="checkbox">

                <label class="form-check-label">

                    Stripe

                </label>

            </div>

            <div class="form-check form-switch">

                <input
                    class="form-check-input"
                    type="checkbox"
                    checked>

                <label class="form-check-label">

                    Cash on Delivery

                </label>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Shipping

            </h3>

            <div class="mb-3">

                <label class="form-label">

                    Free Shipping Above

                </label>

                <input
                    type="number"
                    class="form-control"
                    value="30000">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Flat Rate

                </label>

                <input
                    type="number"
                    class="form-control"
                    value="2500">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Estimated Delivery

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="2 - 5 Business Days">

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Email (SMTP)

            </h3>

            <div class="mb-3">

                <label class="form-label">

                    SMTP Host

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="smtp.gmail.com">

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Port

                    </label>

                    <input
                        type="number"
                        class="form-control"
                        value="587">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Encryption

                    </label>

                    <select class="form-select">

                        <option>TLS</option>

                        <option>SSL</option>

                    </select>

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    SMTP Username

                </label>

                <input
                    type="text"
                    class="form-control">

            </div>

            <div>

                <label class="form-label">

                    SMTP Password

                </label>

                <input
                    type="password"
                    class="form-control">

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="admin-card">

            <h3 class="mb-4">

                Taxes & Currency

            </h3>

            <div class="mb-3">

                <label class="form-label">

                    Currency

                </label>

                <select class="form-select">

                    <option>Nigerian Naira (₦)</option>

                    <option>US Dollar ($)</option>

                    <option>Euro (€)</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    VAT (%)

                </label>

                <input
                    type="number"
                    class="form-control"
                    value="7.5">

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Default Discount (%)

                </label>

                <input
                    type="number"
                    class="form-control"
                    value="0">

            </div>

        </div>

    </div>

    <div class="col-lg-12">

        <div class="admin-card">

            <h3 class="mb-4">

                Security & Maintenance

            </h3>

            <div class="row">

                <div class="col-lg-4">

                    <div class="form-check form-switch mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox">

                        <label class="form-check-label">

                            Two-Factor Authentication

                        </label>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="form-check form-switch mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            checked>

                        <label class="form-check-label">

                            Email Notifications

                        </label>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="form-check form-switch mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox">

                        <label class="form-check-label">

                            Maintenance Mode

                        </label>

                    </div>

                </div>

            </div>

            <hr>

            <div class="d-flex justify-content-end gap-3">

                <button class="btn btn-outline-custom custom-btn">

                    Reset

                </button>

                <button class="btn btn-primary custom-btn">

                    <i data-lucide="save"></i>

                    Save Changes

                </button>

            </div>

        </div>

    </div>

</div>

<?php

require_once __DIR__ . '/includes/footer.php';

?>