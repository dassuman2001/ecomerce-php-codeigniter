<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\VendorModel;

class Vendor extends BaseController
{
    public function index()
    {
        $model = new VendorModel();
        $data['vendors'] = $model->findAll();

        return view('admin/vendors/index', $data);
    }

    public function approve($id)
    {
        $model = new VendorModel();
        $model->update($id, ['status' => 'approved']);

        return redirect()->to('/admin/vendors');
    }

    public function show($id)
    {
        $vendorModel = new VendorModel();
        $vendor = $vendorModel->find($id);

        if (!$vendor) {
           return redirect()->to('/admin/vendors')->with('error', 'Vendor not found');
        }

        // Get Products
        $productModel = new \App\Models\ProductModel();
        $products = $productModel->where('vendor_id', $vendor['user_id'])->findAll();

        // Get Orders involving this vendor's products
        $db = \Config\Database::connect();
        $builder = $db->table('order_items');
        $builder->select('order_items.*, orders.created_at, orders.status as order_status, products.name as product_name');
        $builder->join('orders', 'orders.id = order_items.order_id');
        $builder->join('products', 'products.id = order_items.product_id');
        $builder->where('products.vendor_id', $vendor['user_id']);
        $builder->orderBy('orders.created_at', 'DESC');
        
        $orders = $builder->get()->getResultArray();

        $data = [
            'vendor' => $vendor,
            'products' => $products,
            'orders' => $orders
        ];

        return view('admin/vendors/show', $data);
    }
}
