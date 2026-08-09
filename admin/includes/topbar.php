<header class="admin-topbar">

    <div class="topbar-left">

        <button
            class="sidebar-toggle"
            id="sidebarToggle">

            <i data-lucide="menu"></i>

        </button>

        <h1>

            <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?>

        </h1>

    </div>

    <div class="topbar-right">

        <button class="admin-icon-btn">

            <i data-lucide="search"></i>

        </button>

        <button class="admin-icon-btn position-relative">

            <i data-lucide="bell"></i>

            <span class="notification-dot"></span>

        </button>

        <button class="admin-icon-btn"
            id="themeToggle">

            <i data-lucide="moon"></i>

        </button>

        <div class="admin-user">

            <img
                src="<?= BASE_URL ?>assets/images/profile/default-avatar.jpg"
                alt="Administrator">

            <div>

                <strong>

                    Administrator

                </strong>

                <small>

                    Super Admin

                </small>

            </div>

        </div>

    </div>

</header>