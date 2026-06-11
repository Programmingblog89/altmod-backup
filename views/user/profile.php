<?php
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">My Profile</li>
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
                        <a href="<?= BASE_URL ?>/user/profile" class="list-group-item list-group-item-action list-group-item-custom list-group-item-custom-active">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="<?= BASE_URL ?>/user/orders" class="list-group-item list-group-item-action list-group-item-custom">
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

            <!-- Account Details -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Account Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Name</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Phone</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['phone'] ?? 'Not added') ?></div>
                    </div>
                    <a href="<?= BASE_URL ?>/user/profile" class="btn btn-edit-profile btn-sm w-100">
                        <i class="bi bi-pencil"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> My Profile</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $_SESSION['success'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/user/profile/update" id="profileForm">
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2">Personal Information</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                                       pattern="[6-9][0-9]{9}">
                                <div class="form-text">10 digit phone number</div>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <h6 class="border-bottom pb-2">Change Password (Optional)</h6>
                                <p class="small text-muted">Leave blank if you don't want to change password</p>
                            </div>
                            
                            <div class="col-md-12">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" name="current_password">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="6">
                                <div class="form-text">Minimum 6 characters</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-dark">
                                        <i class="bi bi-check-circle"></i> Update Profile
                                    </button>
                                    <a href="<?= BASE_URL ?>/user/dashboard" class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Info -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="mb-3">Account Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">Member Since</small>
                            <div><?= date('d M Y', strtotime($user['created_at'])) ?></div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Last Updated</small>
                            <div><?= date('d M Y', strtotime($user['updated_at'])) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password validation
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const currentPassword = document.getElementById('current_password').value;
    
    // If any password field is filled, all should be filled
    if (currentPassword || newPassword || confirmPassword) {
        if (!currentPassword) {
            e.preventDefault();
            alert('Please enter current password');
            return false;
        }
        if (!newPassword) {
            e.preventDefault();
            alert('Please enter new password');
            return false;
        }
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('New password and confirm password do not match');
            return false;
        }
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>