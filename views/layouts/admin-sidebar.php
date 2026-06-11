<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
    --sidebar-bg: #0a0a0a;
    --sidebar-hover: #1a1a1a;
    --sidebar-active: #eb2627;
    --sidebar-text: #cccccc;
    --sidebar-text-active: #ffffff;
    --sidebar-border: #1f1f1f;
    --radius: 4px;
}

.sidebar {
    width: 250px;
    background: var(--sidebar-bg);
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    font-family: 'Barlow', sans-serif;
    z-index: 1000;
    border-right: 1px solid var(--sidebar-border);
    overflow: hidden;
}

.sidebar-header {
    background: var(--black);
    padding: 0 20px;
    height: 60px;
    display: flex;
    align-items: center;
    border-bottom: 2px solid var(--red);
    flex-shrink: 0;
}

.sidebar-header h4 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.15rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--white);
    margin: 0;
}

.sidebar-header h4 .fa-crown {
    color: var(--red);
    font-size: 1rem;
}

.sidebar-body {
    flex: 1;
    overflow-y: auto;
    padding: 10px 0;
    scrollbar-width: thin;
    scrollbar-color: #2a2a2a transparent;
}

.sidebar-body::-webkit-scrollbar {
    width: 4px;
}
.sidebar-body::-webkit-scrollbar-track {
    background: transparent;
}
.sidebar-body::-webkit-scrollbar-thumb {
    background: #2a2a2a;
    border-radius: 2px;
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 1px;
    padding: 0 10px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 14px;
    color: var(--sidebar-text);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: var(--radius);
    transition: background 0.15s, color 0.15s;
    cursor: pointer;
    position: relative;
}

.nav-item i:first-child {
    width: 16px;
    text-align: center;
    font-size: 0.85rem;
    flex-shrink: 0;
    color: #666;
    transition: color 0.15s;
}

.nav-item:hover {
    background: var(--sidebar-hover);
    color: var(--white);
    text-decoration: none;
}

.nav-item:hover i:first-child {
    color: var(--red);
}

.nav-item.active {
    background: var(--red);
    color: var(--white);
    font-weight: 600;
}

.nav-item.active i:first-child {
    color: var(--white);
}

.nav-item .badge {
    margin-left: auto;
    background: var(--white) !important;
    color: var(--red) !important;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.7rem;
    padding: 2px 7px;
    border-radius: 10px;
}

.nav-item-group {
    border-radius: var(--radius);
    overflow: hidden;
}

.nav-item-header {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 14px;
    color: var(--sidebar-text);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    border-radius: var(--radius);
    transition: background 0.15s, color 0.15s;
    user-select: none;
}

.nav-item-header i:first-child {
    width: 16px;
    text-align: center;
    font-size: 0.85rem;
    flex-shrink: 0;
    color: #666;
    transition: color 0.15s;
}

.nav-item-header .fa-chevron-down {
    font-size: 0.65rem;
    color: #444;
    transition: transform 0.2s, color 0.15s;
    margin-left: auto !important;
}

.nav-item-header:hover {
    background: var(--sidebar-hover);
    color: var(--white);
}

.nav-item-header:hover i:first-child {
    color: var(--red);
}

.nav-item-group.open .nav-item-header {
    background: var(--sidebar-hover);
    color: var(--white);
}

.nav-item-group.open .nav-item-header i:first-child {
    color: var(--red);
}

.nav-item-group.open .nav-item-header .fa-chevron-down {
    transform: rotate(180deg);
    color: var(--red);
}

.nav-submenu {
    display: none;
    flex-direction: column;
    gap: 1px;
    padding: 4px 0 4px 0;
    margin-left: 14px;
    border-left: 2px solid #1f1f1f;
    margin-top: 1px;
}

.nav-item-group.open .nav-submenu {
    display: flex;
}

.nav-subitem {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 14px;
    color: #888;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 400;
    border-radius: 0 var(--radius) var(--radius) 0;
    transition: background 0.15s, color 0.15s;
}

.nav-subitem i {
    width: 14px;
    text-align: center;
    font-size: 0.78rem;
    flex-shrink: 0;
    color: #555;
    transition: color 0.15s;
}

.nav-subitem:hover {
    background: var(--sidebar-hover);
    color: var(--white);
    text-decoration: none;
}

.nav-subitem:hover i {
    color: var(--red);
}

.nav-subitem.active {
    color: var(--red);
    font-weight: 600;
    background: rgba(235, 38, 39, 0.08);
}

.nav-subitem.active i {
    color: var(--red);
}

.sidebar-footer {
    padding: 14px 10px;
    border-top: 1px solid var(--sidebar-border);
    flex-shrink: 0;
}

