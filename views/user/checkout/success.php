<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-5">
                    <div class="success-icon mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="mb-3">Order Placed Successfully!</h2>
                    <p class="text-muted mb-4">
                        Thank you for your order. We've received your order and will process it soon.
                    </p>
                    
                    <div class="order-number-box mb-4">
                        <p class="mb-2 text-muted">Your Order Number</p>
                        <h3 class="text-dark mb-0"><?= htmlspecialchars($order['order_number']) ?></h3>
                    </div>
                    
                    <p class="text-muted small">
                        A confirmation email has been sent to <strong><?= htmlspecialchars($order['email']) ?></strong>
                    </p>
                </div>
            </div>
            
            <!-- Order Details -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="text-muted mb-1">Order Number</p>
                            <p class="fw-bold"><?= htmlspecialchars($order['order_number']) ?></p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1">Order Date</p>
                            <p class="fw-bold"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="text-muted mb-1">Payment Method</p>
                            <p class="fw-bold text-capitalize">
                                <?= $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online Payment' ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="text-dark mb-1">Order Status</p>
                            <span class="badge order-status-btn text-capitalize"><?= $order['order_status'] ?></span>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Shipping Address</h6>
                    <address>
                        <strong><?= htmlspecialchars($order['full_name']) ?></strong><br>
                        <?= htmlspecialchars($order['address_line1']) ?><br>
                        <?php if ($order['address_line2']): ?>
                            <?= htmlspecialchars($order['address_line2']) ?><br>
                        <?php endif; ?>
                        <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
                        <?= htmlspecialchars($order['country']) ?><br>
                        Phone: <?= htmlspecialchars($order['phone']) ?>
                    </address>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Ordered Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Discount</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?= BASE_URL ?>/public/images/products/<?= $item['image_path'] ?>" 
                                                     alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                                     class="rounded me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($item['product_name']) ?></div>
                                                <?php if ($item['product_slug']): ?>
                                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>" 
                                                       class="small text-decoration-none">View Product</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?= $item['size_name'] ? htmlspecialchars($item['size_name']) : '-' ?>
                                    </td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end">
                                        <div>₹<?= number_format($item['final_price'], 2) ?></div>
                                        <?php if ($item['discount_amount'] > 0): ?>
                                            <small class="text-muted text-decoration-line-through">
                                                ₹<?= number_format($item['base_price'], 2) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-success">
                                        <?php if ($item['discount_amount'] > 0): ?>
                                            -₹<?= number_format($item['discount_amount'], 2) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold">₹<?= number_format($item['subtotal'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>₹<?= number_format($order['subtotal'], 2) ?></span>
                            </div>
                            
                            <?php if ($order['discount_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span><i class="bi bi-tag-fill"></i> Total Discount</span>
                                <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span>
                                    <?= $order['shipping_charge'] == 0 ? '<span class="text-success fw-bold">FREE</span>' : '₹' . number_format($order['shipping_charge'], 2) ?>
                                </span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                <span class="h5">Total Amount</span>
                                <span class="h5 text-dark">₹<?= number_format($order['total_amount'], 2) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="card shadow-sm">
                <div class="card-body text-center py-4">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="<?= BASE_URL ?>/user/orders" class="btn order-status-btn text-white">
                            <i class="bi bi-list-ul"></i> View All Orders
                        </a>
                        <a href="<?= BASE_URL ?>/product" class="btn order-status-btn text-white">
                            <i class="bi bi-shop"></i> Continue Shopping
                        </a>
                    </div>
                    
                    <p class="text-muted mt-3 mb-0 small">
                        Need help? <a href="<?= BASE_URL ?>/contact">Contact Us</a>
                    </p>
                </div>
            </div>
            
            <!-- What's Next -->
            <div class="card shadow-sm mt-4 border-0 bg-light">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-info-circle text-primary"></i> What Happens Next?</h6>
                    <ul class="mb-0">
                        <li class="mb-2">We'll send you an email confirmation shortly</li>
                        <li class="mb-2">Your order will be processed within 1-2 business days</li>
                        <li class="mb-2">You'll receive tracking information once shipped</li>
                        <li class="mb-0">Expected delivery: 5-7 business days</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-icon {
    animation: scaleIn 0.5s ease-in-out;
}

@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.order-number-box {
    background: #f8f9fa;
    border: 2px dashed #dee2e6;
    padding: 20px;
    border-radius: 10px;
}
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>