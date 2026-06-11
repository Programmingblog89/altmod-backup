<?php
ob_start();
$pageTitle   = 'Shipments';
$breadcrumbs = [['title' => 'Shipments', 'url' => '']];

$statusColors = [
    'NEW'               => 'secondary',
    'PICKUP SCHEDULED'  => 'info',
    'PICKED UP'         => 'primary',
    'IN TRANSIT'        => 'primary',
    'OUT FOR DELIVERY'  => 'warning',
    'DELIVERED'         => 'success',
    'CANCELLED'         => 'danger',
    'RTO'               => 'dark',
    'RTO DELIVERED'     => 'dark',
];
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <?php
    $statItems = [
        ['label' => 'Total',     'key' => 'total',            'color' => 'dark',      'status' => ''],
        ['label' => 'New',       'key' => 'new_shipments',    'color' => 'secondary', 'status' => 'NEW'],
        ['label' => 'Pickup Schd','key' => 'pickup_scheduled','color' => 'info',      'status' => 'PICKUP SCHEDULED'],
        ['label' => 'In Transit','key' => 'in_transit',       'color' => 'primary',   'status' => 'IN TRANSIT'],
        ['label' => 'Delivered', 'key' => 'delivered',        'color' => 'success',   'status' => 'DELIVERED'],
        ['label' => 'RTO',       'key' => 'rto',              'color' => 'warning',   'status' => 'RTO'],
        ['label' => 'Cancelled', 'key' => 'cancelled',        'color' => 'danger',    'status' => 'CANCELLED'],
    ];
    foreach ($statItems as $si):
        $active = $status === $si['status'];
    ?>
        <div class="col-6 col-md-3 col-xl">
            <a href="<?= BASE_URL ?>/admin/shipments<?= $si['status'] ? '?status=' . urlencode($si['status']) : '' ?>"
               class="text-decoration-none">
                <div class="card text-center border-0 shadow-sm h-100 <?= $active ? 'border-bottom border-' . $si['color'] . ' border-3' : '' ?>">
                    <div class="card-body py-3">
                        <div class="fs-4 fw-bold text-<?= $si['color'] ?>"><?= number_format($stats[$si['key']] ?? 0) ?></div>
                        <div class="small text-muted"><?= $si['label'] ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Unshipped Orders Alert -->
<?php if (!empty($unshippedOrders)): ?>
    <div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
        <i class="fas fa-box-open fa-lg flex-shrink-0"></i>
        <div>
            <strong><?= count($unshippedOrders) ?> order<?= count($unshippedOrders) > 1 ? 's' : '' ?> ready to ship</strong>
            — confirmed/processing orders without a shipment.
            <button class="btn btn-sm btn-warning ms-2" onclick="showCreateModal()">
                <i class="fas fa-plus me-1"></i> Create Shipment
            </button>
        </div>
    </div>
