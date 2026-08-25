<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;

class ShopController extends Controller
{
    public function show(User $user)
    {
        $products = Product::where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['images', 'category'])
            ->latest()
            ->paginate(12);

        return view('shop.show', compact('user', 'products'));
    }
}