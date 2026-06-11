<?php
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2>Welcome back, <?= htmlspecialchars($user['name'] ?? 'User') ?>!</h2>
            <p class="text-muted">Manage your orders, addresses, and account settings</p>
        </div>
    </div>

    <!-- Order Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <i class="bi bi-bag-check display-4 text-dark mb-2"></i>
                    <h3 class="mb-0"><?= $order_stats['total_orders'] ?></h3>
                    <p class="text-muted mb-0">Total Orders</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <i class="bi bi-clock-history display-4 text-warning mb-2"></i>
                    <h3 class="mb-0"><?= $order_stats['pending'] ?></h3>
                    <p class="text-muted mb-0">Pending Orders</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <i class="bi bi-check-circle display-4 text-success mb-2"></i>
                    <h3 class="mb-0"><?= $order_stats['delivered'] ?></h3>
                    <p class="text-muted mb-0">Delivered</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Quick Links -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Quick Links</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="<?= BASE_URL ?>/user/profile" class="list-group-item list-group-item-action list-group-item-custom">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="<?= BASE_URL ?>/user/orders" class="list-group-item list-group-item-action list-group-item-custom">
                            <i class="bi bi-bag-check"></i> My Orders
                        </a>
                        <a href="<?= BASE_URL ?>/user/wishlist" class="list-group-item list-group-item-action list-group-item-custom">
                            <i class="bi bi-heart"></i> Wishlist
                        </a>
                        <a href="<?= BASE_URL ?>/user/addresses" class="list-group-item list-group-item-action list-group-item-custom">
                            <i class="bi bi-geo-alt"></i> Saved Addresses
                        </a>
                        <a href="<?= BASE_URL ?>/user/cart" class="list-group-item list-group-item-action list-group-item-custom">
                            <i class="bi bi-cart"></i> Shopping Cart
                        </a>
                    </div>
                </div>
            </div>

            <!-- Account Details -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Account Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Name</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Phone</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['phone'] ?? 'Not added') ?></div>
                    </div>
                    <a href="<?= BASE_URL ?>/user/profile" class="btn btn-edit-profile btn-sm w-100">
                        <i class="bi bi-pencil"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Recent Orders -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-bag"></i> Recent Orders</h5>
                        <a href="<?= BASE_URL ?>/user/orders" class="btn btn-sm btn-outline-dark">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($recent_orders)): ?>
                        <?php foreach ($recent_orders as $order): 
                            $statusColors = [
                                'pending' => 'warning',
                                'confirmed' => 'info',
                                'processing' => 'primary',
                                'shipped' => 'info',
                                'delivered' => 'success',
                                'cancelled' => 'danger'
                            ];
                            $statusColor = $statusColors[$order['order_status']] ?? 'secondary';
                        ?>
                        <div class="p-3 border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h6 class="mb-1">Order #<?= $order['order_number'] ?></h6>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($order['created_at'])) ?>
                                    </small>
                                    <br>
                                    <span class="badge bg-<?= $statusColor ?> mt-1">
                                        <?= ucfirst($order['order_status']) ?>
                                    </span>
                                </div>
                                <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                    <div class="fw-bold text-dark mb-2">₹<?= number_format($order['total_amount'], 2) ?></div>
                                    <a href="<?= BASE_URL ?>/user/orders/<?= $order['id'] ?>" class="btn btn-sm btn-outline-dark">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-bag-x display-4 mb-2"></i>
                            <p>No orders yet</p>
                            <a href="<?= BASE_URL ?>/" class="btn btn-primary">Start Shopping</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>