<?php endif; ?>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="search" name="search" class="form-control form-control-sm"
                       placeholder="Order#, AWB, customer name..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php foreach (array_keys($statusColors) as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucwords(strtolower($s)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-search me-1"></i> Filter
                </button>
                <a href="<?= BASE_URL ?>/admin/shipments" class="btn btn-outline-secondary btn-sm flex-fill">
                    <i class="fas fa-times me-1"></i> Clear
                </a>
                <button type="button" class="btn btn-success btn-sm flex-fill" onclick="showCreateModal()">
                    <i class="fas fa-plus me-1"></i> New
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Shipments Table -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h5 class="mb-0">
            Shipments
            <span class="badge bg-secondary ms-1"><?= count($shipments) ?></span>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="shipmentsTable" class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>AWB / Courier</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Pickup Date</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($shipments)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-shipping-fast fa-2x mb-2 d-block opacity-25"></i>
                                No shipments found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($shipments as $ship): ?>
                            <tr id="ship-row-<?= $ship['id'] ?>">
                                <td>
                                    <strong class="text-primary" style="font-size:12px;">
                                        <?= htmlspecialchars($ship['order_number']) ?>
                                    </strong>
                                    <br>
                                    <small class="text-muted">SR: <?= $ship['sr_order_id'] ?></small>
                                </td>
                                <td>
                                    <strong class="small"><?= htmlspecialchars($ship['full_name']) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($ship['city']) ?>, <?= htmlspecialchars($ship['state']) ?></small>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($ship['pincode']) ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($ship['awb_code'])): ?>
                                        <strong class="small"><?= htmlspecialchars($ship['awb_code']) ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted small">Pending AWB</span>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($ship['courier_name'] ?? '—') ?></small>
                                </td>
                                <td>
                                    <?php if ($ship['is_cod']): ?>
                                        <span class="badge bg-warning text-dark">COD</span>
                                        <br>
                                        <small class="text-muted">₹<?= number_format($ship['cod_amount'], 2) ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-success">Prepaid</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php $sc = $statusColors[$ship['shipment_status']] ?? 'secondary'; ?>
                                    <span class="badge bg-<?= $sc ?>" id="status-badge-<?= $ship['id'] ?>">
                                        <?= ucwords(strtolower($ship['shipment_status'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($ship['pickup_scheduled'])): ?>
                                        <small><?= date('d M Y', strtotime($ship['pickup_scheduled'])) ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">Not scheduled</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($ship['created_at'])) ?></small>
                                    <br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($ship['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if ($ship['shipment_status'] === 'NEW'): ?>
                                                <li>
                                                    <button class="dropdown-item" onclick="schedulePickup(<?= $ship['id'] ?>)">
                                                        <i class="fas fa-truck-pickup me-2 text-info"></i> Schedule Pickup
                                                    </button>
                                                </li>
                                            <?php endif; ?>
                                            <li>
                                                <button class="dropdown-item" onclick="getLabel(<?= $ship['id'] ?>)">
                                                    <i class="fas fa-tag me-2 text-primary"></i> Shipping Label
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item" onclick="getInvoice(<?= $ship['id'] ?>)">
                                                    <i class="fas fa-file-invoice me-2 text-success"></i> Invoice
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item" onclick="getManifest(<?= $ship['id'] ?>)">
                                                    <i class="fas fa-clipboard-list me-2 text-secondary"></i> Manifest
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button class="dropdown-item" onclick="refreshTracking(<?= $ship['id'] ?>, this)">
                                                    <i class="fas fa-sync me-2 text-warning"></i> Refresh Tracking
                                                </button>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                   href="https://shiprocket.co/tracking/<?= htmlspecialchars($ship['awb_code'] ?? '') ?>"
                                                   target="_blank">
                                                    <i class="fas fa-external-link-alt me-2 text-info"></i> Track on Shiprocket
                                                </a>
                                            </li>
                                            <?php if (!in_array($ship['shipment_status'], ['DELIVERED','CANCELLED','RTO'])): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-danger"
                                                            onclick="cancelShipment(<?= $ship['id'] ?>, '<?= htmlspecialchars($ship['order_number']) ?>')">
                                                        <i class="fas fa-times-circle me-2"></i> Cancel Shipment
                                                    </button>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     MODAL: Create Shipment
════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="createShipmentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-box me-2"></i>Create Shipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <!-- Step 1: Select Order -->
                <div id="step1">
                    <h6 class="fw-bold mb-3">Step 1: Select Order</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Choose Order to Ship</label>
                        <select id="selectOrder" class="form-select">
                            <option value="">-- Select Order --</option>
                            <?php foreach ($unshippedOrders as $uo): ?>
                                <option value="<?= $uo['id'] ?>"
                                        data-payment="<?= $uo['payment_method'] ?>"
                                        data-amount="<?= $uo['total_amount'] ?>"
                                        data-pincode="<?= htmlspecialchars($uo['pincode']) ?>"
                                        data-city="<?= htmlspecialchars($uo['city']) ?>">
                                    <?= htmlspecialchars($uo['order_number']) ?>
                                    — <?= htmlspecialchars($uo['full_name']) ?>
                                    (<?= htmlspecialchars($uo['city']) ?>, <?= $uo['pincode'] ?>)
                                    [<?= strtoupper($uo['payment_method']) ?>]
                                    ₹<?= number_format($uo['total_amount'], 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button onclick="checkCouriers()" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Check Available Couriers
                    </button>
                    <div id="courierLoading" class="mt-2 text-muted d-none">
                        <i class="fas fa-spinner fa-spin me-1"></i> Checking serviceability...
                    </div>
                </div>

                <!-- Step 2: Select Courier -->
                <div id="step2" class="d-none">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <button class="btn btn-sm btn-outline-secondary" onclick="goBackToStep1()">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <h6 class="fw-bold mb-0">Step 2: Select Courier</h6>
                    </div>

                    <div id="orderSummaryBox" class="alert alert-light border mb-3 small"></div>

                    <div id="courierList" class="list-group mb-3"></div>

                    <div id="noCouriers" class="alert alert-warning d-none">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No couriers available for this pincode. Check the delivery area.
                    </div>

                    <button id="confirmShipBtn" onclick="confirmShipment()" class="btn btn-success d-none">
                        <i class="fas fa-check me-1"></i> Confirm & Create Shipment
                    </button>
                    <div id="shipmentLoading" class="mt-2 text-muted d-none">
                        <i class="fas fa-spinner fa-spin me-1"></i> Creating shipment...
                    </div>
                </div>

                <!-- Step 3: Done -->
                <div id="step3" class="d-none text-center py-3">
                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                    <h5 class="text-success">Shipment Created!</h5>
                    <div id="shipmentResult" class="text-muted small mt-2"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     MODAL: Tracking Details
════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="trackingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-map-marker-alt me-2"></i>Tracking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="trackingBody">
                <div class="text-center text-muted py-3">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2 d-block"></i>
                    Fetching latest tracking...
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const BASE = '<?= BASE_URL ?>';
let selectedOrderId  = null;
let selectedCourierId = null;

const createModal   = new bootstrap.Modal(document.getElementById('createShipmentModal'));
const trackingModal = new bootstrap.Modal(document.getElementById('trackingModal'));

// ── Open Create Modal ────────────────────────────────────────────────────────
function showCreateModal() {
    goBackToStep1();
    createModal.show();
}

function goBackToStep1() {
    document.getElementById('step1').classList.remove('d-none');
    document.getElementById('step2').classList.add('d-none');
    document.getElementById('step3').classList.add('d-none');
    selectedOrderId   = null;
    selectedCourierId = null;
}

// ── Step 1: Check Couriers ───────────────────────────────────────────────────
function checkCouriers() {
    const sel = document.getElementById('selectOrder');
    if (!sel.value) { alert('Please select an order first.'); return; }

    selectedOrderId = sel.value;
    const opt       = sel.options[sel.selectedIndex];

    document.getElementById('courierLoading').classList.remove('d-none');

    const fd = new FormData();
    fd.append('order_id', selectedOrderId);

    fetch(`${BASE}/admin/shipments/check-courier`, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            document.getElementById('courierLoading').classList.add('d-none');

            if (!res.success) { alert(res.message || 'Failed to fetch couriers'); return; }

            document.getElementById('step1').classList.add('d-none');
            document.getElementById('step2').classList.remove('d-none');

            // Summary box
            document.getElementById('orderSummaryBox').innerHTML =
                `<strong>Order:</strong> ${sel.options[sel.selectedIndex].text}<br>
                 <strong>Delivery to:</strong> ${opt.dataset.city} — ${opt.dataset.pincode}<br>
                 <strong>Payment:</strong> ${opt.dataset.payment.toUpperCase()} | 
                 <strong>Amount:</strong> ₹${parseFloat(opt.dataset.amount).toLocaleString('en-IN')}`;

            // Render couriers
            const list = document.getElementById('courierList');
            list.innerHTML = '';
            const noCouriers = document.getElementById('noCouriers');

            if (!res.couriers || res.couriers.length === 0) {
                noCouriers.classList.remove('d-none');
                document.getElementById('confirmShipBtn').classList.add('d-none');
                return;
            }

            noCouriers.classList.add('d-none');
            document.getElementById('confirmShipBtn').classList.remove('d-none');

            res.couriers.forEach(c => {
                const item = document.createElement('a');
                item.href  = '#';
                item.className = 'list-group-item list-group-item-action d-flex align-items-center gap-3 py-3';
                item.dataset.courierId = c.id;
                item.innerHTML = `
                    <input type="radio" name="courier" class="form-check-input flex-shrink-0" value="${c.id}">
                    <div class="flex-grow-1">
                        <strong>${c.name}</strong>
                        ${c.cod ? '<span class="badge bg-warning text-dark ms-1 small">COD</span>' : ''}
                        <div class="small text-muted">
                            ETD: ${c.etd}
                            ${c.rating ? ' · Rating: ' + c.rating : ''}
                        </div>
                    </div>
                    <div class="text-end">
                        <strong class="text-success">₹${c.rate}</strong>
                        <div class="small text-muted">Shipping</div>
                    </div>`;
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.querySelectorAll('#courierList .list-group-item').forEach(el => {
                        el.classList.remove('active');
                        el.querySelector('input').checked = false;
                    });
                    this.classList.add('active');
                    this.querySelector('input').checked = true;
                    selectedCourierId = c.id;
                });
                list.appendChild(item);
            });

            // Auto-select first
            if (res.couriers.length > 0) {
                list.firstChild.click();
            }
        })
        .catch(() => {
            document.getElementById('courierLoading').classList.add('d-none');
            alert('Network error. Please try again.');
        });
}

// ── Step 2: Confirm Shipment ─────────────────────────────────────────────────
function confirmShipment() {
    if (!selectedCourierId) { alert('Please select a courier.'); return; }

    document.getElementById('confirmShipBtn').classList.add('d-none');
    document.getElementById('shipmentLoading').classList.remove('d-none');

    const fd = new FormData();
    fd.append('order_id',   selectedOrderId);
    fd.append('courier_id', selectedCourierId);

    fetch(`${BASE}/admin/shipments/create`, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            document.getElementById('shipmentLoading').classList.add('d-none');

            if (!res.success) {
                document.getElementById('confirmShipBtn').classList.remove('d-none');
                alert(res.message || 'Failed to create shipment');
                return;
            }

            document.getElementById('step2').classList.add('d-none');
            document.getElementById('step3').classList.remove('d-none');
            document.getElementById('shipmentResult').innerHTML =
                `AWB Code: <strong>${res.awb_code || 'Pending'}</strong><br>
                 Shiprocket Order ID: <strong>${res.sr_order_id}</strong>`;

            // Reload page after 2s
            setTimeout(() => location.reload(), 2000);
        })
        .catch(() => {
            document.getElementById('shipmentLoading').classList.add('d-none');
            document.getElementById('confirmShipBtn').classList.remove('d-none');
            alert('Network error. Please try again.');
        });
}

// ── Schedule Pickup ──────────────────────────────────────────────────────────
function schedulePickup(id) {
    if (!confirm('Schedule pickup for this shipment?')) return;

    fetch(`${BASE}/admin/shipments/${id}/pickup`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                document.getElementById('status-badge-' + id).textContent = 'Pickup Scheduled';
                document.getElementById('status-badge-' + id).className   = 'badge bg-info';
                alert('✓ ' + res.message);
            } else {
                alert('✗ ' + (res.message || 'Failed'));
            }
        });
}

