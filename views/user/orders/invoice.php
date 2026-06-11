<?php
// views/user/orders/invoice.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Order #<?= $order['order_number'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            background: #fff;
        }
        .invoice-header {
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="invoice-box">
            <!-- Print Button -->
            <div class="text-end mb-3 no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
            </div>

            <!-- Invoice Header -->
            <div class="invoice-header">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="mb-0">INVOICE</h2>
                        <p class="text-muted mb-0">Order #<?= $order['order_number'] ?></p>
                        <p class="text-muted">Date: <?= date('d M Y', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h3>altMod</h3>
                        <p class="mb-0">Handcrafted with Love</p>
                        <p class="mb-0">contact@altmod.com</p>
                        <p class="mb-0">+91-9876543210</p>
                    </div>
                </div>
            </div>

            <!-- Bill To & Ship To -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold">Bill To:</h6>
                    <p class="mb-0"><?= htmlspecialchars($order['customer_name']) ?></p>
                    <p class="mb-0"><?= htmlspecialchars($order['customer_email']) ?></p>
                    <p class="mb-0"><?= htmlspecialchars($order['customer_mobile']) ?></p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold">Ship To:</h6>
                    <p class="mb-0"><?= htmlspecialchars($order['delivery_name']) ?></p>
                    <p class="mb-0"><?= htmlspecialchars($order['address_line1']) ?></p>
                    <?php if ($order['address_line2']): ?>
                        <p class="mb-0"><?= htmlspecialchars($order['address_line2']) ?></p>
                    <?php endif; ?>
                    <p class="mb-0">
                        <?= htmlspecialchars($order['city']) ?>, 
                        <?= htmlspecialchars($order['state']) ?> - 
                        <?= htmlspecialchars($order['pincode']) ?>
                    </p>
                    <p class="mb-0"><?= htmlspecialchars($order['delivery_mobile']) ?></p>
                </div>
            </div>

            <!-- Order Items Table -->
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>S.No</th>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sno = 1;
                    foreach ($order_items as $item): 
                    ?>
                    <tr>
                        <td><?= $sno++ ?></td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['size_name'] ?? '-' ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>₹<?= number_format($item['subtotal'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end"><strong>Subtotal:</strong></td>
                        <td><strong>₹<?= number_format($order['subtotal'], 2) ?></strong></td>
                    </tr>
                    <?php if ($order['discount_amount'] > 0): ?>
                    <tr>
                        <td colspan="5" class="text-end">Discount:</td>
                        <td class="text-success">-₹<?= number_format($order['discount_amount'], 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td colspan="5" class="text-end">Shipping:</td>
                        <td>₹<?= number_format($order['shipping_charge'], 2) ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end">Tax (GST 18%):</td>
                        <td>₹<?= number_format($order['tax_amount'], 2) ?></td>
                    </tr>
                    <tr class="table-primary">
                        <td colspan="5" class="text-end"><strong>Total Amount:</strong></td>
                        <td><strong>₹<?= number_format($order['total_amount'], 2) ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Payment Info -->
            <div class="row mt-4">
                <div class="col-12">
                    <h6 class="fw-bold">Payment Information:</h6>
                    <p class="mb-0">Payment Method: <span class="text-capitalize"><?= str_replace('_', ' ', $order['payment_method']) ?></span></p>
                    <p class="mb-0">Payment Status: <span class="text-capitalize"><?= $order['payment_status'] ?></span></p>
                    <?php if ($order['transaction_id']): ?>
                        <p class="mb-0">Transaction ID: <?= $order['transaction_id'] ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-5 pt-4 border-top">
                <p class="text-muted mb-0">Thank you for shopping with us!</p>
                <p class="text-muted small">For any queries, contact us at support@altmod.com</p>
            </div>
        </div>
    </div>
</body>
</html>