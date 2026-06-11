<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">My Orders</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>My Orders</h2>
            <p class="text-muted">View and track all your orders</p>
        </div>
    </div>

    <?php if (!empty($orders)): ?>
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
                            <a href="<?= BASE_URL ?>/user/orders" class="list-group-item list-group-item-action list-group-item-custom list-group-item-custom-active">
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
            </div>
            <div class="col-lg-8">
                <?php foreach ($orders as $order): 
                    $statusColors = [
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'processing' => 'primary',
                        'shipped' => 'info',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        'returned' => 'secondary'
                    ];
                    $statusColor = $statusColors[$order['order_status']] ?? 'secondary';
                ?>
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="mb-0 me-3">Order #<?= $order['order_number'] ?></h5>
                                    <span class="badge bg-<?= $statusColor ?>">
                                        <?= ucfirst($order['order_status']) ?>
                                    </span>
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar"></i> Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-box-seam"></i> <?= $order['total_items'] ?> item(s)
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-geo-alt"></i> Deliver to: <?= htmlspecialchars($order['delivery_name']) ?>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="h4 text-dark mb-3">₹<?= number_format($order['total_amount'], 2) ?></div>
                                <a href="<?= BASE_URL ?>/orders/<?= $order['id'] ?>" class="btn outline-dark-btn btn-sm">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
                                    <a href="<?= BASE_URL ?>/orders/cancel/<?= $order['id'] ?>" 
                                       class="btn outline-danger-btn btn-sm"
                                       onclick="return confirm('Are you sure you want to cancel this order?')">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- No Orders -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-bag-x display-1 text-muted mb-3"></i>
                        <h3>No orders yet</h3>
                        <p class="text-muted">You haven't placed any orders yet. Start shopping to see your orders here.</p>
                        <a href="<?= BASE_URL ?>/" class="btn btn-primary mt-3">
                            <i class="bi bi-shop"></i> Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>