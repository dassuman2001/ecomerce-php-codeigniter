<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;

class Cart extends BaseController
{
    public function add($productId)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $productId = (int) $productId;
        $qty = (int) $this->request->getPost('quantity') ?? 1;
        if($qty < 1) $qty = 1;

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product || ($product['status'] ?? null) !== 'approved') {
            return redirect()->back()->with('error', 'Product not available.');
        }

        if ($product['stock'] < $qty) {
             return redirect()->back()->with('error', 'Not enough stock available.');
        }

        $cartModel = new CartModel();

        $existing = $cartModel
            ->where('user_id', session()->get('user_id'))
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $newQty = $existing['quantity'] + $qty;
            // Check total stock limit
            if($newQty > $product['stock']) {
                 return redirect()->back()->with('error', 'Cannot add more. Total quantity in cart exceeds stock.');
            }

            $cartModel->update($existing['id'], [
                'quantity' => $newQty
            ]);
        } else {
             // Check stock limit for first add (already done above, but safe to keep logic clean)
            $cartModel->insert([
                'user_id' => session()->get('user_id'),
                'product_id' => $productId,
                'quantity' => $qty
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Added to cart.');
    }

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

        $data['items'] = [];

        foreach ($cartItems as $item) {
            $product = $productModel->find($item['product_id']);

            $data['items'][] = [
                'id' => $item['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $item['quantity'],
                'total' => $product['price'] * $item['quantity']
            ];
        }

        return view('cart/index', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $action = $this->request->getPost('action');
        $cartModel = new CartModel();
        $productModel = new ProductModel();

        $cartItem = $cartModel->find($id);
        
        if (!$cartItem || $cartItem['user_id'] != session()->get('user_id')) {
            return redirect()->to('/cart')->with('error', 'Invalid cart item.');
        }

        $product = $productModel->find($cartItem['product_id']);
        
        if (!$product) {
            return redirect()->to('/cart')->with('error', 'Product not found.');
        }

        $newQty = $cartItem['quantity'];

        if ($action === 'increase') {
            $newQty++;
            if ($newQty > $product['stock']) {
                return redirect()->to('/cart')->with('error', 'Cannot add more. Stock limit reached.');
            }
        } elseif ($action === 'decrease') {
            $newQty--;
            if ($newQty < 1) {
                // If quantity becomes 0, remove the item
                $cartModel->delete($id);
                return redirect()->to('/cart')->with('success', 'Item removed from cart.');
            }
        }

        $cartModel->update($id, ['quantity' => $newQty]);
        return redirect()->to('/cart')->with('success', 'Quantity updated.');
    }

    public function remove($id)
    {
        $cartModel = new CartModel();
        $cartModel->delete($id);

        return redirect()->to('/cart');
    }
}
