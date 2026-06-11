<?php 
ob_start();
$pageTitle   = 'Designer Brand Submissions';
$breadcrumbs = [
    ['title' => 'Brands',          'url' => '/admin/brands'],
    ['title' => 'Designer Brands', 'url' => ''],
];
?>

<!-- Stats -->
<div class="stat-grid">
    <div class="stat-card stat-pending">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-num" id="statPending"><?= (int)($stats['pending']  ?? 0) ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card stat-approved">
        <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
        <div class="stat-num" id="statApproved"><?= (int)($stats['approved'] ?? 0) ?></div>
        <div class="stat-label">Approved</div>
    </div>
    <div class="stat-card stat-rejected">
        <span class="stat-icon"><i class="fas fa-times-circle"></i></span>
        <div class="stat-num" id="statRejected"><?= (int)($stats['rejected'] ?? 0) ?></div>
        <div class="stat-label">Rejected</div>
    </div>
    <div class="stat-card stat-global">
        <span class="stat-icon"><i class="fas fa-globe"></i></span>
        <div class="stat-num" id="statGlobal"><?= (int)($stats['global_brands'] ?? 0) ?></div>
        <div class="stat-label">Global Brands</div>
    </div>
</div>

<!-- Page header -->
<div class="pm-header">
    <div class="pm-header-left">
        <h4><span>Designer</span> Brand Submissions</h4>
        <div class="pm-header-sub">Brands submitted by designers — pending admin approval</div>
    </div>
    <button class="btn-pm-global" data-bs-toggle="modal" data-bs-target="#createGlobalModal">
        <i class="fas fa-globe"></i> Create Global Brand
    </button>
</div>

<!-- Filter pills -->
<div class="filter-bar">
    <button class="filter-pill active-pending" id="btn-pending"
            onclick="filterRows('pending', this)">
        <i class="fas fa-clock"></i> Pending
        <span class="pill-badge" id="pendingBadge"><?= (int)($stats['pending'] ?? 0) ?></span>
    </button>
    <button class="filter-pill" id="btn-approved"
            onclick="filterRows('approved', this)">
        <i class="fas fa-check"></i> Approved
    </button>
    <button class="filter-pill" id="btn-rejected"
            onclick="filterRows('rejected', this)">
        <i class="fas fa-times"></i> Rejected
    </button>
    <button class="filter-pill" id="btn-all"
            onclick="filterRows('all', this)">
        <i class="fas fa-list"></i> All
    </button>
</div>

<!-- Table -->
<div class="pm-card">
    <div class="table-responsive">
        <table class="pm-table" id="dbTable">
            <thead>
                <tr>
                    <th width="60">Logo</th>
                    <th>Brand Name</th>
                    <th>Designer</th>
                    <th width="110">Status</th>
                    <th width="110">Submitted</th>
                    <th width="190">Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">

            <?php foreach ($brands as $b): ?>
            <tr id="row-<?= $b['id'] ?>"
                data-status="<?= htmlspecialchars($b['status']) ?>"
                <?= $b['status'] !== 'pending' ? 'class="row-hidden"' : '' ?>>

                <td>
                    <?php $logo = $b['brand_logo'] ?? $b['image'] ?? ''; ?>
                    <?php if ($logo && $logo !== 'default.jpg'): ?>
                        <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($logo) ?>"
                             class="brand-logo">
                    <?php else: ?>
                        <div class="brand-logo-placeholder"><i class="fas fa-trademark"></i></div>
                    <?php endif; ?>
                </td>

                <td>
                    <div class="pm-brand-name"><?= htmlspecialchars($b['name']) ?></div>
                    <?php if (!empty($b['brand_description'])): ?>
                        <div class="pm-brand-desc">
                            <?= htmlspecialchars(mb_substr($b['brand_description'], 0, 60)) ?>
                            <?= mb_strlen($b['brand_description']) > 60 ? '…' : '' ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($b['status'] === 'rejected' && !empty($b['rejection_reason'])): ?>
                        <div class="pm-reject-note rejection-note">
                            <i class="fas fa-info-circle me-1"></i>
                            <?= htmlspecialchars($b['rejection_reason']) ?>
                        </div>
                    <?php endif; ?>
                </td>

                <td>
                    <div class="pm-designer-name">
                        <?php
                        $dname = trim(($b['first_name'] ?? '') . ' ' . ($b['last_name'] ?? ''));
                        echo htmlspecialchars($dname ?: 'Unknown');
                        ?>
                    </div>
                    <div class="pm-designer-email">
                        <i class="fas fa-envelope me-1"></i>
                        <?= htmlspecialchars($b['designer_email'] ?? '') ?>
                    </div>
                </td>

                <td id="status-<?= $b['id'] ?>">
                    <?php if ($b['status'] === 'approved'): ?>
                        <span class="pm-badge pm-badge-approved">Approved</span>
                    <?php elseif ($b['status'] === 'pending'): ?>
                        <span class="pm-badge pm-badge-pending">Pending</span>
                    <?php else: ?>
                        <span class="pm-badge pm-badge-rejected">Rejected</span>
                    <?php endif; ?>
                </td>

                <td class="pm-date"><?= date('d M Y', strtotime($b['created_at'])) ?></td>

                <td id="actions-<?= $b['id'] ?>">
                    <?php if ($b['status'] === 'pending'): ?>
                    <div class="btn-act-group">
                        <button class="btn-act btn-act-approve"
                                onclick="approveBrand(<?= $b['id'] ?>, this)">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn-act btn-act-reject"
                                onclick="openRejectModal(<?= $b['id'] ?>)">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>
                    <?php else: ?>
                        <span class="pm-action-done">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($brands)): ?>
            <tr id="emptyRow">
                <td colspan="6">
                    <div class="pm-empty">
                        <i class="fas fa-inbox"></i>
                        No designer brand submissions yet.
                    </div>
                </td>
            </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<!-- Reject modal -->
