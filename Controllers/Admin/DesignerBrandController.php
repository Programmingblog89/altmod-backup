<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Brand;
use Models\Setting;

class DesignerBrandController extends Controller {

    private $brandModel;
    private $settingModel;

    public function __construct() {
        $this->brandModel   = new Brand();
        $this->settingModel = new Setting();
    }

    // GET /admin/designer-brands
    public function index() {
        $this->checkRole('admin');
        $brands   = $this->brandModel->getAllDesignerBrands();
        $stats    = $this->brandModel->getDesignerBrandStats();
        $settings = $this->settingModel->getAllAsArray();
        $this->view('admin/designer-brands/index', [
            'brands'   => $brands,
            'stats'    => $stats,
            'settings' => $settings,
        ]);
    }

    // POST /admin/designer-brands/{id}/approve  (AJAX)
    public function approve($id) {
        $this->checkRole('admin');
        header('Content-Type: application/json');
        $ok = $this->brandModel->approveBrand((int)$id, (int)$_SESSION['user_id']);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Brand approved.' : 'Failed.']);
        exit;
    }

    // POST /admin/designer-brands/{id}/reject  (AJAX)
    public function reject($id) {
        $this->checkRole('admin');
        header('Content-Type: application/json');
        $reason = trim($this->input('reason') ?? '');
        if (empty($reason)) {
            echo json_encode(['success' => false, 'message' => 'Reason is required']);
            exit;
        }
        $ok = $this->brandModel->rejectBrand((int)$id, $reason);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Brand rejected.' : 'Failed.']);
        exit;
    }

    // POST /admin/designer-brands/create-global  (AJAX)
    public function createGlobal() {
        $this->checkRole('admin');
        header('Content-Type: application/json');
        try {
            $name        = trim($this->input('brand_name') ?? '');
            $description = trim($this->input('brand_description') ?? '');
            if (empty($name)) {
                echo json_encode(['success' => false, 'message' => 'Brand name is required']);
                exit;
            }
            $logoPath = '';
            if (!empty($_FILES['brand_logo']) && $_FILES['brand_logo']['error'] === UPLOAD_ERR_OK) {
                $f   = $_FILES['brand_logo'];
                if ($f['size'] > 2 * 1024 * 1024) throw new \Exception('Logo exceeds 2 MB');
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg','jpeg','png','webp','svg'])) throw new \Exception('Invalid logo type');
                $dir = BASE_PATH . '/public/images/brands/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $fn  = 'global_' . time() . '_' . uniqid() . '.' . $ext;
                if (!move_uploaded_file($f['tmp_name'], $dir . $fn)) throw new \Exception('Failed to save logo');
                $logoPath = $fn;
            }
            $brandId = $this->brandModel->createGlobalBrand($name, $description, $logoPath, (int)$_SESSION['user_id']);
            $brand   = $this->brandModel->find($brandId);
            echo json_encode(['success' => true, 'message' => 'Global brand created.', 'brand' => $brand]);
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
}