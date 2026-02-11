<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Category extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $data['categories'] = $model->findAll();

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $model = new CategoryModel();

        $model->save([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to('/admin/categories');
    }

    public function delete($id)
    {
        $model = new CategoryModel();
        $model->delete($id);

        return redirect()->to('/admin/categories');
    }
}
