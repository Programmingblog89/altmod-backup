<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<style>
.form-card       { border:none; border-radius:4px; }
.form-label      { font-weight:600; font-size:.9rem; color:#444; }
.form-control,
.form-select     { border-radius:4px; border:1.5px solid #e0e0e0; padding:10px 14px; }
.form-control:focus,
.form-select:focus { border-color:var(--gold); box-shadow:0 0 0 3px rgba(201,169,110,.12); }
.section-title   { font-size:.78rem; font-weight:700; text-transform:uppercase;
                   letter-spacing:1.5px; color:var(--gold); margin-bottom:16px;
                   padding-bottom:8px; border-bottom:1px solid #f0e8d8; }

/* ── Image upload grid ── */
.img-drop-zone   { border:2px dashed var(--gold); border-radius:12px; padding:28px;
                   text-align:center; cursor:pointer; background:#fffbf5;
                   transition:background .2s; }
.img-drop-zone:hover { background:#fdf3e3; }
#imgGrid         { display:flex; flex-wrap:wrap; gap:10px; margin-top:14px; }
.img-thumb-wrap  { position:relative; width:100px; height:100px;
                   border-radius:10px; overflow:hidden;
                   border:2px solid #e0e0e0; cursor:grab; }
.img-thumb-wrap.primary { border-color:var(--gold); box-shadow:0 0 0 2px var(--gold); }
.img-thumb-wrap img { width:100%; height:100%; object-fit:cover; display:block; }
.img-thumb-actions { position:absolute; bottom:0; left:0; right:0;
                     background:rgba(0,0,0,.55); display:flex;
                     justify-content:center; gap:6px; padding:4px;
                     opacity:0; transition:opacity .2s; }
.img-thumb-wrap:hover .img-thumb-actions { opacity:1; }
.img-thumb-actions button { background:none; border:none; color:#fff;
                             font-size:.75rem; cursor:pointer; padding:2px 4px;
                             border-radius:4px; }
.img-thumb-actions button:hover { background:rgba(255,255,255,.2); }
.primary-badge   { position:absolute; top:4px; left:4px;
                   background:var(--gold); color:#1a1a2e;
                   font-size:.6rem; font-weight:700; padding:2px 6px;
                   border-radius:4px; }
.drag-hint       { position:absolute; top:4px; right:4px; color:rgba(255,255,255,.7);
                   font-size:.7rem; }

/* ── Size rows ── */
.size-row        { display:grid; grid-template-columns:100px 40px 1fr 1fr;
                   align-items:center; gap:10px; padding:8px 12px;
                   border:1.5px solid #e0e0e0; border-radius:8px; margin-bottom:8px; }
.size-row.active { border-color:var(--gold); background:#fffbf5; }

/* ── Payout calc ── */
#payoutCalc      { background:#f0fff4; border-radius:8px; padding:12px;
                   font-size:.85rem; margin-bottom:12px; display:none; }
</style>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap d-flex">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <a href="<?= BASE_URL ?>/designer/products" >← Back</a>
                <div>
                    <h1 class="page-title">Add New Product</h1>
                    <small class="text-muted">Fill in details and upload images</small>
                </div>
            </div>
        </div>

        <div class="dash-body">
            <div id="alertBox" class="mb-3"></div>

            <form id="productForm" enctype="multipart/form-data">
                <div class="row g-4">

                    <!-- ═══ LEFT COLUMN ═══════════════════════════════════════ -->
                    <div class="col-lg-8">

                        <!-- Basic Info -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-tag me-1"></i>Basic Information</div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control"
                                           placeholder="e.g. Hand-Embroidered Corset - Ivory" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select name="category_id" id="categorySelect" class="form-select" required
                                            onchange="loadSubcategories(this.value)">
                                        <option value="">— Select Category —</option>
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>">
                                            <?= htmlspecialchars($cat['category_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sub-Category</label>
                                    <select name="subcategory_id" id="subcategorySelect" class="form-select">
                                        <option value="">— Select Category first —</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Brand</label>
                                    <select name="brand_id" class="form-select">
                                        <option value="">— No Brand —</option>
                                        <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand['id'] ?>">
                                            <?= htmlspecialchars($brand['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (empty($brands)): ?>
                                    <div class="form-text text-warning">
                                        <i class="bi bi-info-circle me-1"></i>
                                        No approved brands yet.
                                        <a href="<?= BASE_URL ?>/designer/onboarding/business">Add a brand →</a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Product Description <span class="text-danger">*</span></label>
                                    <textarea name="product_description" class="form-control" rows="4"
                                              placeholder="Describe fabric, embellishments, fit, styling..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        Meta Description
                                        <small class="text-muted fw-normal">(SEO · max 500 chars)</small>
                                    </label>
                                    <textarea name="meta_description" class="form-control" rows="2"
                                              placeholder="Short description for search engines..." maxlength="500"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Product Images -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title">
                                <i class="bi bi-images me-1"></i>Product Images
                                <span class="text-muted fw-normal">(max 8 · drag to reorder · click ★ for primary)</span>
                            </div>

                            <div class="img-drop-zone" id="dropZone"
                                 onclick="document.getElementById('imageInput').click()"
                                 ondragover="event.preventDefault();this.style.background='#fdf3e3'"
                                 ondragleave="this.style.background='#fffbf5'"
                                 ondrop="handleDrop(event)">
                                <i class="bi bi-cloud-upload" style="font-size:2rem;color:var(--gold);"></i>
                                <p class="mb-0 mt-2 fw-semibold" style="color:var(--dark);">
                                    Click or drag images here
                                </p>
                                <p class="text-muted small mb-0">JPG, PNG, WEBP — Max 2 MB each</p>
                            </div>
                            <input type="file" id="imageInput" name="product_images[]"
                                   multiple accept="image/jpeg,image/png,image/webp"
                                   style="display:none;" onchange="addImages(this.files)">

                            <!-- Preview grid — drag to reorder -->
                            <div id="imgGrid"></div>
                            <div id="imgError" class="text-danger small mt-2" style="display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                <span></span>
                            </div>
                        </div>

                        <!-- Available Sizes -->
                        <?php if (!empty($sizes)): ?>
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-rulers me-1"></i>Available Sizes</div>
                            <p class="text-muted small mb-3">
                                Check the sizes you offer. Set stock qty and price adjustment per size.
                            </p>
                            <div style="display:grid;grid-template-columns:100px 40px 1fr 1fr;
                                        gap:10px;padding:0 12px;margin-bottom:6px;
                                        font-size:.75rem;font-weight:700;color:#aaa;
                                        text-transform:uppercase;letter-spacing:.5px;">
                                <span>Size</span><span>Use</span><span>Stock</span><span>Price Adj (₹)</span>
                            </div>
                            <?php foreach ($sizes as $size): ?>
                            <div class="size-row" id="sizeRow_<?= $size['id'] ?>">
                                <span class="fw-semibold" style="font-size:.85rem;">
                                    <?= htmlspecialchars($size['size_name'] ?? $size['size_label'] ?? '') ?>
                                </span>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="size_ids[]" value="<?= $size['id'] ?>"
                                           id="sz_<?= $size['id'] ?>"
                                           onchange="toggleSize(this,'<?= $size['id'] ?>')">
                                </div>
                                <input type="number" name="size_stocks[]"
                                       class="form-control form-control-sm"
                                       placeholder="0" min="0" value="0"
                                       disabled id="szStock_<?= $size['id'] ?>">
                                <input type="number" name="size_price_adj[]"
                                       class="form-control form-control-sm"
                                       placeholder="0" step="0.01" value="0"
                                       disabled id="szAdj_<?= $size['id'] ?>">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Policy & Links -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-info-circle me-1"></i>Policy & Media</div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Buy & Return Policy</label>
                                    <textarea name="buy_return_policy" class="form-control" rows="3"
                                              placeholder="e.g. No returns on custom orders. Exchange within 7 days..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">YouTube Video URL</label>
                                    <input type="url" name="youtube_url" class="form-control"
                                           placeholder="https://youtube.com/watch?v=...">
                                </div>
                            </div>
                        </div>

                    </div><!-- /col-lg-8 -->

                    <!-- ═══ RIGHT COLUMN ══════════════════════════════════════ -->
                    <div class="col-lg-4">

                        <!-- Pricing -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-currency-rupee me-1"></i>Pricing</div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Selling Price (₹) <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="product_price" class="form-control"
                                       placeholder="0" min="1" step="1" required
                                       oninput="calcPayout(this.value)">
                            </div>
                            <div id="payoutCalc">
                                <div class="d-flex justify-content-between">
                                    <span>ALTmod commission (25%)</span>
                                    <span id="commissionAmt">₹0</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold mt-1">
                                    <span>You receive</span>
                                    <span id="payoutAmt" style="color:#28a745;">₹0</span>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Total Stock</label>
                                <input type="number" name="stock" class="form-control"
                                       value="0" min="0">
                                <div class="form-text">0 = made-to-order</div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="form-card card p-4">
                            <button type="submit" class="btn btn-gold w-100 mb-2 py-2 fw-bold">
                                <i class="bi bi-floppy me-1"></i>Save Product
                            </button>
                            <div class="text-muted small text-center">
                                Saved as draft. Submit for review from your products list.
                            </div>
                        </div>

                    </div><!-- /col-lg-4 -->

                </div><!-- /row -->
            </form>
        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
// ── Payout calculator ─────────────────────────────────────────
function calcPayout(price) {
    price = parseFloat(price) || 0;
    const commission = price * 0.25;
    document.getElementById('commissionAmt').textContent = '₹' + commission.toFixed(0);
    document.getElementById('payoutAmt').textContent     = '₹' + (price - commission).toFixed(0);
    document.getElementById('payoutCalc').style.display  = price > 0 ? 'block' : 'none';
}

// ── Size toggle ───────────────────────────────────────────────
function toggleSize(cb, id) {
    const row   = document.getElementById('sizeRow_'  + id);
    const stock = document.getElementById('szStock_'  + id);
    const adj   = document.getElementById('szAdj_'    + id);
    stock.disabled = !cb.checked;
    adj.disabled   = !cb.checked;
    row.classList.toggle('active', cb.checked);
    if (!cb.checked) { stock.value = 0; adj.value = 0; }
}

// ── Subcategory loader ────────────────────────────────────────
async function loadSubcategories(catId) {
    const sel = document.getElementById('subcategorySelect');
    sel.innerHTML = '<option value="">Loading…</option>';
    sel.disabled  = true;
    if (!catId) {
        sel.innerHTML = '<option value="">— Select Category first —</option>';
        sel.disabled  = false;
        return;
    }
    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/products/subcategories?category_id=' + catId);
        const data = await res.json();
        sel.innerHTML = '<option value="">— None —</option>';
        (data.data || []).forEach(sc => {
            sel.innerHTML += `<option value="${sc.id}">${sc.sub_category_name}</option>`;
        });
    } catch(e) {
        sel.innerHTML = '<option value="">Could not load</option>';
    }
    sel.disabled = false;
}

// ══ IMAGE MANAGEMENT ══════════════════════════════════════════

let imageFiles  = [];   // File objects
let primaryIdx  = 0;    // index in imageFiles that is primary

function addImages(files) {
    const MAX = 8;
    Array.from(files).forEach(f => {
        if (imageFiles.length >= MAX) return;
        if (f.size > 2 * 1024 * 1024) {
            showImgError(f.name + ' exceeds 2 MB — skipped.');
            return;
        }
        imageFiles.push(f);
    });
    renderGrid();
    syncFileInput();
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('dropZone').style.background = '#fffbf5';
    addImages(e.dataTransfer.files);
}

function renderGrid() {
    const grid = document.getElementById('imgGrid');
    grid.innerHTML = '';
    imageFiles.forEach((file, idx) => {
        const url = URL.createObjectURL(file);
        const wrap = document.createElement('div');
        wrap.className   = 'img-thumb-wrap' + (idx === primaryIdx ? ' primary' : '');
        wrap.draggable   = true;
        wrap.dataset.idx = idx;

        wrap.innerHTML = `
            <img src="${url}" alt="">
            ${idx === primaryIdx ? '<span class="primary-badge">★ Primary</span>' : ''}
            <span class="drag-hint"><i class="bi bi-grip-vertical"></i></span>
            <div class="img-thumb-actions">
                ${idx !== primaryIdx
                    ? `<button type="button" onclick="setPrimary(${idx})" title="Set as primary">★</button>`
                    : ''}
                <button type="button" onclick="removeImage(${idx})" title="Remove">
                    <i class="bi bi-trash"></i>
                </button>
            </div>`;

        // Drag events
        wrap.addEventListener('dragstart', onDragStart);
        wrap.addEventListener('dragover',  onDragOver);
        wrap.addEventListener('drop',      onDrop);
        wrap.addEventListener('dragend',   onDragEnd);

        grid.appendChild(wrap);
    });
}

function setPrimary(idx) {
    primaryIdx = idx;
    renderGrid();
    syncFileInput();
}

function removeImage(idx) {
    imageFiles.splice(idx, 1);
    if (primaryIdx >= imageFiles.length) primaryIdx = 0;
    renderGrid();
    syncFileInput();
}

// Rebuild the actual file input so the form submits the right files in order
function syncFileInput() {
    const input = document.getElementById('imageInput');
    const dt    = new DataTransfer();

    // Put primary first
    const ordered = [...imageFiles];
    if (primaryIdx > 0) {
        const [prim] = ordered.splice(primaryIdx, 1);
        ordered.unshift(prim);
    }
    ordered.forEach(f => dt.items.add(f));
    input.files = dt.files;
}

// ── Drag-to-reorder ───────────────────────────────────────────
let dragSrc = null;

function onDragStart(e) {
    dragSrc = parseInt(this.dataset.idx);
    e.dataTransfer.effectAllowed = 'move';
    this.style.opacity = '.5';
}
function onDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    this.style.outline = '2px dashed var(--gold)';
}
function onDrop(e) {
    e.stopPropagation();
    const target = parseInt(this.dataset.idx);
    if (dragSrc !== null && dragSrc !== target) {
        const moved = imageFiles.splice(dragSrc, 1)[0];
        imageFiles.splice(target, 0, moved);
        // Adjust primaryIdx
        if (primaryIdx === dragSrc) primaryIdx = target;
        else if (dragSrc < primaryIdx && target >= primaryIdx) primaryIdx--;
        else if (dragSrc > primaryIdx && target <= primaryIdx) primaryIdx++;
        renderGrid();
        syncFileInput();
    }
    this.style.outline = '';
}
function onDragEnd(e) {
    document.querySelectorAll('.img-thumb-wrap').forEach(w => {
        w.style.opacity = '1';
        w.style.outline = '';
    });
    dragSrc = null;
}

function showImgError(msg) {
    const el = document.getElementById('imgError');
    el.querySelector('span').textContent = msg;
    el.style.display = 'block';
    setTimeout(() => el.style.display = 'none', 4000);
}

// ── Form submit ───────────────────────────────────────────────
document.getElementById('productForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    if (imageFiles.length === 0) {
        document.getElementById('alertBox').innerHTML =
            '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>Please upload at least one product image.</div>';
        return;
    }

    syncFileInput();

    const btn = this.querySelector('[type=submit]');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving…';

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/products/store',
            { method:'POST', body: new FormData(this) });
        const data = await res.json();
        const box  = document.getElementById('alertBox');
        if (data.success) {
            box.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>'
                + data.message + '</div>';
            setTimeout(() => window.location.href = data.redirect || '<?= BASE_URL ?>/designer/products', 900);
        } else {
            box.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>'
                + data.message + '</div>';
            btn.disabled  = false;
            btn.innerHTML = '<i class="bi bi-floppy me-1"></i>Save Product';
        }
    } catch(err) {
        document.getElementById('alertBox').innerHTML =
            '<div class="alert alert-danger">Server error. Please try again.</div>';
        btn.disabled  = false;
        btn.innerHTML = '<i class="bi bi-floppy me-1"></i>Save Product';
    }
});
</script>