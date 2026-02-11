<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Order extends BaseController
{
    public function index()
{
    $orderModel = new \App\Models\OrderModel();
    $orders = $orderModel->findAll();

    return view('admin/orders/index', ['orders' => $orders]);
}

public function updateStatus($id, $status)
{
    $allowed = ['paid', 'shipped', 'delivered', 'cancelled'];

    if (!in_array($status, $allowed)) {
        return redirect()->back();
    }

    $orderModel = new \App\Models\OrderModel();
    $orderModel->update($id, ['status' => $status]);

    return redirect()->back();
}

}