<div class="modal fade pm-modal" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header hdr-reject">
                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rejectId">
                <label class="modal-label">
                    Reason <span class="req">*</span>
                    <span class="hint">(shown to designer on their dashboard)</span>
                </label>
                <textarea class="pm-textarea" id="rejectReason" rows="3"
                          placeholder="e.g. Brand name too similar to an existing brand..."></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-modal-reject" id="confirmRejectBtn" onclick="confirmReject()">
                    <i class="fas fa-times"></i> Reject Brand
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create global brand modal -->
<div class="modal fade pm-modal" id="createGlobalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header hdr-global">
                <h5 class="modal-title"><i class="fas fa-globe me-2"></i>Create Global Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="info-box">
                    <i class="fas fa-info-circle me-1"></i>
                    Global brands are <strong>immediately approved</strong> and visible to all designers during onboarding.
                </div>
                <div id="globalAlertBox"></div>
                <div class="mb-3">
                    <label class="modal-label">Brand Name <span class="req">*</span></label>
                    <input type="text" class="pm-input" id="globalName"
                           maxlength="100" placeholder="e.g. Indian Handloom">
                </div>
                <div class="mb-3">
                    <label class="modal-label">Description</label>
                    <textarea class="pm-textarea" id="globalDesc" rows="2"
                              maxlength="500" placeholder="Brief description..."></textarea>
                </div>
                <div>
                    <label class="modal-label">
                        Logo <span class="hint">(optional · max 2MB)</span>
                    </label>
                    <input type="file" class="pm-input" id="globalLogo"
                           accept="image/jpeg,image/png,image/webp,image/svg+xml">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-modal-create" id="createGlobalBtn" onclick="createGlobalBrand()">
                    <i class="fas fa-plus"></i> Create Global Brand
                </button>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
let currentFilter = 'pending';

function filterRows(status, btn) {
    currentFilter = status;
    const ids = ['pending', 'approved', 'rejected', 'all'];
    const activeMap = {
        pending:  'active-pending',
        approved: 'active-approved',
        rejected: 'active-rejected',
        all:      'active-all',
    };
    ids.forEach(k => {
        const b = document.getElementById('btn-' + k);
        if (!b) return;
        Object.values(activeMap).forEach(c => b.classList.remove(c));
        if (k === status) b.classList.add(activeMap[k]);
    });
    document.querySelectorAll('#tableBody tr[data-status]').forEach(row => {
        row.classList.toggle('row-hidden',
            !(status === 'all' || row.dataset.status === status));
    });
}

