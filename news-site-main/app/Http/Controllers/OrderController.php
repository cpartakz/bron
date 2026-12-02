<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect('/catalog')->with('error', 'Корзина пуста');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect('/catalog');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Создаем заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'total' => $total,
            'status' => 'new',
        ]);

        // Добавляем позиции заказа
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_size_id' => $item['product_size_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
            
            // Уменьшаем количество навсегда (уже уменьшено при добавлении, но на всякий случай)
            // $productSize = ProductSize::find($item['product_size_id']);
            // $productSize->decrement('quantity', $item['quantity']);
        }

        // Очищаем корзину
        Session::forget('cart');

        return redirect('/catalog')->with('success', 'Заказ успешно оформлен!');
    }
}