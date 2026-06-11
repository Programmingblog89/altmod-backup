<?php
$pageCss = ['designer', 'style'];
ob_start();

$statusColors = [
    'pending'    => 'warning',
    'confirmed'  => 'info',
    'processing' => 'primary',
    'shipped'    => 'info',
    'delivered'  => 'success',
    'cancelled'  => 'danger',
    'returned'   => 'secondary',
];
$statusColor  = $statusColors[$order['order_status']] ?? 'secondary';

$paymentStatusColors = [
    'pending'  => 'warning',
    'paid'     => 'success',
    'failed'   => 'danger',
    'refunded' => 'info',
];
$paymentColor = $paymentStatusColors[$order['payment_status']] ?? 'secondary';

// Collect tracking info from items (tracking lives in order_items, not orders)
$trackingInfo = [];
foreach ($order_items as $item) {
    if (!empty($item['tracking_number'])) {
        $trackingInfo[] = $item;
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/orders">My Orders</a></li>
                    <li class="breadcrumb-item active">Order #<?= htmlspecialchars($order['order_number']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Order Details</h2>
            <p class="text-muted">Order #<?= htmlspecialchars($order['order_number']) ?></p>
        </div>
        <div class="col-md-4 text-md-end">
            <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
            <a href="<?= BASE_URL ?>/user/orders/cancel/<?= $order['id'] ?>"
               class="btn btn-danger"
               onclick="return confirm('Are you sure you want to cancel this order?')">
                <i class="bi bi-x-circle"></i> Cancel Order
            </a>
            <?php endif; ?>
            <?php if ($order['order_status'] === 'delivered'): ?>
            <a href="<?= BASE_URL ?>/user/orders/invoice/<?= $order['id'] ?>"
               class="btn btn-outline-primary" target="_blank">
                <i class="bi bi-download"></i> Download Invoice
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">

        <!-- ── LEFT ─────────────────────────────────────────── -->
        <div class="col-lg-8">

            <!-- Order Status -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-truck me-2"></i>Order Status</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-<?= $statusColor ?> fs-6">
                            <?= ucfirst($order['order_status']) ?>
                        </span>
                        <div class="text-muted small">
                            Placed: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="order-timeline mt-4">
                        <?php
                        $steps = [
                            ['label' => 'Order Placed',    'statuses' => ['pending','confirmed','processing','shipped','delivered'], 'date' => $order['created_at']],
                            ['label' => 'Order Confirmed', 'statuses' => ['confirmed','processing','shipped','delivered'],           'date' => $order['confirmed_at'] ?? null],
                            ['label' => 'Processing',      'statuses' => ['processing','shipped','delivered'],                      'date' => null],
                            ['label' => 'Shipped',         'statuses' => ['shipped','delivered'],                                   'date' => $order['shipped_at'] ?? null],
                            ['label' => 'Delivered',       'statuses' => ['delivered'],                                             'date' => $order['delivered_at'] ?? null],
                        ];
                        foreach ($steps as $step):
                            $isActive = in_array($order['order_status'], $step['statuses']);
                        ?>
                        <div class="timeline-item <?= $isActive ? 'active' : '' ?>">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6><?= $step['label'] ?></h6>
                                <?php if ($isActive && !empty($step['date'])): ?>
                                    <small class="text-muted"><?= date('d M Y, h:i A', strtotime($step['date'])) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Tracking from order_items -->
                    <?php if (!empty($trackingInfo)): ?>
                    <div class="mt-3 pt-3 border-top">
                        <?php foreach ($trackingInfo as $ti): ?>
                        <div class="small mb-1" style="color:#004085;">
                            <i class="bi bi-truck me-1"></i>
                            <strong><?= htmlspecialchars($ti['product_name']) ?></strong> —
                            <?= htmlspecialchars($ti['courier_name'] ?? '') ?>
                            · Tracking: <strong><?= htmlspecialchars($ti['tracking_number']) ?></strong>
                            <?php if (!empty($ti['expected_delivery'])): ?>
                                · Expected: <?= date('d M Y', strtotime($ti['expected_delivery'])) ?>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-bag-check me-2"></i>Order Items</h5>
                </div>
                <div class="card-body p-0">
                    <?php foreach ($order_items as $item): ?>
                    <div class="p-3 border-bottom">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-3">
                                <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($item['product_image'] ?? 'images/no-image.png') ?>"
                                     alt="<?= htmlspecialchars($item['product_name']) ?>"
                                     class="img-fluid rounded" style="height:70px;object-fit:cover;">
                            </div>
                            <div class="col-md-6 col-9">
                                <h6 class="mb-1">
                                    <?php if (!empty($item['product_slug'])): ?>
                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>"
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                    <?php else: ?>
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    <?php endif; ?>
                                </h6>
                                <?php if (!empty($item['size_name'])): ?>
                                    <small class="text-muted">Size: <?= htmlspecialchars($item['size_name']) ?></small><br>
                                <?php endif; ?>
                                <small class="text-muted">Quantity: <?= (int)$item['quantity'] ?></small>
                            </div>
                            <div class="col-md-4 col-12 text-md-end mt-2 mt-md-0">
                                <div class="fw-bold">₹<?= number_format($item['item_total'], 2) ?></div>
                                <small class="text-muted">₹<?= number_format($item['unit_price'], 2) ?> each</small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Delivery Address -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Delivery Address</h5>
                </div>
                <div class="card-body">
                    <h6><?= htmlspecialchars($order['full_name']) ?></h6>
                    <p class="mb-1"><?= htmlspecialchars($order['address_line1']) ?></p>
                    <?php if (!empty($order['address_line2'])): ?>
                        <p class="mb-1"><?= htmlspecialchars($order['address_line2']) ?></p>
                    <?php endif; ?>
                    <p class="mb-1">
                        <?= htmlspecialchars($order['city']) ?>,
                        <?= htmlspecialchars($order['state']) ?> —
                        <?= htmlspecialchars($order['pincode']) ?>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($order['phone']) ?>
                    </p>
                    <?php if (!empty($order['email'])): ?>
                    <p class="mb-0 text-muted small">
                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($order['email']) ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- ── RIGHT ────────────────────────────────────────── -->
        <div class="col-lg-4">

            <!-- Order Summary -->
            <div class="card shadow-sm mb-4 sticky-top" style="top:100px;">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($order['subtotal'], 2) ?></span>
                    </div>
                    <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="bi bi-tag-fill me-1"></i>Discount</span>
                        <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span><?= ($order['shipping_charge'] ?? 0) == 0
                            ? '<span class="text-success fw-bold">FREE</span>'
                            : '₹' . number_format($order['shipping_charge'], 2) ?></span>
                    </div>
                    <?php if (($order['donation_amount'] ?? 0) > 0): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="bi bi-heart-fill text-danger me-1"></i>Designer Tip</span>
                        <span>₹<?= number_format($order['donation_amount'], 2) ?></span>
                    </div>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5 mb-0">Total</span>
                        <span class="h5 mb-0 fw-bold">₹<?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-credit-card me-2"></i>Payment Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Method:</strong><br>
                        <span class="text-capitalize"><?= str_replace('_', ' ', $order['payment_method']) ?></span>
                    </div>
                    <div class="mb-2">
                        <strong>Status:</strong><br>
                        <span class="badge bg-<?= $paymentColor ?>"><?= ucfirst($order['payment_status']) ?></span>
                    </div>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <div>
                        <strong>Transaction ID:</strong><br>
                        <small class="text-muted"><?= htmlspecialchars($order['transaction_id']) ?></small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Help -->
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-headset fs-1 text-primary mb-2 d-block"></i>
                    <h6>Need Help?</h6>
                    <p class="small text-muted mb-3">Contact our support for any queries</p>
                    <a href="<?= BASE_URL ?>/contact" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-chat-dots me-1"></i>Contact Support
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.order-timeline { position:relative; padding-left:30px; }
.order-timeline::before { content:''; position:absolute; left:10px; top:10px; bottom:10px; width:2px; background:#dee2e6; }
.timeline-item { position:relative; padding-bottom:28px; }
.timeline-item:last-child { padding-bottom:0; }
.timeline-marker { position:absolute; left:-25px; width:20px; height:20px; border-radius:50%; background:#dee2e6; border:3px solid #fff; box-shadow:0 0 0 2px #dee2e6; }
.timeline-item.active .timeline-marker { background:#0d6efd; box-shadow:0 0 0 2px #0d6efd; }
.timeline-item.active h6 { color:#0d6efd; font-weight:600; }
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>