<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Checkout extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cartModel = new CartModel();
        $productModel = new ProductModel();

        $cartItems = $cartModel
            ->where('user_id', session()->get('user_id'))
            ->findAll();

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty.');
        }

        $items = [];
        $grandTotal = 0;

        foreach ($cartItems as $item) {
            $product = $productModel->find($item['product_id']);
            if ($product) {
                $itemTotal = $product['price'] * $item['quantity'];
                $items[] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                    'image' => $product['image']
                ];
                $grandTotal += $itemTotal;
            }
        }

        return view('checkout/index', [
            'items' => $items,
            'grandTotal' => $grandTotal
        ]);
    }

    public function placeOrder()
{
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    // Validate address fields
    $validation = \Config\Services::validation();
    $validation->setRules([
        'shipping_name' => 'required|min_length[3]',
        'shipping_phone' => 'required|min_length[10]|max_length[15]',
        'shipping_address' => 'required|min_length[10]',
        'shipping_city' => 'required',
        'shipping_state' => 'required',
        'shipping_pincode' => 'required|min_length[6]|max_length[6]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $cartModel = new \App\Models\CartModel();
    $productModel = new \App\Models\ProductModel();
    $orderModel = new \App\Models\OrderModel();
    $orderItemModel = new \App\Models\OrderItemModel();

    $cartItems = $cartModel
        ->where('user_id', session()->get('user_id'))
        ->findAll();

    if (!$cartItems) {
        return redirect()->to('/cart')->with('error', 'Your cart is empty.');
    }

    $grandTotal = 0;
    foreach ($cartItems as $item) {
        $product = $productModel->find($item['product_id']);
        $grandTotal += $product['price'] * $item['quantity'];
    }

    // Create order with shipping address
    $orderId = $orderModel->insert([
        'user_id' => session()->get('user_id'),
        'total_amount' => $grandTotal,
        'status' => 'pending',
        'shipping_name' => $this->request->getPost('shipping_name'),
        'shipping_phone' => $this->request->getPost('shipping_phone'),
        'shipping_address' => $this->request->getPost('shipping_address'),
        'shipping_city' => $this->request->getPost('shipping_city'),
        'shipping_state' => $this->request->getPost('shipping_state'),
        'shipping_pincode' => $this->request->getPost('shipping_pincode')
    ]);

    foreach ($cartItems as $item) {
        $product = $productModel->find($item['product_id']);

        // Commission calculation from env (default 5%) per item
        // Commission calculation from env (default 5%) per item
        $commissionRate = (float) (env('app.commission_rate') ?: 5);
        $itemTotal = (float) $product['price'] * $item['quantity'];
        $commissionAmount = $itemTotal * ($commissionRate / 100);
        // Ensure 2 decimal places
        $commissionAmount = number_format($commissionAmount, 2, '.', '');

        $orderItemModel->insert([
            'order_id' => $orderId,
            'product_id' => $product['id'],
            'vendor_id' => $product['vendor_id'],
            'price' => $product['price'],
            'quantity' => $item['quantity'],
            'commission' => $commissionAmount
        ]);
    }

    // Razorpay Integration
    $keyId = env('razorpay.key_id');
    $keySecret = env('razorpay.key_secret');

    $api = new \Razorpay\Api\Api($keyId, $keySecret);

    $razorpayOrder = $api->order->create([
        'receipt' => "order_$orderId",
        'amount' => $grandTotal * 100,   // paise
        'currency' => 'INR'
    ]);

    return view('checkout/razorpay', [
        'order' => $razorpayOrder,
        'order_id' => $orderId,
        'key_id' => $keyId,
        'amount' => $grandTotal * 100
    ]);
}


    public function orders()
    {
        $userId = session()->get('user_id');
        
        // Customer: Show orders PLACED by this user
        $orderModel = new OrderModel();
        $data['orders'] = $orderModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('checkout/orders', $data);
    }


public function verify($orderId, $paymentId, $signature)
{
    $keyId = env('razorpay.key_id');
    $keySecret = env('razorpay.key_secret');

    $rzpOrderId = $this->request->getGet('rzp_order_id');
    
    // If rzp_order_id is missing, use database orderId (fallback, though likely incorrect for signature)
    // Actually, Razorpay signs the RAZORPAY ORDER ID.
    $payload = ($rzpOrderId) ? $rzpOrderId . "|" . $paymentId : $orderId . "|" . $paymentId;

    $generatedSig = hash_hmac(
        'sha256',
        $payload,
        $keySecret
    );

    if ($generatedSig === $signature) {
        $orderModel = new \App\Models\OrderModel();
        $orderModel->update($orderId, ['status' => 'paid']);

        // Decrement Stock & Clear Cart
        $orderItemModel = new \App\Models\OrderItemModel();
        $productModel = new \App\Models\ProductModel();
        $cartModel = new \App\Models\CartModel();

        $items = $orderItemModel->where('order_id', $orderId)->findAll();
        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);
            $newStock = max(0, $product['stock'] - $item['quantity']);
            $productModel->update($item['product_id'], ['stock' => $newStock]);
        }

        // Clear Cart
        $userId = session()->get('user_id');
        // Ideally we should verify these items match the order, but simpler to clear user's cart
        $cartModel->where('user_id', $userId)->delete();

        return view('checkout/success');
    }

    return view('checkout/cancel');
}

    public function orderDetails($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $orderModel = new \App\Models\OrderModel();
        
        // Fetch order and verify ownership
        $order = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found.');
        }

        // Fetch items
        $orderItemModel = new \App\Models\OrderItemModel();
        $items = $orderItemModel->select('order_items.*, products.name, products.image')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_id', $id)
            ->findAll();

        return view('checkout/order_details', [
            'order' => $order,
            'items' => $items
        ]);
    }

}
