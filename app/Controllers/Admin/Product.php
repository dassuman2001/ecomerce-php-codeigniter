<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data['products'] = $model->findAll();

        return view('admin/products/index', $data);
    }

    public function approve($id)
    {
        $model = new ProductModel();
        $model->update($id, ['status' => 'approved']);

        return redirect()->to('/admin/products');
    }
}