.sidebar-footer .btn-outline-light {
    border: 1.5px solid #2a2a2a;
    color: #888;
    background: transparent;
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 12px;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.sidebar-footer .btn-outline-light:hover {
    background: var(--red);
    border-color: var(--red);
    color: var(--white);
}

.sidebar-footer .btn-outline-light i {
    font-size: 0.75rem;
    margin-right: 6px;
}

.sidebar-toggle {
    position: fixed;
    top: 14px;
    left: 14px;
    z-index: 1100;
    background: var(--red);
    color: var(--white);
    border: none;
    border-radius: var(--radius);
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.15s;
}

.sidebar-toggle:hover {
    background: var(--red-dark);
}
</style>

<aside id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0">
            <i class="fas fa-crown text-warning"></i>
            <span>AltMod Admin</span>
        </h4>
    </div>
    
    <div class="sidebar-body">
        <nav class="sidebar-nav">
            
            <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-item <?= $_SERVER['REQUEST_URI'] == '/admin/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/products" class="nav-subitem">
                        <i class="fas fa-list"></i> All Products
                    </a>
                    <a href="<?= BASE_URL ?>/admin/categories" class="nav-subitem">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/subcategories" class="nav-subitem">
                        <i class="fas fa-tags"></i> Sub Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/brands" class="nav-subitem">
                        <i class="fas fa-star"></i>
                        <span>Brands</span>
                    </a>
                    <a href="<?= BASE_URL ?>/admin/designer-brands" class="nav-subitem">
                        <i class="fas fa-star"></i>
                        <span>Designer Brands</span>
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/sizes">
                        <i class="fas fa-ruler-horizontal"></i> Sizes
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/size-charts">
                        <i class="fas fa-ruler-combined"></i> Size Charts
                    </a>
                </div>
            </div>

            <a href="<?= BASE_URL ?>/admin/discounts" class="nav-item">
                <i class="fas fa-percent"></i>
                <span>Discounts</span>
            </a>

            <a href="<?= BASE_URL ?>/admin/banners" class="nav-item">
                <i class="fas fa-images"></i>
                <span>Banners</span>
            </a>

            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-palette"></i>
                    <span>Customization</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/customization/categories" class="nav-subitem">
                        <i class="fas fa-layer-group"></i> Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/customization/options" class="nav-subitem">
                        <i class="fas fa-sliders-h"></i> Options
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/customization/products">
                        <i class="fas fa-palette"></i> Product Customizations
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/customization/banners">
                        <i class="fas fa-image"></i> Customizations Banner
                    </a>
                </div>
            </div>

            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-tshirt"></i>
                    <span>Garments</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/garments/categories" class="nav-subitem">
                        <i class="fas fa-layer-group"></i> G Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/garments/subcategories" class="nav-subitem">
                        <i class="fas fa-sliders-h"></i> G Subcategories
                    </a>
                </div>
            </div>

            <a href="<?= BASE_URL ?>/admin/orders" class="nav-item">
                <i class="fas fa-box"></i>
                <span>Orders</span>
            </a>
            
            <a href="<?= BASE_URL ?>/admin/users" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            
            <a href="<?= BASE_URL ?>/admin/designers" class="nav-item">
                <i class="fas fa-palette"></i>
                <span>Designers</span>
            </a>
            
            <a href="<?= BASE_URL ?>/admin/shipments" class="nav-item">
                <i class="fas fa-shipping-fast"></i>
                <span>Shipments</span>
            </a>
            
            <a href="<?= BASE_URL ?>/admin/reviews" class="nav-item">
                <i class="fas fa-star"></i>
                <span>Reviews</span>
                <?php if (($pendingReviews ?? 0) > 0): ?>
                    <span class="badge bg-warning ms-auto"><?= $pendingReviews ?></span>
                <?php endif; ?>
            </a>
            
            <a href="<?= BASE_URL ?>/admin/settings" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
             <a href="<?= BASE_URL ?>/admin/our-story/edit" class="nav-item">
                <i class="fas fa-file-alt"></i>
                <span>Our Story Page</span>
            </a>
            
        </nav>
    </div>
    
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/" class="btn btn-outline-light btn-sm w-100" target="_blank">
            <i class="fas fa-external-link-alt"></i> View Site
        </a>
    </div>
</aside>

<button id="sidebarToggle" class="sidebar-toggle d-lg-none">
    <i class="fas fa-bars"></i>
</button>

<script>
document.querySelectorAll('.nav-item-header').forEach(function(header) {
    header.addEventListener('click', function() {
        const group = this.closest('.nav-item-group');
        const isOpen = group.classList.contains('open');
        document.querySelectorAll('.nav-item-group.open').forEach(function(g) {
            g.classList.remove('open');
        });
        if (!isOpen) {
            group.classList.add('open');
        }
    });
});

const currentPath = window.location.pathname;
document.querySelectorAll('.nav-subitem').forEach(function(link) {
    if (link.getAttribute('href') === currentPath) {
        link.classList.add('active');
        const group = link.closest('.nav-item-group');
        if (group) group.classList.add('open');
    }
});
</script>