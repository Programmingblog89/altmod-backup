<?php
ob_start();
$pageTitle   = 'Order #' . htmlspecialchars($order['order_number']);
$breadcrumbs = [
    ['title' => 'Orders', 'url' => BASE_URL . '/admin/orders'],
    ['title' => 'Order #' . htmlspecialchars($order['order_number']), 'url' => '']
];

$orderColors = [
    'pending'    => 'warning',
    'confirmed'  => 'primary',
    'processing' => 'info',
    'shipped'    => 'secondary',
    'delivered'  => 'success',
    'cancelled'  => 'danger',
    'returned'   => 'dark',
];
$payColors = [
    'pending'  => 'warning',
    'paid'     => 'success',
    'failed'   => 'danger',
    'refunded' => 'info',
];
$itemStatusColors = [
    'pending'            => 'secondary',
    'confirmed'          => 'info',
    'production_started' => 'warning',
    'quality_check'      => 'warning',
    'packed'             => 'primary',
    'shipped'            => 'info',
    'delivered'          => 'success',
    'cancelled'          => 'danger',
    'returned'           => 'dark',
];

$oc = $orderColors[$order['order_status']] ?? 'secondary';
$pc = $payColors[$order['payment_status']]  ?? 'secondary';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
    --gray-50: #fafafa;
    --gray-100: #f3f3f3;
    --gray-200: #e8e8e8;
    --gray-400: #a0a0a0;
    --gray-600: #555555;
    --radius: 4px;
}

body, .card, .form-control, .form-select {
    font-family: 'Barlow', sans-serif;
}

/* Page header */
.page-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 24px;
}

.page-top h4 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--black);
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-top h4::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 22px;
    background: var(--red);
    border-radius: 2px;
    flex-shrink: 0;
}

.page-top small {
    font-size: 0.8rem;
    color: var(--gray-400);
}

.btn-back {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 16px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, color 0.15s;
}

.btn-back:hover {
    background: var(--black);
    color: var(--white);
}

/* Cards */
.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-header {
    background: var(--black);
    padding: 12px 18px;
    border-bottom: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-header strong {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
}

.card-header i {
    color: var(--red);
    font-size: 0.85rem;
}

.card-header .badge {
    margin-left: auto;
}

.card-body {
    padding: 18px;
}

/* Tables */
.table {
    font-size: 0.875rem;
    font-family: 'Barlow', sans-serif;
    margin: 0;
}

.table thead th {
    background: var(--gray-50);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.72rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 10px 14px;
    border-bottom: 2px solid var(--gray-200);
    border-top: none;
    white-space: nowrap;
}

.table tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

.table tbody tr:hover {
    background: #fff5f5;
}

.table tbody td {
    padding: 10px 14px;
    vertical-align: middle;
    border: none;
    border-bottom: 1px solid var(--gray-200);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tfoot tr {
    border-top: 1.5px solid var(--gray-200);
}

.table tfoot td {
    padding: 9px 14px;
    border: none;
    border-top: 1px solid var(--gray-200);
    font-size: 0.875rem;
}

.table-borderless td {
    border: none !important;
    padding: 6px 0;
}

/* Table primary footer row */
.table .table-primary {
    background: var(--black) !important;
}

.table .table-primary td {
    color: var(--white) !important;
    border-color: var(--black) !important;
}

/* Product image */
.item-img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1.5px solid var(--gray-200);
    display: block;
}

.item-img-placeholder {
    width: 48px;
    height: 48px;
    border-radius: var(--radius);
    border: 1.5px solid var(--gray-200);
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-400);
}

/* Badges */
.badge {
    border-radius: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    font-size: 0.72rem;
    padding: 3px 8px;
}

