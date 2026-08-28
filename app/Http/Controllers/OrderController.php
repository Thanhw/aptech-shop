<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = Order::where('buyer_id', Auth::guard('api')->id())
            ->with(['product.images', 'seller:id,name,phone'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}