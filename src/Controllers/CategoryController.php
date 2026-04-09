<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Kernel\Validator;

class CategoryController extends BaseController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->categoryModel = new CategoryModel();
    }

    private function baseRules(): array
    {
        return [
            'name' => 'required|max:150',
            'slug' => 'required|max:150|unique',
        ];
    }

    public function index()
    {
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;
        $keyword = mb_substr(strip_tags(trim($_GET['q'] ?? '')), 0, 100);

        $result = $this->categoryModel->getPaginatedList($page, $perPage, $keyword);

        $this->render('categories/index', [
            'title'      => 'Quản lý Danh mục',
            'categories' => $result['data'],
            'total'      => $result['total'],
            'totalPages' => $result['totalPages'],
            'page'       => $result['page'],
            'perPage'    => $result['perPage'],
            'keyword'    => $keyword,
        ]);
    }

    public function create()
    {
        $this->render('categories/create', [
            'title'  => 'Thêm danh mục mới',
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function store()
    {
        $validator = new Validator($_POST, $this->baseRules());
        
        $validator->setUniqueChecker(function (string $field, string $value): bool {
            if ($field === 'slug') {
                return $this->categoryModel->findBy('slug', $value) !== [];
            }
            return false;
        });

        if ($validator->fails()) {
            $this->render('categories/create', [
                'title'  => 'Thêm danh mục mới',
                'errors' => $validator->errors(),
                'old'    => $validator->old(),
            ]);
            return;
        }

        $data = $validator->validated();
        $data['description'] = strip_tags($_POST['description'] ?? '');
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $this->categoryModel->insert($data);
        $this->flash('success', 'Thêm danh mục thành công!');
        $this->redirect('categories');
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $this->flash('error', 'Không tìm thấy danh mục.');
            $this->redirect('categories');
            return;
        }

        $this->render('categories/edit', [
            'title'    => 'Chỉnh sửa danh mục',
            'category' => $category,
            'errors'   => [],
            'old'      => [],
        ]);
    }

    public function update()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $this->flash('error', 'Không tìm thấy danh mục.');
            $this->redirect('categories');
            return;
        }

        $validator = new Validator($_POST, $this->baseRules());
        $validator->setUniqueChecker(function (string $field, string $value) use ($id): bool {
            if ($field === 'slug') {
                $existing = $this->categoryModel->findBy('slug', $value);
                if (count($existing) > 0 && $existing[0]['id'] != $id) {
                    return true;
                }
            }
            return false;
        });

        if ($validator->fails()) {
            $this->render('categories/edit', [
                'title'    => 'Chỉnh sửa danh mục',
                'category' => $category,
                'errors'   => $validator->errors(),
                'old'      => $validator->old(),
            ]);
            return;
        }

        $data = $validator->validated();
        $data['description'] = strip_tags($_POST['description'] ?? '');
        
        $this->categoryModel->update($id, $data);
        $this->flash('success', 'Cập nhật danh mục thành công!');
        $this->redirect('categories');
    }

    public function delete()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $this->flash('error', 'Không tìm thấy danh mục cần xóa.');
        } else {
            $this->categoryModel->delete($id);
            $this->flash('success', 'Đã xóa danh mục thành công.');
        }
        
        $this->redirect('categories');
    }
}
