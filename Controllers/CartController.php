<?php
namespace Controllers;

use Models\Cart;
use Models\Product;
use Models\Setting;

class CartController extends Controller {

    private $cartModel;
    private $productModel;
    private $settingModel;

    public function __construct() {
        $this->cartModel    = new Cart();
        $this->productModel = new Product();
        $this->settingModel = new Setting();
    }

    // =========================================================================
    // Cart page
    // =========================================================================

    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view your cart';
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $this->cartModel->validateCart($userId);

        $cartSummary = $this->cartModel->getCartSummary($userId);
        $settings    = $this->settingModel->getAllAsArray();

        $this->view('user/cart/index', [
            'title'        => 'Shopping Cart',
            'cart_items'   => $cartSummary['items'],
            'cart_summary' => $cartSummary,
            'settings'     => $settings,
            'csrf_token'   => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // Add to cart — AJAX POST
    // =========================================================================

    public function add() {
        ob_start();
        try {
            header('Content-Type: application/json');

            if (!$this->isLoggedIn()) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
                exit;
            }
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                exit;
            }

            $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
            $sizeId    = isset($_POST['size_id'])    ? (int) $_POST['size_id']    : null;
            $quantity  = isset($_POST['quantity'])   ? (int) $_POST['quantity']   : 1;
            $userId    = $_SESSION['user_id'];

            if ($productId <= 0) {
                ob_clean(); echo json_encode(['success' => false, 'message' => 'Product ID is required']); exit;
            }
            if ($quantity < 1) {
                ob_clean(); echo json_encode(['success' => false, 'message' => 'Invalid quantity']); exit;
            }

            $product = $this->productModel->find($productId);
            if (!$product || empty($product['is_active'])) {
                ob_clean(); echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']); exit;
            }

            $hasSizes = $this->productModel->hasSizes($productId);
            if ($hasSizes && (!$sizeId || $sizeId <= 0)) {
                ob_clean();
                echo json_encode(['success' => false, 'needs_size' => true, 'message' => 'Please select a size before adding to cart']);
                exit;
            }

            if ($sizeId && !$this->productModel->isSizeValid($productId, $sizeId)) {
                ob_clean(); echo json_encode(['success' => false, 'message' => 'Invalid size selected for this product']); exit;
            }

            // Size-aware stock check (product_sizes.stock_quantity)
            $availableStock = $this->cartModel->getAvailableStock($productId, $sizeId ?: null);
            if ($availableStock < $quantity) {
                ob_clean();
                echo json_encode([
                    'success' => false,
                    'message' => $availableStock > 0
                        ? "Only {$availableStock} unit(s) available for this size"
                        : 'This size is currently out of stock',
                ]);
                exit;
            }

            $result = $this->cartModel->addToCart($userId, $productId, $sizeId ?: null, $quantity);
            $count  = $this->cartModel->getItemCount($userId);
            ob_clean();

            if (!$result['cart_id']) {
                echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']); exit;
            }

            if ($result['exists']) {
                echo json_encode([
                    'success'         => false,
                    'already_in_cart' => true,
                    'message'         => 'This product with the selected size is already in your cart',
                    'cart_count'      => $count,
                ]);
            } else {
                echo json_encode([
                    'success'    => true,
                    'message'    => 'Product added to cart successfully',
                    'cart_count' => $count,
                ]);
            }

        } catch (\Exception $e) {
            ob_clean();
            error_log('CartController::add — ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        }
        exit;
    }

    // =========================================================================
    // Update quantity — AJAX POST
    // =========================================================================

    public function update() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false, 'message' => 'Invalid request']); exit; }

        $cartId   = isset($_POST['cart_id'])  ? (int) $_POST['cart_id']  : 0;
        $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
        $userId   = $_SESSION['user_id'];

        if ($cartId <= 0)  { echo json_encode(['success' => false, 'message' => 'Cart ID required']); exit; }
        if ($quantity < 1) { echo json_encode(['success' => false, 'message' => 'Invalid quantity']);  exit; }

        $cartItem = $this->cartModel->getByUserAndId($userId, $cartId);
        if (!$cartItem) { echo json_encode(['success' => false, 'message' => 'Cart item not found']); exit; }

        // Size-aware stock check
        $availableStock = $this->cartModel->getAvailableStock(
            (int) $cartItem['product_id'],
            !empty($cartItem['size_id']) ? (int) $cartItem['size_id'] : null
        );

        if ($availableStock < $quantity) {
            echo json_encode([
                'success' => false,
                'message' => "Only {$availableStock} unit(s) available for this size",
                'max_qty' => $availableStock,
            ]);
            exit;
        }

        if ($this->cartModel->updateQuantity($cartId, $quantity)) {
            $summary     = $this->cartModel->getCartSummary($userId);
            $updatedItem = null;
            foreach ($summary['items'] as $item) {
                if ($item['id'] == $cartId) { $updatedItem = $item; break; }
            }

            echo json_encode([
                'success'       => true,
                'message'       => 'Cart updated',
                'item_total'    => $updatedItem['item_total']   ?? 0,
                'item_savings'  => $updatedItem['item_savings'] ?? 0,
                'max_qty'       => $availableStock,
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_shipping' => $summary['shipping_charge'],
                'cart_total'    => $summary['total'],
                'cart_count'    => $summary['total_items'],
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
        }
        exit;
    }

    // =========================================================================
    // Remove item — AJAX POST
    // =========================================================================

    public function remove() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false, 'message' => 'Invalid request']); exit; }

        $cartId = isset($_POST['cart_id']) ? (int) $_POST['cart_id'] : 0;
        $userId = $_SESSION['user_id'];

        if ($cartId <= 0) { echo json_encode(['success' => false, 'message' => 'Cart ID required']); exit; }

        if ($this->cartModel->deleteByUserAndId($userId, $cartId)) {
            $count   = $this->cartModel->getItemCount($userId);
            $summary = $this->cartModel->getCartSummary($userId);

            echo json_encode([
                'success'       => true,
                'message'       => 'Product removed from cart',
                'cart_count'    => $count,
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_shipping' => $summary['shipping_charge'],
                'cart_total'    => $summary['total'],
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove product']);
        }
        exit;
    }

    // =========================================================================
    // Count — AJAX GET
    // =========================================================================

    public function count() {
        ob_start();
        try {
            header('Content-Type: application/json');
            $count = $this->isLoggedIn() ? $this->cartModel->getItemCount($_SESSION['user_id']) : 0;
            ob_clean();
            echo json_encode(['count' => $count]);
        } catch (\Exception $e) {
            ob_clean(); echo json_encode(['count' => 0]);
        }
        exit;
    }

    // =========================================================================
    // Coupon
    // =========================================================================

    public function applyCoupon() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false, 'message' => 'Invalid request']); exit; }

        $couponCode = trim($_POST['coupon_code'] ?? '');
        if (empty($couponCode)) { echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']); exit; }

        $result = $this->cartModel->applyCoupon($_SESSION['user_id'], $couponCode);

        if ($result['success']) {
            $summary = $this->cartModel->getCartSummary($_SESSION['user_id']);
            echo json_encode([
                'success'       => true,
                'message'       => $result['message'],
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_total'    => $summary['total'],
            ]);
        } else {
            echo json_encode($result);
        }
        exit;
    }

    public function removeCoupon() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) { echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit; }

        unset($_SESSION['applied_coupon']);
        $summary = $this->cartModel->getCartSummary($_SESSION['user_id']);

        echo json_encode([
            'success'       => true,
            'message'       => 'Coupon removed',
            'cart_subtotal' => $summary['subtotal'],
            'cart_savings'  => $summary['total_savings'],
            'cart_total'    => $summary['total'],
        ]);
        exit;
    }

    // =========================================================================
    // Clear — POST → redirect
    // =========================================================================

    public function clear() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            $this->redirect('/login');
        }
        if ($this->cartModel->clearCart($_SESSION['user_id'])) {
            $_SESSION['success'] = 'Cart cleared successfully';
        } else {
            $_SESSION['error'] = 'Failed to clear cart';
        }
        $this->redirect('/user/cart');
    }

    // =========================================================================

    private function isLoggedIn(): bool {
        return !empty($_SESSION['user_id']);
    }
}