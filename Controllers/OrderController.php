<?php
// Controllers/OrderController.php
namespace Controllers;

use Models\Order;
use Models\OrderItem;
use Models\Setting;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;
    private $settingModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display all user orders
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view orders';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get all orders
        $orders = $this->orderModel->getUserOrders($userId);
        $settings = $this->settingModel->getAllAsArray();
        
        $data = [
            'title' => 'My Orders',
            'orders' => $orders,
            'settings' => $settings,
        ];
        
        $this->view('user/orders/index', $data);
    }
    
    /**
     * Display single order details
     */
    public function show($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view order details';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order details
        $order = $this->orderModel->getOrderDetails($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->orderItemModel->getOrderItems($orderId);
        
        $data = [
            'title' => 'Order Details - ' . $order['order_number'],
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        $this->view('user/orders/show', $data);
    }
    
    /**
     * Cancel order
     */
    public function cancel($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order
        $order = $this->orderModel->findById($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Check if order can be cancelled
        if (!in_array($order['order_status'], ['pending', 'confirmed'])) {
            $_SESSION['error'] = 'This order cannot be cancelled';
            header('Location: ' . BASE_URL . '/orders/' . $orderId);
            exit;
        }
        
        // Cancel order
        if ($this->orderModel->updateOrderStatus($orderId, 'cancelled')) {
            // Restore stock
            $orderItems = $this->orderItemModel->getOrderItems($orderId);
            $productModel = new \Models\Product();
            foreach ($orderItems as $item) {
                $productModel->updateStock($item['product_id'], $item['quantity']);
            }
            
            $_SESSION['success'] = 'Order cancelled successfully';
        } else {
            $_SESSION['error'] = 'Failed to cancel order';
        }
        
        header('Location: ' . BASE_URL . '/orders/' . $orderId);
        exit;
    }
    
    /**
     * Download invoice
     */
    public function invoice($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order details
        $order = $this->orderModel->getOrderDetails($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->orderItemModel->getOrderItems($orderId);
        
        $data = [
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        $this->view('user/orders/invoice', $data);
    }
    
    /**
     * Helper method to check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}