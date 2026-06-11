<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Category;

class CategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    // =========================================================================
    // List
    // =========================================================================

    public function index() {
        $this->checkRole('admin');

        $categories = $this->categoryModel->getAll();

        $this->view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    // =========================================================================
    // Create
    // =========================================================================

    public function create() {
        $this->checkRole('admin');

        $this->view('admin.categories.create', [
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $categoryName = trim($this->input('category_name'));
        if (empty($categoryName)) {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/categories/create');
        }

        // Handle image upload
        $imageName = null;
        if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === 0) {
            $imageName = $this->uploadCategoryImage($_FILES['category_image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/create');
            }
        }

        $data = [
            'category_name'             => $categoryName,
            'category_image'            => $imageName,
            'is_active'                 => $this->input('is_active')                 ? 1 : 0,
            'homepage_category_display' => $this->input('homepage_category_display') ? 1 : 0,
            'added_by'                  => $_SESSION['user_id'],
            'added_date'                => date('Y-m-d H:i:s'),
            'updated_date'              => date('Y-m-d H:i:s'),
        ];

        $categoryId = $this->categoryModel->create($data);

        if ($categoryId) {
            $_SESSION['success'] = 'Category created successfully';
            $this->redirect('/admin/categories');
        } else {
            $_SESSION['error'] = 'Failed to create category';
            $this->redirect('/admin/categories/create');
        }
    }

    // =========================================================================
    // Edit
    // =========================================================================

    public function edit($id) {
        $this->checkRole('admin');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
        }

        $this->view('admin.categories.edit', [
            'category'   => $category,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
        }

        $categoryName = trim($this->input('category_name'));
        if (empty($categoryName)) {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/categories/edit/' . $id);
        }

        // Handle image upload
        $imageName = $category['category_image'];
        if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === 0) {
            $newImage = $this->uploadCategoryImage($_FILES['category_image']);
            if ($newImage) {
                // Delete old image file
                if ($category['category_image']) {
                    $oldPath = BASE_PATH . '/public/images/categories/' . $category['category_image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $imageName = $newImage;
            } else {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/edit/' . $id);
            }
        }

        $data = [
            'category_name'             => $categoryName,
            'category_image'            => $imageName,
            'is_active'                 => $this->input('is_active')                 ? 1 : 0,
            'homepage_category_display' => $this->input('homepage_category_display') ? 1 : 0,
            'updated_date'              => date('Y-m-d H:i:s'),
        ];

        $result = $this->categoryModel->update($id, $data);

        if ($result) {
            $_SESSION['success'] = 'Category updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update category';
        }

        $this->redirect('/admin/categories');
    }

    // =========================================================================
    // Delete — BLOCKED if category has products
    // =========================================================================

    public function delete($id) {
        $this->checkRole('admin');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
        }

        // ── GUARD: do not delete if products are linked ──────────────────
        if ($this->categoryModel->hasProducts((int) $id)) {
            $count = $this->categoryModel->getProductCount((int) $id);
            $_SESSION['error'] = "Cannot delete \"{$category['category_name']}\" — "
                               . "it has {$count} product(s) linked to it. "
                               . "Please reassign or delete those products first.";
            $this->redirect('/admin/categories');
        }
        // ─────────────────────────────────────────────────────────────────

        // Safe to delete — remove image file first
        if ($category['category_image']) {
            $imagePath = BASE_PATH . '/public/images/categories/' . $category['category_image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $result = $this->categoryModel->delete($id);

        if ($result) {
            $_SESSION['success'] = "Category \"{$category['category_name']}\" deleted successfully";
        } else {
            $_SESSION['error'] = 'Failed to delete category';
        }

        $this->redirect('/admin/categories');
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function uploadCategoryImage(array $file): ?string {
        $uploadDir = BASE_PATH . '/public/images/categories/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > 2 * 1024 * 1024) { // 2 MB
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename  = 'category_' . time() . '_' . uniqid() . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return null;
    }
}