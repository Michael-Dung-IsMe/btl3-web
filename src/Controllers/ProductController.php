<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Kernel\Validator;

class ProductController extends BaseController
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    private function baseRules(): array
    {
        return [
            'name'        => 'required|max:255',
            'category_id' => 'required',
            'price'       => 'required',
            'quantity'    => 'required',
            'status'      => 'required|in:active,inactive',
        ];
    }

    public function index()
    {
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;
        $sort    = in_array($_GET['sort'] ?? '', ['id', 'name', 'price', 'quantity']) ? $_GET['sort'] : 'id';
        
        $categoryId = $_GET['category_id'] ?? '';
        $status     = $_GET['status'] ?? '';
        $keyword    = mb_substr(strip_tags(trim($_GET['q'] ?? '')), 0, 100);

        $result = $this->productModel->getFilteredList($page, $perPage, $sort, $categoryId, $status, $keyword);
        $categories = $this->categoryModel->getAllCategories();

        $this->render('products/index', [
            'title'      => 'Quản lý Sản phẩm',
            'products'   => $result['data'],
            'total'      => $result['total'],
            'totalPages' => $result['totalPages'],
            'page'       => $result['page'],
            'perPage'    => $result['perPage'],
            'sort'       => $sort,
            'categoryId' => $categoryId,
            'status'     => $status,
            'keyword'    => $keyword,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = $this->categoryModel->getAllCategories();
        if (empty($categories)) {
            $this->flash('warning', 'Bạn cần tạo Danh mục trước khi thêm Sản phẩm.');
            $this->redirect('categories/create');
            return;
        }

        $this->render('products/create', [
            'title'      => 'Thêm sản phẩm mới',
            'categories' => $categories,
            'errors'     => [],
            'old'        => [],
        ]);
    }

    public function store()
    {
        $validator = new Validator($_POST, $this->baseRules());

        if ($validator->fails()) {
            $categories = $this->categoryModel->getAllCategories();
            $this->render('products/create', [
                'title'      => 'Thêm sản phẩm mới',
                'categories' => $categories,
                'errors'     => $validator->errors(),
                'old'        => $validator->old(),
            ]);
            return;
        }

        $data = $validator->validated();
        $data['description'] = strip_tags($_POST['description'] ?? ''); // Cho phép rỗng
        
        // Handling image upload can be added later
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $this->productModel->insert($data);
        $this->flash('success', 'Thêm sản phẩm thành công!');
        $this->redirect('products');
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->find($id);

        if (!$product) {
            $this->flash('error', 'Không tìm thấy sản phẩm.');
            $this->redirect('products');
            return;
        }

        $categories = $this->categoryModel->getAllCategories();

        $this->render('products/edit', [
            'title'      => 'Chỉnh sửa sản phẩm',
            'product'    => $product,
            'categories' => $categories,
            'errors'     => [],
            'old'        => [],
        ]);
    }

    public function update()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->find($id);

        if (!$product) {
            $this->flash('error', 'Không tìm thấy sản phẩm.');
            $this->redirect('products');
            return;
        }

        $validator = new Validator($_POST, $this->baseRules());

        if ($validator->fails()) {
            $categories = $this->categoryModel->getAllCategories();
            $this->render('products/edit', [
                'title'      => 'Chỉnh sửa sản phẩm',
                'product'    => $product,
                'categories' => $categories,
                'errors'     => $validator->errors(),
                'old'        => $validator->old(),
            ]);
            return;
        }

        $data = $validator->validated();
        $data['description'] = strip_tags($_POST['description'] ?? '');
        
        $this->productModel->update($id, $data);
        $this->flash('success', 'Cập nhật sản phẩm thành công!');
        $this->redirect('products');
    }

    public function delete()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->find($id);

        if (!$product) {
            $this->flash('error', 'Không tìm thấy sản phẩm cần xóa.');
        } else {
            $this->productModel->delete($id);
            $this->flash('success', 'Đã xóa sản phẩm thành công.');
        }
        
        $this->redirect('products');
    }
}
