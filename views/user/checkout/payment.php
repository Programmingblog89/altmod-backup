<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-credit-card"></i> Complete Payment</h5>
                </div>
                <div class="card-body text-center py-5">

                    <p class="text-muted mb-1">Order</p>
                    <h5 class="mb-3"><?= htmlspecialchars($order['order_number']) ?></h5>

                    <p class="text-muted mb-1">Amount to Pay</p>
                    <h3 class="mb-4 text-dark">₹<?= number_format($order['total_amount'], 2) ?></h3>

                    <button id="rzp-pay-btn" class="btn btn-dark btn-lg px-5">
                        <i class="bi bi-lock-fill me-2"></i> Pay Now
                    </button>

                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/user/orders" class="text-muted small">
                            Cancel and go to orders
                        </a>
                    </div>

                    <p class="text-muted small mt-4 mb-0">
                        <i class="bi bi-shield-check text-success"></i>
                        Secured by Razorpay
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Hidden form — submitted after Razorpay success -->
<form id="rzp-callback-form"
      action="<?= BASE_URL ?>/user/checkout/payment/callback"
      method="POST">
    <input type="hidden" name="csrf_token"           value="<?= $csrf_token ?>">
    <input type="hidden" name="order_id"             value="<?= $order['id'] ?>">
    <input type="hidden" name="razorpay_payment_id"  id="rzp_payment_id">
    <input type="hidden" name="razorpay_order_id"    id="rzp_order_id">
    <input type="hidden" name="razorpay_signature"   id="rzp_signature">
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    key:         '<?= htmlspecialchars($razorpay_key_id) ?>',
    amount:      '<?= $amount_paise ?>',
    currency:    'INR',
    name:        '<?= htmlspecialchars($settings['site_name'] ?? 'Store') ?>',
    description: 'Order #<?= htmlspecialchars($order['order_number']) ?>',
    order_id:    '<?= htmlspecialchars($razorpay_order_id) ?>',
    prefill: {
        name:    '<?= htmlspecialchars($order['full_name']) ?>',
        email:   '<?= htmlspecialchars($order['email']) ?>',
        contact: '<?= htmlspecialchars($order['phone']) ?>'
    },
    theme: { color: '#000000' },

    handler: function (response) {
        // Populate hidden form and submit for server-side verification
        document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
        document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
        document.getElementById('rzp_signature').value  = response.razorpay_signature;
        document.getElementById('rzp-callback-form').submit();
    },

    modal: {
        ondismiss: function () {
            document.getElementById('rzp-pay-btn').disabled = false;
            document.getElementById('rzp-pay-btn').innerHTML =
                '<i class="bi bi-lock-fill me-2"></i> Pay Now';
        }
    }
};

var rzp = new Razorpay(options);

document.getElementById('rzp-pay-btn').onclick = function (e) {
    e.preventDefault();
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Opening...';
    rzp.open();
};
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>