// ── Label / Invoice / Manifest (open PDF) ────────────────────────────────────
function getLabel(id) {
    openDoc(`${BASE}/admin/shipments/${id}/label`, 'label_url', 'Generating label...');
}
function getInvoice(id) {
    openDoc(`${BASE}/admin/shipments/${id}/invoice`, 'invoice_url', 'Generating invoice...');
}
function getManifest(id) {
    openDoc(`${BASE}/admin/shipments/${id}/manifest`, 'manifest_url', 'Generating manifest...');
}

function openDoc(url, key, loadingMsg) {
    const t = alert; // reuse native alert for simplicity
    // Show a temporary toast-style message
    const toast = document.createElement('div');
    toast.className   = 'position-fixed bottom-0 end-0 m-3 alert alert-info shadow';
    toast.style.zIndex = 9999;
    toast.innerHTML   = `<i class="fas fa-spinner fa-spin me-2"></i>${loadingMsg}`;
    document.body.appendChild(toast);

    fetch(url, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            document.body.removeChild(toast);
            if (res.success && res[key]) {
                window.open(res[key], '_blank');
            } else {
                alert(res.message || 'Document not ready. Try again in a moment.');
            }
        })
        .catch(() => {
            document.body.removeChild(toast);
            alert('Network error.');
        });
}

