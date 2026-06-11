<?php
$uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));
$current  = $segments[1] ?? '';
$page     = $segments[2] ?? '';

function sidebarActive(array $pages, string $page): string {
    return in_array($page, $pages) ? 'active' : '';
}
?>

<aside class="dash-sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>

        <a href="<?= BASE_URL ?>/designer/dashboard"
           class="sidebar-link <?= sidebarActive(['dashboard'], $page) ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="<?= BASE_URL ?>/designer/products"
           class="sidebar-link <?= sidebarActive(['products'], $page) ?>">
            <i class="bi bi-box-seam"></i> My Products
        </a>

        <a href="<?= BASE_URL ?>/designer/orders"
           class="sidebar-link <?= sidebarActive(['orders'], $page) ?>">
            <i class="bi bi-cart-check"></i> Orders
        </a>

        <div class="nav-section-title" style="margin-top:8px;">Account</div>

        <a href="<?= BASE_URL ?>/designer/profile"
           class="sidebar-link <?= sidebarActive(['profile'], $page) ?>">
            <i class="bi bi-person-circle"></i> My Profile
        </a>

        <a href="<?= BASE_URL ?>/designer/onboarding/setup"
           class="sidebar-link <?= sidebarActive(['onboarding'], $page) ?>">
            <i class="bi bi-gear"></i> Account Setup
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <?php if (!empty($designer['photo_file'])): ?>
                <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>"
                     class="sidebar-avatar" alt="Photo">
            <?php else: ?>
                <div class="sidebar-avatar-placeholder">
                    <i class="bi bi-person-fill"></i>
                </div>
            <?php endif; ?>

            <div style="min-width:0;">
                <div style="color:#fff;font-size:0.82rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?= htmlspecialchars($designer['first_name'] ?? '') ?>
                </div>
                <div style="color:rgba(255,255,255,0.4);font-size:0.7rem;">Designer</div>
            </div>

            <a href="<?= BASE_URL ?>/designer/logout"
               class="ms-auto"
               style="color:rgba(255,255,255,0.35);font-size:1rem;"
               title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>