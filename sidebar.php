<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
    <div class="sidebar-header">
        <a class="brand-mark" href="index.html" aria-label="adminHMD dashboard">
            <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
            <span class="brand-copy">
                <span class="brand-title">adminHMD</span>
                <span class="brand-subtitle">Admin Template</span>
            </span>
        </a>
    </div>

    <?php
    $currentPage = basename($_SERVER['PHP_SELF']);
    ?>

    <nav class="sidebar-nav">
        <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>" href="/project_database/index.php">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>

        <a class="nav-link <?= ($currentPage == 'create.php') ? 'active' : '' ?>" href="/project_database/api/create.php">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            <span class="nav-text">Add Product</span>
        </a>

        <a class="nav-link <?= ($currentPage == 'read.php') ? 'active' : '' ?>" href="/project_database/api/read.php">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            <span class="nav-text">View Employee</span>
        </a>
    </nav>

    <div class="sidebar-user">
        <img class="avatar-img avatar-md sidebar-user-avatar" src="../assets/images/avatar/avatar.jpg"
            alt="Admin Hasan">
        <strong>Admin Hasan</strong>
        <small>Active Workspace</small>
    </div>

    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">System running smoothly</span>
    </div>
</aside>