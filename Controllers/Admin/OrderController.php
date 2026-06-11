<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\OrderItem;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;

    public function __construct() {
        $this->orderModel     = new Order();
        $this->orderItemModel = new OrderItem();
    }

    /**
     * List all orders with filters
     */
    public function index() {
        $this->checkRole('admin');

        $status    = $_GET['status']    ?? '';
        $payment   = $_GET['payment']   ?? '';
        $search    = $_GET['search']    ?? '';
        $dateFrom  = $_GET['date_from'] ?? '';
        $dateTo    = $_GET['date_to']   ?? '';
        $page      = max(1, (int)($_GET['page'] ?? 1));
        $perPage   = 20;
        $offset    = ($page - 1) * $perPage;

        $filters = array_filter([
            'status'    => $status,
            'payment'   => $payment,
            'search'    => $search,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]);

        $orders     = $this->orderModel->getFiltered($filters, $perPage, $offset);
        $totalCount = $this->orderModel->getFilteredCount($filters);
        $totalPages = ceil($totalCount / $perPage);
        $stats      = $this->orderModel->getOrderStats();

        $this->view('admin.orders.index', [
            'orders'      => $orders,
            'stats'       => $stats,
            'filters'     => $filters,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalCount'  => $totalCount,
            'status'      => $status,
            'payment'     => $payment,
            'search'      => $search,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    /**
     * Show single order detail
     */
    public function show($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->getOrderDetails($id);
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/admin/orders');
        }

        $items = $this->orderItemModel->getOrderItems($id);

        $this->view('admin.orders.show', [
            'order' => $order,
            'items' => $items,
        ]);
    }

    /**
     * Update order status — AJAX POST
     */
    public function updateStatus($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('order_status');
        $adminNote = trim($this->input('admin_notes') ?? '');

        $validStatuses = ['pending','confirmed','processing','shipped','delivered','cancelled','returned'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid status']);
        }

        $result = $this->orderModel->updateStatus($id, $newStatus, $adminNote ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Order status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update status']);
    }

    /**
     * Update payment status — AJAX POST
     */
    public function updatePayment($id) {
        $this->checkRole('admin');

        $order = $this->orderModel->find($id);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        $newStatus = $this->input('payment_status');
        $txnId     = trim($this->input('transaction_id') ?? '');

        $validStatuses = ['pending','paid','failed','refunded'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid payment status']);
        }

        $result = $this->orderModel->updatePaymentStatus($id, $newStatus, $txnId ?: null);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Payment status updated to ' . ucfirst($newStatus),
                'new_status' => $newStatus,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update payment status']);
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}