function approveBrand(id, btn) {
    if (!confirm('Approve this brand?')) return;
    const origHtml = btn.innerHTML;
    btn.disabled   = true;
    btn.innerHTML  = '<i class="fas fa-spinner fa-spin"></i>';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/approve',
        method: 'POST', dataType: 'json',
        success: function(r) {
            if (r.success) {
                document.getElementById('status-'  + id).innerHTML =
                    '<span class="pm-badge pm-badge-approved">Approved</span>';
                document.getElementById('actions-' + id).innerHTML =
                    '<span class="pm-action-done">—</span>';
                const row = document.getElementById('row-' + id);
                if (row) row.dataset.status = 'approved';
                adjustStat('statPending',  -1);
                adjustStat('statApproved', +1);
                adjustBadge(-1);
                showToast(r.message, 'success');
            } else {
                btn.disabled = false; btn.innerHTML = origHtml;
                showToast(r.message || 'Failed', 'danger');
            }
        },
        error: function() {
            btn.disabled = false; btn.innerHTML = origHtml;
            showToast('Network error. Please try again.', 'danger');
        }
    });
}

function openRejectModal(id) {
    document.getElementById('rejectId').value     = id;
    document.getElementById('rejectReason').value = '';
    $('#rejectModal').modal('show');
}

function confirmReject() {
    const id     = document.getElementById('rejectId').value;
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) { alert('Please provide a rejection reason.'); return; }
    const btn     = document.getElementById('confirmRejectBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/reject',
        method: 'POST', data: { reason: reason }, dataType: 'json',
        success: function(r) {
            if (r.success) {
                $('#rejectModal').modal('hide');
                document.getElementById('status-'  + id).innerHTML =
                    '<span class="pm-badge pm-badge-rejected">Rejected</span>';
                document.getElementById('actions-' + id).innerHTML =
                    '<span class="pm-action-done">—</span>';
                const row = document.getElementById('row-' + id);
                if (row) {
                    row.dataset.status = 'rejected';
                    const nameTd = row.querySelector('td:nth-child(2)');
                    if (nameTd) {
                        const old = nameTd.querySelector('.rejection-note');
                        if (old) old.remove();
                        const note = document.createElement('div');
                        note.className = 'pm-reject-note rejection-note';
                        note.innerHTML = '<i class="fas fa-info-circle me-1"></i>'
                            + escapeHtml(reason);
                        nameTd.appendChild(note);
                    }
                }
                adjustStat('statPending',  -1);
                adjustStat('statRejected', +1);
                adjustBadge(-1);
                showToast(r.message, 'danger');
            } else {
                showToast(r.message || 'Failed', 'danger');
            }
        },
        error: () => showToast('Network error.', 'danger'),
        complete: () => {
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-times"></i> Reject Brand';
        }
    });
}

async function createGlobalBrand() {
    const name = document.getElementById('globalName').value.trim();
    const desc = document.getElementById('globalDesc').value.trim();
    const logo = document.getElementById('globalLogo').files[0];
    const box  = document.getElementById('globalAlertBox');
    if (!name) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Brand name is required.</div>';
        return;
    }
    const btn = document.getElementById('createGlobalBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    const fd = new FormData();
    fd.append('brand_name', name);
    fd.append('brand_description', desc);
    if (logo) fd.append('brand_logo', logo);
    try {
        const res  = await fetch(BASE_URL + '/admin/designer-brands/create-global',
            { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            box.innerHTML = '<div class="modal-alert modal-alert-success"><i class="fas fa-check-circle me-1"></i>' + data.message + '</div>';
            document.getElementById('globalName').value = '';
            document.getElementById('globalDesc').value = '';
            document.getElementById('globalLogo').value = '';
            adjustStat('statGlobal', +1);
            showToast(data.message, 'success');
            setTimeout(() => $('#createGlobalModal').modal('hide'), 1000);
        } else {
            box.innerHTML = '<div class="modal-alert modal-alert-error">' + data.message + '</div>';
        }
    } catch(e) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Network error.</div>';
    }
    btn.disabled  = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Create Global Brand';
}

function adjustStat(elId, delta) {
    const el = document.getElementById(elId);
    if (el) el.textContent = Math.max(0, parseInt(el.textContent || '0') + delta);
}

function adjustBadge(delta) {
    const el = document.getElementById('pendingBadge');
    if (el) {
        const n = Math.max(0, parseInt(el.textContent || '0') + delta);
        el.textContent   = n;
        el.style.display = n > 0 ? '' : 'none';
    }
}

function escapeHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;')
              .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function showToast(msg, type) {
    const t = document.createElement('div');
    t.className = 'pm-toast pm-toast-' + (type === 'success' ? 'success' : 'danger');
    t.innerHTML = '<span>' + msg + '</span>'
        + '<button class="pm-toast-close" onclick="this.parentElement.remove()">×</button>';
    document.body.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        setTimeout(() => t.remove(), 300);
    }, 4000);
}
</script>