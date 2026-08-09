<?php

$pageTitle = 'Dashboard';

require_once 'includes/header.php';

?>

<div class="dashboard">

    <!-- ======================================================
        PAGE HEADER
    ======================================================= -->

    <div class="dashboard-header">

        <div>

            <h2>

                Welcome back, Admin 👋

            </h2>

            <p>

                Here's what's happening in your store today.

            </p>

        </div>

        <button class="btn btn-primary custom-btn">

            Export Report

        </button>

    </div>

    <!-- ======================================================
        KPI CARDS
    ======================================================= -->

    <section class="dashboard-stats">

        <div class="admin-card stat-card">

            <div class="stat-icon revenue">

                <i data-lucide="wallet"></i>

            </div>

            <div>

                <small>Total Revenue</small>

                <h3>₦8,420,000</h3>

                <span class="trend positive">

                    ↑ 12.5% this month

                </span>

            </div>

        </div>

        <div class="admin-card stat-card">

            <div class="stat-icon orders">

                <i data-lucide="shopping-cart"></i>

            </div>

            <div>

                <small>Total Orders</small>

                <h3>1,286</h3>

                <span class="trend positive">

                    ↑ 8.4%

                </span>

            </div>

        </div>

        <div class="admin-card stat-card">

            <div class="stat-icon customers">

                <i data-lucide="users"></i>

            </div>

            <div>

                <small>Customers</small>

                <h3>684</h3>

                <span class="trend positive">

                    ↑ 26 New

                </span>

            </div>

        </div>

        <div class="admin-card stat-card">

            <div class="stat-icon products">

                <i data-lucide="package"></i>

            </div>

            <div>

                <small>Products</small>

                <h3>84</h3>

                <span class="trend neutral">

                    6 Low Stock

                </span>

            </div>

        </div>

    </section>

    <!-- ======================================================
        CHART + SALES
    ======================================================= -->

    <section class="dashboard-grid">

        <div class="admin-card">

            <div class="card-title">

                <h4>

                    Sales Overview

                </h4>

            </div>

            <div class="chart-container">

                <canvas id="salesChart"></canvas>

            </div>

        </div>

        <div class="admin-card">

            <div class="card-title">

                <h4>

                    Top Categories

                </h4>

            </div>

            <ul class="top-categories">

                <li>

                    <span>Serums</span>

                    <strong>42%</strong>

                </li>

                <li>

                    <span>Cleansers</span>

                    <strong>26%</strong>

                </li>

                <li>

                    <span>Moisturizers</span>

                    <strong>19%</strong>

                </li>

                <li>

                    <span>Perfumes</span>

                    <strong>13%</strong>

                </li>

            </ul>

        </div>

    </section>

    <!-- ======================================================
        TABLE + ACTIVITY
    ======================================================= -->

    <section class="dashboard-grid">

        <div class="admin-card">

            <div class="card-title">

                <h4>

                    Recent Orders

                </h4>

            </div>
            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Customer</th>

                            <th>Status</th>

                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>#1001</td>

                            <td>Jane Doe</td>

                            <td>

                                <span class="status success">

                                    Paid

                                </span>

                            </td>

                            <td>₦48,000</td>

                        </tr>

                        <tr>

                            <td>#1002</td>

                            <td>John Mark</td>

                            <td>

                                <span class="status pending">

                                    Pending

                                </span>

                            </td>

                            <td>₦16,500</td>

                        </tr>

                        <tr>

                            <td>#1003</td>

                            <td>Gift David</td>

                            <td>

                                <span class="status shipped">

                                    Shipped

                                </span>

                            </td>

                            <td>₦62,000</td>

                        </tr>

                    </tbody>

                </table>
            </div>

        </div>

        <div class="admin-card">

            <div class="card-title">

                <h4>

                    Recent Activity

                </h4>

            </div>

            <div class="activity-list">

                <div class="activity-item">

                    <i data-lucide="shopping-bag"></i>

                    <div>

                        <strong>

                            New Order

                        </strong>

                        <small>

                            Order #1004 placed

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <i data-lucide="badge-percent"></i>

                    <div>

                        <strong>

                            Promotion Added

                        </strong>

                        <small>

                            Glow Week Campaign

                        </small>

                    </div>

                </div>

                <div class="activity-item">

                    <i data-lucide="user-plus"></i>

                    <div>

                        <strong>

                            New Customer

                        </strong>

                        <small>

                            Mary Johnson registered

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

<?php require_once 'includes/footer.php'; ?>