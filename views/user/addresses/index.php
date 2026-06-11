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
                    <li class="breadcrumb-item active">My Addresses</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>My Addresses</h2>
            <p class="text-muted">Manage your delivery addresses</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= BASE_URL ?>/user/addresses/create" class="btn btn-dark p-2">
                <i class="bi bi-plus-circle"></i> Add New Address
            </a>
        </div>
    </div>

    <?php if (!empty($addresses)): ?>
        <div class="row g-4">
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
                            <a href="<?= BASE_URL ?>/user/addresses" class="list-group-item list-group-item-action list-group-item-custom list-group-item-custom-active">
                                <i class="bi bi-geo-alt"></i> Saved Addresses
                            </a>
                            <a href="<?= BASE_URL ?>/user/cart" class="list-group-item list-group-item-action list-group-item-custom">
                                <i class="bi bi-cart"></i> Shopping Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php foreach ($addresses as $address): ?>
            <div class="col-lg-4">
                <div class="card shadow-sm <?= $address['is_default'] ? 'border-primary' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-0"><?= htmlspecialchars($address['full_name']) ?></h5>
                                <span class="badge bg-<?= $address['address_type'] == 'home' ? 'success' : ($address['address_type'] == 'work' ? 'dark' : 'danger') ?> mt-2">
                                    <?= ucfirst($address['address_type']) ?>
                                </span>
                                <?php if ($address['is_default']): ?>
                                    <span class="badge bg-dark mt-2">Default</span>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="<?= BASE_URL ?>/user/addresses/edit/<?= $address['id'] ?>">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                    </li>
                                    <?php if (!$address['is_default']): ?>
                                    <li>
                                        <button class="dropdown-item btn-set-default" data-address-id="<?= $address['id'] ?>">
                                            <i class="bi bi-star"></i> Set as Default
                                        </button>
                                    </li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" 
                                           href="<?= BASE_URL ?>/user/addresses/delete/<?= $address['id'] ?>"
                                           onclick="return confirm('Are you sure you want to delete this address?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="address-details">
                            <p class="mb-1"><?= htmlspecialchars($address['address_line1']) ?></p>
                            <?php if ($address['address_line2']): ?>
                                <p class="mb-1"><?= htmlspecialchars($address['address_line2']) ?></p>
                            <?php endif; ?>
                            <p class="mb-1">
                                <?= htmlspecialchars($address['city']) ?>, 
                                <?= htmlspecialchars($address['state']) ?> - 
                                <?= htmlspecialchars($address['pincode']) ?>
                            </p>
                            
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- No Addresses -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-geo-alt display-1 text-muted mb-3"></i>
                        <h3>No addresses saved</h3>
                        <p class="text-muted">Add a delivery address to make checkout faster.</p>
                        <a href="<?= BASE_URL ?>/user/addresses/create" class="btn btn-primary mt-3">
                            <i class="bi bi-plus-circle"></i> Add Address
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

<script>
$(document).ready(function() {
    // Set default address
    $('.btn-set-default').on('click', function() {
        const addressId = $(this).data('address-id');
        
        $.ajax({
            url: '<?= BASE_URL ?>/user/addresses/setDefault',
            method: 'POST',
            data: {
                address_id: addressId,
                csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Failed to update default address');
            }
        });
    });
});
</script>