// ── Refresh Tracking ─────────────────────────────────────────────────────────
function refreshTracking(id, btn) {
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Tracking...';
    btn.disabled  = true;

    fetch(`${BASE}/admin/shipments/${id}/track`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            btn.innerHTML = orig;
            btn.disabled  = false;

            if (!res.success) { alert(res.message || 'Failed'); return; }

            // Update badge
            const badge = document.getElementById('status-badge-' + id);
            if (badge) badge.textContent = res.status;

            // Show tracking modal
            const bodyEl = document.getElementById('trackingBody');
            let html = `<p class="mb-3"><strong>Current Status:</strong>
                        <span class="badge bg-primary ms-1">${res.status}</span></p>`;

            if (res.activities && res.activities.length) {
                html += '<ul class="list-group list-group-flush">';
                res.activities.forEach(a => {
                    html += `<li class="list-group-item px-0 py-2">
                                 <div class="small fw-semibold">${a['sr-status'] || a.status || ''}</div>
                                 <div class="text-muted" style="font-size:11px;">${a.date || a['updated'] || ''} — ${a.location || a.activity || ''}</div>
                             </li>`;
                });
                html += '</ul>';
            } else {
                html += '<p class="text-muted small">No detailed activity yet.</p>';
            }

            bodyEl.innerHTML = html;
            trackingModal.show();
        })
        .catch(() => {
            btn.innerHTML = orig;
            btn.disabled  = false;
            alert('Network error.');
        });
}

// ── Cancel Shipment ──────────────────────────────────────────────────────────
function cancelShipment(id, orderNum) {
    if (!confirm(`Cancel shipment for order ${orderNum}? This cannot be undone.`)) return;

    fetch(`${BASE}/admin/shipments/${id}/cancel`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                document.getElementById('status-badge-' + id).textContent = 'Cancelled';
                document.getElementById('status-badge-' + id).className   = 'badge bg-danger';
                alert('✓ Shipment cancelled');
            } else {
                alert('✗ ' + (res.message || 'Failed'));
            }
        });
}

// ── DataTable ────────────────────────────────────────────────────────────────
$(document).ready(function () {
    $('#shipmentsTable').DataTable({
        order: [[6, 'desc']],
        pageLength:  25,
        columnDefs:  [{ orderable: false, targets: [7] }]
    });
});
</script>