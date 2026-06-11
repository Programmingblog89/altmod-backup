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
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/addresses">My Addresses</a></li>
                    <li class="breadcrumb-item active">Add New Address</li>
                </ol>
            </nav>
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
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Add New Address</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= BASE_URL ?>/user/addresses/store" id="addressForm">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address_line1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address_line1" name="address_line1" 
                                       placeholder="House No., Building Name" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="address_line2" class="form-label">Address Line 2</label>
                                <input type="text" class="form-control" id="address_line2" name="address_line2" 
                                       placeholder="Road Name, Area, Colony">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <!-- Add all Indian states -->
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="pincode" class="form-label">Pincode <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pincode" name="pincode" 
                                       pattern="[0-9]{6}" maxlength="6" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="landmark" class="form-label">Landmark (Optional)</label>
                                <input type="text" class="form-control" id="landmark" name="landmark" 
                                       placeholder="Nearby landmark for easy location">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Address Type</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="address_type" id="home" value="home" checked>
                                    <label class="btn btn-outline-dark" for="home">
                                        <i class="bi bi-house"></i> Home
                                    </label>
                                    
                                    <input type="radio" class="btn-check" name="address_type" id="work" value="work">
                                    <label class="btn btn-outline-dark" for="work">
                                        <i class="bi bi-briefcase"></i> Work
                                    </label>
                                    
                                    <input type="radio" class="btn-check" name="address_type" id="other" value="other">
                                    <label class="btn btn-outline-dark" for="other">
                                        <i class="bi bi-geo-alt"></i> Other
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_default" name="is_default">
                                    <label class="form-check-label" for="is_default">
                                        Set as default address
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-dark">
                                        <i class="bi bi-check-circle"></i> Save Address
                                    </button>
                                    <a href="<?= BASE_URL ?>/user/addresses" class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>