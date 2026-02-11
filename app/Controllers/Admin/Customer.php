<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\OrderModel;

class Customer extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $search = $this->request->getGet('search');

        // Filter by Role 3 (Customers)
        $query = $userModel->where('role_id', 3);

        if ($search) {
            $query->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->orLike('mobile', $search) // Assuming mobile field exists based on request
                ->groupEnd();
        }

        $data = [
            'customers' => $query->paginate(10),
            'pager'     => $userModel->pager,
            'search'    => $search
        ];

        return view('admin/customers/index', $data);
    }

    public function show($id)
    {
        $userModel = new UserModel();
        $orderModel = new OrderModel();
        
        $customer = $userModel->find($id);

        if (!$customer) {
            return redirect()->to('/admin/customers')->with('error', 'Customer not found');
        }

        $searchOrder = $this->request->getGet('search_order');
        
        // Fetch Orders
        // Joins would be better for performance but keeping it simple with available models
        // We need order items to show products? The request asked for "product name, quantity"
        // in the list. This might require a join or a separate query per order if strictly following MVC models.
        // Let's try to get basic order info first, and maybe use a join model if needed.
        
        $db = \Config\Database::connect();
        $builder = $db->table('orders');
        $builder->select('orders.*, order_items.quantity, products.name as product_name, products.price as product_price');
        $builder->join('order_items', 'order_items.order_id = orders.id', 'left');
        $builder->join('products', 'products.id = order_items.product_id', 'left');
        $builder->where('orders.user_id', $id);

        if ($searchOrder) {
             $builder->groupStart()
                ->like('products.name', $searchOrder)
                ->orLike('orders.id', $searchOrder)
             ->groupEnd();
        }
        
        $builder->orderBy('orders.created_at', 'DESC');
        
        // Grouping by Order ID to avoid duplicate rows for the main list, 
        // OR we just list items. The requirement says "list of orders... including ... product name".
        // If an order has multiple products, it might duplicate lines or we need to group_concat.
        // Let's use getResultArray and process in view for simplicity.
        
        $orders = $builder->get()->getResultArray();

        $data = [
            'customer' => $customer,
            'orders'   => $orders,
            'search_order' => $searchOrder
        ];

        return view('admin/customers/show', $data);
    }
}
