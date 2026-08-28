<?php

namespace App\Http\Controllers;

class BuyerDashboardController extends Controller
{
    /**
     * Trang Quản trị dòng tiền của Buyer.
     * Giao diện demo: dữ liệu là dữ liệu mẫu, không query DB thật.
     */
    public function index()
    {
        return view('buyer.dashboard');
    }
}