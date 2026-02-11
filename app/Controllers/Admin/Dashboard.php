<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $userModel = new UserModel();

        // Total Orders
        $totalOrders = $orderModel->countAll();

        // Total Revenue (only paid)
        $totalRevenue = $orderModel
            ->selectSum('total_amount')
            ->where('status', 'paid')
            ->first()['total_amount'] ?? 0;

        // Total Commission Earned
        $totalCommission = $orderItemModel
            ->selectSum('commission')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('orders.status', 'paid')
            ->first()['commission'] ?? 0;

        // Total Vendors
        $totalVendors = $userModel->where('role_id', 2)->countAllResults();

        // Total Customers
        $totalCustomers = $userModel->where('role_id', 3)->countAllResults();

        // Graph Data: Last 7 Days
        $db = \Config\Database::connect();
        $days = [];
        $orderCounts = [];
        $revenueData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $days[] = date('D', strtotime($date)); // Mon, Tue, etc.
            
            // Daily Orders
            $count = $orderModel->where("DATE(created_at)", $date)->countAllResults();
            $orderCounts[] = $count;
            
            // Daily Revenue (Paid only)
            $revenue = $orderModel->selectSum('total_amount')
                ->where("DATE(created_at)", $date)
                ->where('status', 'paid')
                ->first()['total_amount'] ?? 0;
            $revenueData[] = $revenue;
        }

        return view('admin/dashboard', [
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'totalCommission' => $totalCommission,
            'totalVendors' => $totalVendors,
            'totalCustomers' => $totalCustomers,
            'chartLabels' => json_encode($days),
            'chartOrders' => json_encode($orderCounts),
            'chartRevenue' => json_encode($revenueData)
        ]);
    }
}