.badge.bg-warning   { background: #d97706 !important; color: #fff !important; }
.badge.bg-primary   { background: var(--red) !important; color: #fff !important; }
.badge.bg-info      { background: #0284c7 !important; color: #fff !important; }
.badge.bg-secondary { background: var(--gray-600) !important; color: #fff !important; }
.badge.bg-success   { background: #16a34a !important; }
.badge.bg-danger    { background: var(--red) !important; }
.badge.bg-dark      { background: var(--black) !important; }
.badge.bg-light     { background: var(--gray-100) !important; color: var(--black) !important; border: 1px solid var(--gray-200) !important; }

.text-primary  { color: var(--red) !important; }
.text-success  { color: #16a34a !important; }
.text-info     { color: #0284c7 !important; }
.text-muted    { color: var(--gray-400) !important; }
.text-danger   { color: var(--red) !important; }
.text-warning  { color: #d97706 !important; }

/* Info table labels */
.info-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gray-600);
    white-space: nowrap;
    padding-right: 12px !important;
}

/* Address */
address {
    font-size: 0.875rem;
    line-height: 1.8;
    color: var(--black);
    margin: 0;
}

/* Timeline */
.timeline-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.8rem;
}

.timeline-icon.bg-primary  { background: var(--red) !important; color: #fff; }
.timeline-icon.bg-info     { background: #0284c7 !important; color: #fff; }
.timeline-icon.bg-success  { background: #16a34a !important; color: #fff; }
.timeline-icon.bg-danger   { background: var(--red) !important; color: #fff; }
.timeline-icon.bg-warning  { background: #d97706 !important; color: #fff; }

.timeline-line {
    width: 2px;
    height: 24px;
    background: var(--gray-200);
    margin: 4px auto;
}

/* Notes section */
.note-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--gray-600);
    display: block;
    margin-bottom: 4px;
}

/* Form elements */
.form-label {
    font-weight: 600;
    font-size: 0.72rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--black);
    margin-bottom: 6px;
    display: block;
}

.form-control,
.form-select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.875rem;
    color: var(--black);
    background: var(--white);
    padding: 8px 12px;
    transition: border-color 0.15s;
    font-family: 'Barlow', sans-serif;
}

.form-control-sm,
.form-select-sm {
    padding: 6px 10px;
    font-size: 0.82rem;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
    background: var(--white);
}

.form-control::placeholder {
    color: var(--gray-400);
}

/* Right panel buttons */
.btn-update-order {
    background: var(--red);
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.85rem;
    padding: 9px 16px;
    width: 100%;
    cursor: pointer;
    transition: background 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-update-order:hover {
    background: var(--red-dark);
}

.btn-update-payment {
    background: #16a34a;
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.85rem;
    padding: 9px 16px;
    width: 100%;
    cursor: pointer;
    transition: background 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-update-payment:hover {
    background: #15803d;
}

/* Msg alerts */
.msg-alert {
    border-radius: var(--radius);
    font-size: 0.82rem;
    padding: 8px 12px;
    margin-top: 10px;
}

.msg-alert.success { background: #f0fdf4; border: 1.5px solid #16a34a; color: #15803d; }
.msg-alert.danger  { background: #fff5f5; border: 1.5px solid var(--red); color: var(--red-dark); }
.msg-alert.loading { background: var(--gray-50); border: 1.5px solid var(--gray-200); color: var(--gray-600); }
</style>

<!-- Page Header -->
<div class="page-top">
    <div>
        <h4>Order #<?= htmlspecialchars($order['order_number']) ?></h4>
        <small><i class="fas fa-clock me-1"></i>Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></small>
    </div>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row g-4">

    <!-- ── LEFT COLUMN ── -->
    <div class="col-12 col-xl-8">

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-shopping-bag"></i>
                <strong>Order Items</strong>
                <span class="badge bg-secondary ms-auto"><?= count($items) ?> item<?= count($items) != 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th style="width:60px;"></th>
                                <th>Product</th>
                                <th class="text-center">Size / Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Discount</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Fulfillment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item):
                                $isCls = $itemStatusColors[$item['item_status'] ?? 'pending'] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="ps-3">
                                    <?php if (!empty($item['product_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($item['product_image']) ?>"
                                             class="item-img">
                                    <?php else: ?>
                                        <div class="item-img-placeholder">
                                            <i class="fas fa-tshirt"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                                    <?php if (!empty($item['designer_name'])): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-palette me-1"></i><?= htmlspecialchars($item['designer_name']) ?>
                                        </small>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tracking_number'])): ?>
                                        <div class="mt-1">
                                            <small class="text-info">
                                                <i class="fas fa-truck me-1"></i>
                                                <?= htmlspecialchars($item['courier_name'] ?? '') ?>
                                                · <?= htmlspecialchars($item['tracking_number']) ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($item['size_name'])): ?>
                                        <span class="badge bg-light d-block mb-1">
                                            <?= htmlspecialchars($item['size_name']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="fw-bold">× <?= (int)$item['quantity'] ?></span>
                                </td>
                                <td class="text-end">
                                    ₹<?= number_format($item['unit_price'], 2) ?>
                                    <?php if (($item['price_adjustment'] ?? 0) != 0): ?>
                                        <br><small class="text-muted"><?= $item['price_adjustment'] > 0 ? '+' : '' ?>₹<?= number_format($item['price_adjustment'], 2) ?> (size)</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if (($item['discount_amount'] ?? 0) > 0): ?>
                                        <span class="text-success">-₹<?= number_format($item['discount_amount'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <strong>₹<?= number_format($item['item_total'], 2) ?></strong>
                                    <?php if (!empty($item['commission_percentage'])): ?>
                                        <br><small class="text-muted" title="Designer payout after <?= $item['commission_percentage'] ?>% platform fee">
                                            Designer: ₹<?= number_format($item['designer_payout'] ?? 0, 2) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $isCls ?>">
                                        <?= ucwords(str_replace('_', ' ', $item['item_status'] ?? 'pending')) ?>
                                    </span>
                                    <?php if (!empty($item['expected_delivery'])): ?>
                                        <br><small class="text-muted" style="font-size:0.65rem;">
                                            ETA: <?= date('d M', strtotime($item['expected_delivery'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">Subtotal</td>
                                <td class="text-end pe-3" colspan="2">₹<?= number_format($order['subtotal'], 2) ?></td>
                            </tr>
                            <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 text-success fw-semibold">Discount</td>
                                <td class="text-end pe-3 text-success" colspan="2">-₹<?= number_format($order['discount_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">Shipping</td>
                                <td class="text-end pe-3" colspan="2">
                                    <?= ($order['shipping_charge'] ?? 0) > 0
                                        ? '₹' . number_format($order['shipping_charge'], 2)
                                        : '<span class="text-success">Free</span>' ?>
                                </td>
                            </tr>
                            <?php if (($order['donation_amount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="5" class="text-end pe-3 fw-semibold">
                                    <i class="fas fa-heart text-danger me-1"></i>Designer Tip
                                </td>
                                <td class="text-end pe-3" colspan="2">₹<?= number_format($order['donation_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr class="table-primary">
                                <td colspan="5" class="text-end pe-3 fw-bold fs-6">Total</td>
                                <td class="text-end pe-3 fw-bold fs-6" colspan="2">₹<?= number_format($order['total_amount'], 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Designer Fulfillment Summary -->
        <?php
        $byDesigner = [];
        foreach ($items as $item) {
            $dId = $item['designer_id'] ?? 0;
            if (!isset($byDesigner[$dId])) {
                $byDesigner[$dId] = ['name' => $item['designer_name'] ?? ('Designer #' . $dId), 'items' => [], 'payout' => 0];
            }
            $byDesigner[$dId]['items'][] = $item;
            $byDesigner[$dId]['payout'] += ($item['designer_payout'] ?? 0);
        }
        if (count($byDesigner) > 0):
        ?>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-palette"></i>
                <strong>Designer Fulfillment Summary</strong>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Designer</th>
                            <th class="text-center">Items</th>
                            <th class="text-center">Item Statuses</th>
                            <th class="text-end">Payout Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byDesigner as $dId => $dData): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($dData['name']) ?></strong></td>
                            <td class="text-center"><?= count($dData['items']) ?></td>
                            <td class="text-center">
                                <?php foreach ($dData['items'] as $di):
                                    $diCls = $itemStatusColors[$di['item_status'] ?? 'pending'] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $diCls ?> me-1">
                                    <?= ucwords(str_replace('_', ' ', $di['item_status'] ?? 'pending')) ?>
                                </span>
                                <?php endforeach; ?>
                            </td>
                            <td class="text-end fw-semibold">₹<?= number_format($dData['payout'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Customer & Shipping -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-user"></i>
                        <strong>Customer Information</strong>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="info-label">Name</td>
                                <td><strong><?= htmlspecialchars($order['full_name']) ?></strong></td>
                            </tr>
                            <tr>
                                <td class="info-label">Email</td>
                                <td><?= htmlspecialchars($order['email']) ?></td>
                            </tr>
                            <tr>
                                <td class="info-label">Phone</td>
                                <td><?= htmlspecialchars($order['phone']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Shipping Address</strong>
                    </div>
                    <div class="card-body">
                        <address>
                            <?= htmlspecialchars($order['address_line1']) ?>
                            <?php if (!empty($order['address_line2'])): ?>
                                <br><?= htmlspecialchars($order['address_line2']) ?>
                            <?php endif; ?>
                            <br><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> – <?= htmlspecialchars($order['pincode']) ?>
                            <br><?= htmlspecialchars($order['country'] ?? 'India') ?>
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-history"></i>
                <strong>Order Timeline</strong>
            </div>
            <div class="card-body">
                <?php
                $timeline = [
                    ['label' => 'Order Placed',    'time' => $order['created_at'],          'icon' => 'fa-shopping-cart', 'color' => 'primary'],
                    ['label' => 'Order Confirmed', 'time' => $order['confirmed_at'] ?? null, 'icon' => 'fa-check-circle',  'color' => 'primary'],
                    ['label' => 'Shipped',         'time' => $order['shipped_at'] ?? null,   'icon' => 'fa-truck',         'color' => 'info'],
                    ['label' => 'Delivered',       'time' => $order['delivered_at'] ?? null, 'icon' => 'fa-box',           'color' => 'success'],
                    ['label' => 'Cancelled',       'time' => $order['cancelled_at'] ?? null, 'icon' => 'fa-times-circle',  'color' => 'danger'],
                ];
                $shown = array_values(array_filter($timeline, fn($t) => $t['label'] === 'Order Placed' || !empty($t['time'])));
                $count = count($shown);
                foreach ($shown as $idx => $tl):
                ?>
                <div class="d-flex align-items-start <?= $idx < $count - 1 ? 'mb-3' : '' ?>">
                    <div class="me-3 text-center" style="min-width:40px;">
                        <div class="timeline-icon bg-<?= $tl['color'] ?>">
                            <i class="fas <?= $tl['icon'] ?>"></i>
                        </div>
                        <?php if ($idx < $count - 1): ?>
                            <div class="timeline-line"></div>
                        <?php endif; ?>
                    </div>
                    <div class="pt-1">
                        <div class="fw-semibold" style="font-size:0.875rem;"><?= $tl['label'] ?></div>
                        <?php if (!empty($tl['time'])): ?>
                            <div class="text-muted" style="font-size:0.75rem;">
                                <?= date('d M Y, h:i A', strtotime($tl['time'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Notes -->
        <?php if (!empty($order['order_notes']) || !empty($order['admin_notes']) || !empty($order['cancellation_reason'])): ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-sticky-note"></i>
                <strong>Notes</strong>
            </div>
            <div class="card-body">
                <?php if (!empty($order['order_notes'])): ?>
                <div class="mb-3">
                    <span class="note-label">Customer Note</span>
                    <p class="mb-0" style="font-size:0.875rem;"><?= nl2br(htmlspecialchars($order['order_notes'])) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['admin_notes'])): ?>
                <div class="mb-3">
                    <span class="note-label">Admin Note</span>
                    <p class="mb-0" style="font-size:0.875rem;"><?= nl2br(htmlspecialchars($order['admin_notes'])) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($order['cancellation_reason'])): ?>
                <div>
                    <span class="note-label" style="color:var(--red);">Cancellation Reason</span>
                    <p class="mb-0" style="font-size:0.875rem;"><?= nl2br(htmlspecialchars($order['cancellation_reason'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- ── RIGHT COLUMN ── -->
    <div class="col-12 col-xl-4">

        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-receipt"></i>
                <strong>Order Summary</strong>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="info-label">Order Status</td>
                        <td class="text-end">
                            <span class="badge bg-<?= $oc ?>" id="order-status-badge">
                                <?= ucfirst($order['order_status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Payment Status</td>
                        <td class="text-end">
                            <span class="badge bg-<?= $pc ?>" id="payment-status-badge">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Payment Method</td>
                        <td class="text-end"><strong><?= strtoupper($order['payment_method']) ?></strong></td>
                    </tr>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <tr>
                        <td class="info-label">Transaction ID</td>
                        <td class="text-end" style="font-size:0.75rem;"><?= htmlspecialchars($order['transaction_id']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($order['razorpay_order_id'])): ?>
                    <tr>
                        <td class="info-label">Razorpay ID</td>
                        <td class="text-end" style="font-size:0.75rem;"><?= htmlspecialchars($order['razorpay_order_id']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="border-top:1.5px solid var(--gray-200);">
                        <td class="fw-bold">Total</td>
                        <td class="text-end fw-bold" style="font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;">
                            ₹<?= number_format($order['total_amount'], 2) ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Update Order Status -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-edit"></i>
                <strong>Update Order Status</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select id="orderStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                            <option value="<?= $s ?>" <?= $order['order_status'] === $s ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Note <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <textarea id="adminNote" class="form-control form-control-sm" rows="3"
                              placeholder="Add a note..."><?= htmlspecialchars($order['admin_notes'] ?? '') ?></textarea>
                </div>
                <button onclick="updateOrderStatus()" class="btn-update-order">
                    <i class="fas fa-save"></i> Update Order Status
                </button>
                <div id="orderMsg" class="d-none"></div>
            </div>
        </div>

        <!-- Update Payment Status -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-credit-card"></i>
                <strong>Update Payment Status</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Payment Status</label>
                    <select id="paymentStatusSelect" class="form-select form-select-sm">
                        <?php foreach (['pending','paid','failed','refunded'] as $p): ?>
                            <option value="<?= $p ?>" <?= $order['payment_status'] === $p ? 'selected' : '' ?>>
                                <?= ucfirst($p) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Transaction ID <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <input id="txnId" type="text" class="form-control form-control-sm"
                           placeholder="e.g. pay_xxx..."
                           value="<?= htmlspecialchars($order['transaction_id'] ?? '') ?>">
                </div>
                <button onclick="updatePaymentStatus()" class="btn-update-payment">
                    <i class="fas fa-save"></i> Update Payment Status
                </button>
                <div id="paymentMsg" class="d-none"></div>
            </div>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const ORDER_ID = <?= (int)$order['id'] ?>;
const BASE     = '<?= BASE_URL ?>';

const orderColors = {
    pending:'warning', confirmed:'primary', processing:'info',
    shipped:'secondary', delivered:'success', cancelled:'danger', returned:'dark'
};
const paymentColors = {
    pending:'warning', paid:'success', failed:'danger', refunded:'info'
};

function showMsg(elId, type, text) {
    const el = document.getElementById(elId);
    el.className = 'msg-alert ' + type;
    el.textContent = text;
    if (type === 'success') setTimeout(() => el.className = 'd-none', 3000);
}

function updateOrderStatus() {
    const status = document.getElementById('orderStatusSelect').value;
    const note   = document.getElementById('adminNote').value;
    const fd     = new FormData();
    fd.append('order_status', status);
    fd.append('admin_notes',  note);

    showMsg('orderMsg', 'loading', 'Updating...');

    fetch(`${BASE}/admin/orders/${ORDER_ID}/status`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('orderMsg', res.success ? 'success' : 'danger', res.message);
            if (res.success) {
                const badge = document.getElementById('order-status-badge');
                badge.className   = 'badge bg-' + (orderColors[res.new_status] || 'secondary');
                badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('orderMsg', 'danger', 'Network error.'));
}

function updatePaymentStatus() {
    const status = document.getElementById('paymentStatusSelect').value;
    const txnId  = document.getElementById('txnId').value;
    const fd     = new FormData();
    fd.append('payment_status', status);
    fd.append('transaction_id', txnId);

    showMsg('paymentMsg', 'loading', 'Updating...');

    fetch(`${BASE}/admin/orders/${ORDER_ID}/payment`, { method:'POST', body:fd })
        .then(r => r.json())
        .then(res => {
            showMsg('paymentMsg', res.success ? 'success' : 'danger', res.message);
            if (res.success) {
                const badge = document.getElementById('payment-status-badge');
                badge.className   = 'badge bg-' + (paymentColors[res.new_status] || 'secondary');
                badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                setTimeout(() => location.reload(), 1200);
            }
        })
        .catch(() => showMsg('paymentMsg', 'danger', 'Network error.'));
}

</script>