<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $keyword = $this->request->getGet('search');

        $model = new ProductModel();

        if ($keyword) {
            $model->like('name', $keyword);
        }

        $data = [
            'products' => $model->select('products.*, users.name as vendor_name')
                                ->join('users', 'users.id = products.vendor_id')
                                ->where('products.status', 'approved')
                                ->paginate(8), // Increased to 8 for better grid
            'pager' => $model->pager,
            'search' => $keyword,
        ];

        return view('home/index', $data);
    }

    public function product($id)
    {
        $model = new ProductModel();
        // Fetch product with vendor name
        $product = $model->select('products.*, users.name as vendor_name')
                         ->join('users', 'users.id = products.vendor_id')
                         ->where('products.id', $id)
                         ->first();

        if (!$product || $product['status'] !== 'approved') {
            return redirect()->to('/')->with('error', 'Product not found.');
        }

        return view('home/details', ['product' => $product]);
    }
}
